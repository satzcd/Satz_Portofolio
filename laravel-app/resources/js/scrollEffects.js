import { animate } from 'motion';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

export function initializeScrollEffects() {
    const page = document.querySelector('[data-scroll-effects]');
    if (!page || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return () => {};
    }

    const lenis = new Lenis({ autoRaf: false });
    const updateScrollTrigger = () => ScrollTrigger.update();
    const raf = (time) => lenis.raf(time * 1000);
    lenis.on('scroll', updateScrollTrigger);
    gsap.ticker.add(raf);
    gsap.ticker.lagSmoothing(0);

    const context = gsap.context(() => {
        page.querySelectorAll('[data-word-reveal]').forEach((heading) => {
            const text = heading.textContent?.trim() ?? '';
            if (!text) return;

            heading.setAttribute('aria-label', text);
            heading.replaceChildren();

            const words = [];
            text.split(/\s+/).forEach((word, index, allWords) => {
                const clip = document.createElement('span');
                clip.className = 'word-reveal__clip';
                clip.setAttribute('aria-hidden', 'true');

                const inner = document.createElement('span');
                inner.className = 'word-reveal__word';
                inner.textContent = word;
                clip.append(inner);
                heading.append(clip);
                words.push(inner);

                if (index < allWords.length - 1) heading.append(document.createTextNode(' '));
            });

            gsap.fromTo(
                words,
                { yPercent: 110, opacity: 0 },
                {
                    yPercent: 0,
                    opacity: 1,
                    duration: 0.65,
                    stagger: 0.045,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: heading,
                        start: 'top 88%',
                        once: true,
                    },
                }
            );
        });
    }, page);

    const runningAnimations = new Set();
    const cardObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(({ isIntersecting, target }) => {
            if (!isIntersecting) return;
            observer.unobserve(target);
            const animation = animate(
                target,
                { opacity: [0, 1], y: [24, 0] },
                { duration: 0.55, ease: 'ease-out' }
            );
            runningAnimations.add(animation);
        });
    }, { threshold: 0.12 });

    page.querySelectorAll('[data-motion-card]').forEach((card) => {
        cardObserver.observe(card);
    });

    const cleanupHandlers = [];
    page.querySelectorAll('[data-motion-card], [data-motion-button]').forEach((target) => {
        let animation;
        const isCard = target.hasAttribute('data-motion-card');
        const onEnter = () => {
            animation?.stop();
            animation = animate(
                target,
                { y: isCard ? -5 : -2, scale: isCard ? 1.01 : 1.035 },
                { duration: 0.2, ease: 'ease-out' }
            );
            runningAnimations.add(animation);
        };
        const onLeave = () => {
            animation?.stop();
            animation = animate(target, { y: 0, scale: 1 }, { duration: 0.25, ease: 'ease-out' });
            runningAnimations.add(animation);
        };

        target.addEventListener('pointerenter', onEnter);
        target.addEventListener('pointerleave', onLeave);
        cleanupHandlers.push(() => {
            target.removeEventListener('pointerenter', onEnter);
            target.removeEventListener('pointerleave', onLeave);
        });
    });

    ScrollTrigger.refresh();

    return () => {
        context.revert();
        cardObserver.disconnect();
        cleanupHandlers.forEach((cleanup) => cleanup());
        runningAnimations.forEach((animation) => animation.stop());
        gsap.ticker.remove(raf);
        gsap.ticker.lagSmoothing(500, 33);
        lenis.off('scroll', updateScrollTrigger);
        lenis.destroy();
    };
}

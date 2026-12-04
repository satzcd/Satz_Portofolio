import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

export function initializeScrollEffects(): () => void {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduceMotion) return () => {};

  const lenis = new Lenis({ autoRaf: false });
  const updateScrollTrigger = () => ScrollTrigger.update();
  const raf = (time: number) => lenis.raf(time * 1000);

  lenis.on('scroll', updateScrollTrigger);
  gsap.ticker.add(raf);
  gsap.ticker.lagSmoothing(0);

  const context = gsap.context(() => {
    document.querySelectorAll<HTMLElement>('[data-word-reveal]').forEach((heading) => {
      const text = heading.textContent?.trim() ?? '';
      if (!text) return;

      heading.setAttribute('aria-label', text);
      heading.replaceChildren();

      const words: HTMLElement[] = [];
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
  });

  ScrollTrigger.refresh();

  return () => {
    context.revert();
    gsap.ticker.remove(raf);
    lenis.off('scroll', updateScrollTrigger);
    lenis.destroy();
    ScrollTrigger.refresh();
  };
}

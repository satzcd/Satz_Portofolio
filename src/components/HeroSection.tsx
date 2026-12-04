import { useState } from 'react';
import { motion, useReducedMotion } from 'motion/react';
import { ArrowRight, Download, Terminal } from 'lucide-react';
import { PORTFOLIO_PROFILE } from '../data/portfolioData';

interface HeroSectionProps {
  onOpenCvModal: () => void;
}

export function HeroSection({ onOpenCvModal }: HeroSectionProps) {
  const [imageError, setImageError] = useState(false);
  const reduceMotion = useReducedMotion();

  return (
    <section className="max-w-7xl mx-auto px-4 md:px-12 pt-12 pb-16 md:pt-20 md:pb-24">
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <div className="lg:col-span-8 flex flex-col gap-6">
          <div className="flex flex-wrap items-center gap-3">
            <span
              role="status"
              className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-dark-secondary-container text-dark-on-secondary-container"
            >
              <span className="font-mono text-mono-sm">
                {PORTFOLIO_PROFILE.roleSummary}
              </span>
            </span>
          </div>

          <h1 data-word-reveal className="font-headline text-display-xl-mobile md:text-display-xl text-dark-on-surface text-balance">
            {PORTFOLIO_PROFILE.headline}
          </h1>

          <p className="font-body text-body-lg text-dark-on-surface-variant max-w-prose text-pretty">
            {PORTFOLIO_PROFILE.bio}
          </p>

          <div className="flex flex-wrap items-center gap-4 pt-2">
            <motion.a
              href="#work"
              whileHover={reduceMotion ? undefined : { scale: 1.035, y: -2 }}
              whileTap={reduceMotion ? undefined : { scale: 0.97 }}
              transition={{ type: 'spring', stiffness: 420, damping: 24 }}
              className="inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg whitespace-nowrap shrink-0 transition-colors duration-150 ease-state-change hover:bg-dark-primary-container hover:text-dark-on-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark-primary active:scale-95"
            >
              <span>View Projects</span>
              <ArrowRight className="w-4 h-4" aria-hidden="true" />
            </motion.a>

            <motion.button
              type="button"
              onClick={onOpenCvModal}
              whileHover={reduceMotion ? undefined : { scale: 1.035, y: -2 }}
              whileTap={reduceMotion ? undefined : { scale: 0.97 }}
              transition={{ type: 'spring', stiffness: 420, damping: 24 }}
              className="inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-dark-surface-container text-dark-on-surface border border-dark-outline-variant font-body text-label-lg whitespace-nowrap shrink-0 transition-colors duration-150 ease-state-change hover:bg-dark-surface-container-high hover:border-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark-primary active:scale-95 cursor-pointer"
            >
              <Download className="w-4 h-4 text-dark-primary" aria-hidden="true" />
              <span>Download CV</span>
            </motion.button>
          </div>
        </div>

        {/* Portrait & Identity Frame */}
        <div className="lg:col-span-4">
          <div className="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant p-4 flex flex-col gap-4">
            <div className="relative overflow-hidden rounded-md bg-dark-surface-container-lowest border border-dark-outline-variant aspect-[3/4]">
              {!imageError ? (
                <img
                  src={PORTFOLIO_PROFILE.portraitUrl}
                  alt="Portrait of Satria Armanda Lubis, Backend and Web Developer"
                  referrerPolicy="no-referrer"
                  onError={() => setImageError(true)}
                  className="w-full h-full object-cover"
                />
              ) : (
                <div className="w-full h-full flex flex-col items-center justify-center gap-3 p-6 bg-gradient-to-br from-dark-surface-container to-dark-surface-container-lowest text-center">
                  <div className="w-16 h-16 rounded-full bg-dark-secondary-container text-dark-on-secondary-container flex items-center justify-center font-mono text-title-lg">
                    {PORTFOLIO_PROFILE.initials}
                  </div>
                  <div className="flex items-center gap-1.5 font-mono text-mono-sm text-dark-primary">
                    <Terminal className="w-4 h-4" aria-hidden="true" />
                    <span>Backend &amp; Web Engineer</span>
                  </div>
                </div>
              )}
            </div>
            <div className="flex flex-col gap-1 px-1">
              <div className="flex items-center justify-between gap-2">
                <span className="font-body text-title-md text-dark-on-surface">
                  {PORTFOLIO_PROFILE.name}
                </span>
                <span
                  role="status"
                  aria-label="Open to engineering opportunities"
                  className="inline-block w-2.5 h-2.5 rounded-full bg-dark-primary shrink-0"
                />
              </div>
              <span className="font-mono text-mono-sm text-dark-on-surface-variant">
                {PORTFOLIO_PROFILE.educationShort}
              </span>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}

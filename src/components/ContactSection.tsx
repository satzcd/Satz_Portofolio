import { useState } from 'react';
import { ArrowUpRight, Check, Copy, Mail } from 'lucide-react';
import { motion, useReducedMotion } from 'motion/react';
import { PORTFOLIO_PROFILE } from '../data/portfolioData';

export function ContactSection() {
  const [copiedField, setCopiedField] = useState<'email' | 'whatsapp' | null>(null);
  const reduceMotion = useReducedMotion();

  const handleCopy = async (value: string, field: 'email' | 'whatsapp') => {
    try {
      await navigator.clipboard.writeText(value);
      setCopiedField(field);
      window.setTimeout(() => {
        setCopiedField((curr) => (curr === field ? null : curr));
      }, 2000);
    } catch {
      // Clipboard API may be unavailable in restricted contexts; direct links still work
    }
  };

  return (
    <section
      id="contact"
      className="border-t border-dark-outline-variant bg-dark-surface-container-lowest"
    >
      <div className="max-w-7xl mx-auto px-4 md:px-12 py-16 md:py-24">
        <div className="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant p-8 md:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
          <div className="lg:col-span-6 flex flex-col gap-4">
            <span className="font-mono text-mono-sm text-dark-primary">COLLABORATION</span>
            <h2 data-word-reveal className="font-headline text-display-lg-mobile md:text-display-lg text-dark-on-surface text-balance">
              Let&rsquo;s build reliable software together.
            </h2>
            <p className="font-body text-body-lg text-dark-on-surface-variant text-pretty max-w-prose">
              Available for backend engineering roles, API integration contracts, and full-stack
              web product collaborations.
            </p>
            <div className="pt-2">
              <motion.a
                href={`mailto:${PORTFOLIO_PROFILE.email}`}
                whileHover={reduceMotion ? undefined : { scale: 1.035, y: -2 }}
                whileTap={reduceMotion ? undefined : { scale: 0.97 }}
                transition={{ type: 'spring', stiffness: 420, damping: 24 }}
                className="inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg whitespace-nowrap shrink-0 transition-colors duration-150 ease-state-change hover:bg-dark-primary-container hover:text-dark-on-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark-primary"
              >
                <span>Start a Conversation</span>
                <Mail className="w-4 h-4" aria-hidden="true" />
              </motion.a>
            </div>
          </div>

          <div className="lg:col-span-6 flex flex-col gap-4">
            {/* Email Card */}
            <motion.div
              whileInView={{ opacity: 1, y: 0 }}
              initial={reduceMotion ? false : { opacity: 0, y: 18 }}
              viewport={{ once: true, amount: 0.3 }}
              whileHover={reduceMotion ? undefined : { y: -4, scale: 1.01 }}
              transition={{ duration: reduceMotion ? 0 : 0.4 }}
              className="p-5 rounded-lg bg-dark-surface-container border border-dark-outline-variant flex items-center justify-between gap-4 transition-colors duration-150 ease-state-change hover:bg-dark-surface-container-high hover:border-dark-primary"
            >
              <a
                href={`mailto:${PORTFOLIO_PROFILE.email}`}
                className="flex-1 flex flex-col gap-1 min-w-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark-primary rounded-sm"
              >
                <h3 className="font-body text-title-md text-dark-on-surface">Email</h3>
                <p className="font-mono text-mono-sm text-dark-on-surface-variant truncate">
                  {PORTFOLIO_PROFILE.email}
                </p>
              </a>
              <div className="flex items-center gap-2 shrink-0">
                <button
                  type="button"
                  onClick={() => handleCopy(PORTFOLIO_PROFILE.email, 'email')}
                  aria-label="Copy email address"
                  className="inline-flex items-center justify-center w-9 h-9 rounded bg-dark-surface-container-low border border-dark-outline-variant text-dark-on-surface-variant hover:text-dark-primary hover:border-dark-primary transition-colors cursor-pointer"
                >
                  {copiedField === 'email' ? (
                    <Check className="w-4 h-4 text-dark-primary" aria-hidden="true" />
                  ) : (
                    <Copy className="w-4 h-4" aria-hidden="true" />
                  )}
                </button>
                <a
                  href={`mailto:${PORTFOLIO_PROFILE.email}`}
                  aria-label="Send email"
                  className="inline-flex items-center justify-center w-9 h-9 rounded text-dark-primary hover:bg-dark-surface-container-low transition-colors"
                >
                  <ArrowUpRight className="w-5 h-5" aria-hidden="true" />
                </a>
              </div>
            </motion.div>

            {/* GitHub Card */}
            <motion.a
              href={PORTFOLIO_PROFILE.githubUrl}
              target="_blank"
              rel="noopener noreferrer"
              initial={reduceMotion ? false : { opacity: 0, y: 18 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true, amount: 0.3 }}
              whileHover={reduceMotion ? undefined : { y: -4, scale: 1.01 }}
              transition={{ duration: reduceMotion ? 0 : 0.4 }}
              className="p-5 rounded-lg bg-dark-surface-container border border-dark-outline-variant flex items-center justify-between gap-4 transition-colors duration-150 ease-state-change hover:bg-dark-surface-container-high hover:border-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark-primary"
            >
              <div className="flex flex-col gap-1 min-w-0">
                <h3 className="font-body text-title-md text-dark-on-surface">GitHub</h3>
                <p className="font-mono text-mono-sm text-dark-on-surface-variant truncate">
                  {PORTFOLIO_PROFILE.githubHandle}
                </p>
              </div>
              <ArrowUpRight className="w-5 h-5 text-dark-primary shrink-0" aria-hidden="true" />
            </motion.a>

            {/* WhatsApp Card */}
            <motion.div
              initial={reduceMotion ? false : { opacity: 0, y: 18 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true, amount: 0.3 }}
              whileHover={reduceMotion ? undefined : { y: -4, scale: 1.01 }}
              transition={{ duration: reduceMotion ? 0 : 0.4 }}
              className="p-5 rounded-lg bg-dark-surface-container border border-dark-outline-variant flex items-center justify-between gap-4 transition-colors duration-150 ease-state-change hover:bg-dark-surface-container-high hover:border-dark-primary"
            >
              <a
                href={PORTFOLIO_PROFILE.whatsappUrl}
                target="_blank"
                rel="noopener noreferrer"
                className="flex-1 flex flex-col gap-1 min-w-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark-primary rounded-sm"
              >
                <h3 className="font-body text-title-md text-dark-on-surface">WhatsApp</h3>
                <p className="font-mono text-mono-sm text-dark-on-surface-variant truncate">
                  {PORTFOLIO_PROFILE.whatsappDisplay}
                </p>
              </a>
              <div className="flex items-center gap-2 shrink-0">
                <button
                  type="button"
                  onClick={() => handleCopy(PORTFOLIO_PROFILE.whatsappDisplay, 'whatsapp')}
                  aria-label="Copy WhatsApp number"
                  className="inline-flex items-center justify-center w-9 h-9 rounded bg-dark-surface-container-low border border-dark-outline-variant text-dark-on-surface-variant hover:text-dark-primary hover:border-dark-primary transition-colors cursor-pointer"
                >
                  {copiedField === 'whatsapp' ? (
                    <Check className="w-4 h-4 text-dark-primary" aria-hidden="true" />
                  ) : (
                    <Copy className="w-4 h-4" aria-hidden="true" />
                  )}
                </button>
                <a
                  href={PORTFOLIO_PROFILE.whatsappUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  aria-label="Open WhatsApp chat"
                  className="inline-flex items-center justify-center w-9 h-9 rounded text-dark-primary hover:bg-dark-surface-container-low transition-colors"
                >
                  <ArrowUpRight className="w-5 h-5" aria-hidden="true" />
                </a>
              </div>
            </motion.div>
          </div>
        </div>
      </div>
    </section>
  );
}

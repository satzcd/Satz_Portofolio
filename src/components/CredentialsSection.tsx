import { Award, GraduationCap, Users } from 'lucide-react';
import { motion, useReducedMotion } from 'motion/react';
import { CERTIFICATIONS, PORTFOLIO_PROFILE } from '../data/portfolioData';

export function CredentialsSection() {
  const reduceMotion = useReducedMotion();

  return (
    <section
      id="about"
      className="max-w-7xl mx-auto px-4 md:px-12 py-16 md:py-24 flex flex-col gap-10"
    >
      <div className="flex flex-col gap-2 border-b border-dark-outline-variant pb-6">
        <span className="font-mono text-mono-sm text-dark-primary">
          BACKGROUND &amp; CREDENTIALS
        </span>
        <h2 data-word-reveal className="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">
          Education, Experience &amp; Training
        </h2>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
        {/* Education */}
        <motion.article
          initial={reduceMotion ? false : { opacity: 0, y: 22 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true, amount: 0.2 }}
          whileHover={reduceMotion ? undefined : { y: -5, scale: 1.01 }}
          transition={{ duration: reduceMotion ? 0 : 0.5 }}
          className="h-full p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-4"
        >
          <header className="flex items-center justify-between gap-3">
            <span className="font-mono text-mono-sm text-dark-primary">EDUCATION</span>
            <GraduationCap className="w-5 h-5 text-dark-primary shrink-0" aria-hidden="true" />
          </header>
          <div className="flex flex-col gap-2">
            <h3 className="font-body text-title-lg text-dark-on-surface">
              {PORTFOLIO_PROFILE.educationTitle}
            </h3>
            <p className="font-body text-label-lg text-dark-on-surface-variant">
              {PORTFOLIO_PROFILE.educationInstitution}
            </p>
            <p className="font-body text-body-md text-dark-on-surface-variant text-pretty pt-1">
              Applied vocational degree focused on software engineering, relational database
              systems, web application architecture, and enterprise information systems.
            </p>
          </div>
        </motion.article>

        {/* Organizational Experience */}
        <motion.article
          initial={reduceMotion ? false : { opacity: 0, y: 22 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true, amount: 0.2 }}
          whileHover={reduceMotion ? undefined : { y: -5, scale: 1.01 }}
          transition={{ duration: reduceMotion ? 0 : 0.5 }}
          className="h-full p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-4"
        >
          <header className="flex items-center justify-between gap-3">
            <span className="font-mono text-mono-sm text-dark-primary">
              ORGANIZATIONAL EXPERIENCE
            </span>
            <Users className="w-5 h-5 text-dark-primary shrink-0" aria-hidden="true" />
          </header>
          <div className="flex flex-col gap-3">
            <div className="flex flex-col gap-1">
              <h3 className="font-body text-title-lg text-dark-on-surface">
                Information Technology Student Association
              </h3>
              <p className="font-body text-body-md text-dark-on-surface-variant text-pretty">
                Collaborated on internal web platforms, organized peer coding sessions on Git and
                backend fundamentals, and supported campus technical events.
              </p>
            </div>
          </div>
        </motion.article>

        {/* Certifications & Training */}
        <motion.article
          initial={reduceMotion ? false : { opacity: 0, y: 22 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true, amount: 0.2 }}
          whileHover={reduceMotion ? undefined : { y: -5, scale: 1.01 }}
          transition={{ duration: reduceMotion ? 0 : 0.5 }}
          className="h-full p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-4"
        >
          <header className="flex items-center justify-between gap-3">
            <span className="font-mono text-mono-sm text-dark-primary">
              CERTIFICATIONS &amp; TRAINING
            </span>
            <Award className="w-5 h-5 text-dark-primary shrink-0" aria-hidden="true" />
          </header>
          <ul className="flex flex-col gap-3">
            {CERTIFICATIONS.map((cert, index) => (
              <li
                key={cert.title}
                className={`flex flex-col gap-0.5 ${
                  index < CERTIFICATIONS.length - 1
                    ? 'pb-3 border-b border-dark-outline-variant'
                    : ''
                }`}
              >
                <span className="font-body text-title-md text-dark-on-surface">
                  {cert.title}
                </span>
                <span className="font-mono text-mono-sm text-dark-on-surface-variant">
                  {cert.subtitle}
                </span>
              </li>
            ))}
          </ul>
        </motion.article>
      </div>
    </section>
  );
}

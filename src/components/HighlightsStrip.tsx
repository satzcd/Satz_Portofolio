import { Webhook, Database, Container } from 'lucide-react';
import { motion, useReducedMotion } from 'motion/react';
import { HIGHLIGHTS, HighlightItem } from '../data/portfolioData';

function renderHighlightIcon(icon: HighlightItem['icon']) {
  switch (icon) {
    case 'api':
      return <Webhook className="w-5 h-5 text-dark-primary shrink-0" aria-hidden="true" />;
    case 'storage':
      return <Database className="w-5 h-5 text-dark-primary shrink-0" aria-hidden="true" />;
    case 'deployed_code':
      return <Container className="w-5 h-5 text-dark-primary shrink-0" aria-hidden="true" />;
  }
}

export function HighlightsStrip() {
  const reduceMotion = useReducedMotion();

  return (
    <section className="border-y border-dark-outline-variant bg-dark-surface-container-lowest">
      <div className="max-w-7xl mx-auto px-4 md:px-12 py-10">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
          {HIGHLIGHTS.map((item, index) => (
            <motion.article
              key={item.id}
              initial={reduceMotion ? false : { opacity: 0, y: 22 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true, amount: 0.2 }}
              whileHover={reduceMotion ? undefined : { y: -5, scale: 1.01 }}
              transition={{ duration: reduceMotion ? 0 : 0.5, delay: reduceMotion ? 0 : index * 0.08 }}
              className="h-full p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-3"
            >
              <header className="flex items-center justify-between gap-3">
                <h2 className="font-body text-title-lg text-dark-on-surface">
                  {item.title}
                </h2>
                {renderHighlightIcon(item.icon)}
              </header>
              <div>
                <p className="font-body text-body-md text-dark-on-surface-variant text-pretty">
                  {item.description}
                </p>
              </div>
            </motion.article>
          ))}
        </div>
      </div>
    </section>
  );
}

import { useState } from 'react';
import { motion, useReducedMotion } from 'motion/react';
import {
  ArrowLeftRight,
  Database,
  Layers,
  Network,
  Server,
  Terminal,
} from 'lucide-react';
import { CAPABILITIES, CapabilityItem, STACK_GROUPS } from '../data/portfolioData';

function renderCapabilityIcon(icon: CapabilityItem['icon']) {
  switch (icon) {
    case 'dns':
      return <Server className="w-5 h-5 text-dark-primary shrink-0" aria-hidden="true" />;
    case 'sync_alt':
      return (
        <ArrowLeftRight className="w-5 h-5 text-dark-primary shrink-0" aria-hidden="true" />
      );
    case 'hub':
      return <Network className="w-5 h-5 text-dark-primary shrink-0" aria-hidden="true" />;
    case 'database':
      return <Database className="w-5 h-5 text-dark-primary shrink-0" aria-hidden="true" />;
    case 'layers':
      return <Layers className="w-5 h-5 text-dark-primary shrink-0" aria-hidden="true" />;
    case 'terminal':
      return <Terminal className="w-5 h-5 text-dark-primary shrink-0" aria-hidden="true" />;
  }
}

export function SkillsSection() {
  const [selectedTech, setSelectedTech] = useState<string | null>(null);
  const reduceMotion = useReducedMotion();

  return (
    <section
      id="skills"
      className="border-t border-dark-outline-variant bg-dark-surface-container-lowest"
    >
      <div className="max-w-7xl mx-auto px-4 md:px-12 py-16 md:py-24 flex flex-col gap-16">
        {/* 5. Technology Stack */}
        <div className="flex flex-col gap-8">
          <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div className="flex flex-col gap-2">
              <span className="font-mono text-mono-sm text-dark-primary">
                TECHNICAL INVENTORY
              </span>
              <h2 data-word-reveal className="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">
                Technology Stack
              </h2>
            </div>
            {selectedTech && (
              <button
                type="button"
                onClick={() => setSelectedTech(null)}
                className="self-start sm:self-auto px-3 py-1.5 rounded bg-dark-surface-container-low border border-dark-outline-variant font-mono text-mono-sm text-dark-primary hover:border-dark-primary cursor-pointer"
              >
                Filtering capabilities by {selectedTech} · Clear
              </button>
            )}
          </div>

          <motion.div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
            {STACK_GROUPS.map((group) => (
              <motion.div
                key={group.id}
                initial={reduceMotion ? false : { opacity: 0, y: 22 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true, amount: 0.2 }}
                whileHover={reduceMotion ? undefined : { y: -5, scale: 1.01 }}
                transition={{ duration: reduceMotion ? 0 : 0.5 }}
                className="h-full p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-4"
              >
                <span className="font-mono text-mono-sm text-dark-primary">
                  {group.label}
                </span>
                <div className="flex flex-wrap gap-2">
                  {group.items.map((tech) => {
                    const isSelected = selectedTech === tech;
                    return (
                      <button
                        key={tech}
                        type="button"
                        aria-pressed={isSelected}
                        onClick={() => setSelectedTech(isSelected ? null : tech)}
                        className={`inline-flex items-center px-3 py-1 rounded-full border font-mono text-mono-sm transition-colors duration-150 cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-dark-primary ${
                          isSelected
                            ? 'bg-dark-secondary-container border-dark-primary text-dark-on-secondary-container'
                            : 'bg-dark-surface-container-high border-dark-outline-variant text-dark-on-surface hover:border-dark-primary'
                        }`}
                      >
                        {tech}
                      </button>
                    );
                  })}
                </div>
              </motion.div>
            ))}
          </motion.div>
        </div>

        {/* 6. Core Capabilities */}
        <div className="flex flex-col gap-8">
          <div className="flex flex-col gap-2">
            <span className="font-mono text-mono-sm text-dark-primary">
              ENGINEERING FOCUS
            </span>
            <h2 data-word-reveal className="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">
              Core Capabilities
            </h2>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            {CAPABILITIES.map((cap) => {
              const isHighlighted =
                selectedTech === null || cap.relatedStack.includes(selectedTech);
              return (
                <motion.article
                  key={cap.id}
                  initial={reduceMotion ? false : { opacity: 0, y: 22 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true, amount: 0.2 }}
                  whileHover={reduceMotion ? undefined : { y: -5, scale: 1.01 }}
                  transition={{ duration: reduceMotion ? 0 : 0.5 }}
                  className={`h-full p-6 rounded-lg bg-dark-surface-container-low border flex flex-col gap-3 transition-opacity duration-150 ${
                    selectedTech !== null && isHighlighted
                      ? 'border-dark-primary opacity-100'
                      : isHighlighted
                        ? 'border-dark-outline-variant opacity-100'
                        : 'border-dark-outline-variant opacity-45'
                  }`}
                >
                  <header className="flex items-center justify-between gap-3">
                    <h3 className="font-body text-title-lg text-dark-on-surface">
                      {cap.title}
                    </h3>
                    {renderCapabilityIcon(cap.icon)}
                  </header>
                  <p className="font-body text-body-md text-dark-on-surface-variant text-pretty">
                    {cap.description}
                  </p>
                </motion.article>
              );
            })}
          </div>
        </div>
      </div>
    </section>
  );
}

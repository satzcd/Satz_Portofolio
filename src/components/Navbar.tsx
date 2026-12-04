import { useState } from 'react';
import { Menu, X } from 'lucide-react';
import { NAV_LINKS, PORTFOLIO_PROFILE } from '../data/portfolioData';

export function Navbar() {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  return (
    <header className="sticky top-0 z-50 bg-dark-surface/80 backdrop-blur-md border-b border-dark-outline-variant">
      <div className="max-w-7xl mx-auto px-4 md:px-12 h-16 flex items-center justify-between gap-8">
        {/* Zone 1: Brand Wordmark */}
        <a
          href="#top"
          className="inline-flex items-center gap-3 whitespace-nowrap shrink-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-dark-primary rounded-sm"
        >
          <span className="inline-flex items-center justify-center w-8 h-8 rounded bg-dark-surface-container-high border border-dark-outline-variant font-mono text-mono-sm text-dark-primary">
            {PORTFOLIO_PROFILE.initials}
          </span>
          <span className="font-body text-title-md text-dark-on-surface">
            {PORTFOLIO_PROFILE.name}
          </span>
        </a>

        {/* Zone 2: Primary Navigation */}
        <nav aria-label="Primary navigation" className="hidden md:flex items-center gap-8">
          {NAV_LINKS.map((link) => (
            <a
              key={link.href}
              href={link.href}
              className="font-body text-label-lg text-dark-on-surface-variant whitespace-nowrap shrink-0 transition-colors duration-150 ease-state-change hover:text-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-dark-primary rounded-sm"
            >
              {link.label}
            </a>
          ))}
        </nav>

        {/* Zone 3: Primary Action & Mobile Drawer Trigger */}
        <div className="flex items-center gap-3 shrink-0">
          <a
            href="#contact"
            className="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded bg-dark-surface-container border border-dark-outline-variant font-mono text-mono-sm text-dark-on-surface whitespace-nowrap shrink-0 transition-colors duration-150 ease-state-change hover:border-dark-primary hover:text-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark-primary"
          >
            <span className="w-2 h-2 rounded-full bg-dark-primary" aria-hidden="true" />
            <span>Available for roles</span>
          </a>

          <button
            type="button"
            aria-label="Toggle navigation menu"
            aria-expanded={mobileMenuOpen}
            onClick={() => setMobileMenuOpen((prev) => !prev)}
            className="md:hidden inline-flex items-center justify-center w-11 h-11 rounded bg-dark-surface-container text-dark-on-surface border border-dark-outline-variant transition-colors duration-150 ease-state-change hover:bg-dark-surface-container-high hover:border-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark-primary"
          >
            {mobileMenuOpen ? (
              <X className="w-5 h-5" aria-hidden="true" />
            ) : (
              <Menu className="w-5 h-5" aria-hidden="true" />
            )}
          </button>
        </div>
      </div>

      {/* Mobile Navigation Drawer */}
      {mobileMenuOpen && (
        <nav
          aria-label="Mobile navigation"
          className="md:hidden border-t border-dark-outline-variant bg-dark-surface-container-low px-4 py-4"
        >
          <div className="flex flex-col gap-2">
            {NAV_LINKS.map((link) => (
              <a
                key={link.href}
                href={link.href}
                onClick={() => setMobileMenuOpen(false)}
                className="py-2.5 px-2 rounded font-body text-label-lg text-dark-on-surface hover:text-dark-primary hover:bg-dark-surface-container transition-colors"
              >
                {link.label}
              </a>
            ))}
          </div>
        </nav>
      )}
    </header>
  );
}

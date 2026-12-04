import { PORTFOLIO_PROFILE } from '../data/portfolioData';

export function Footer() {
  return (
    <footer className="border-t border-dark-outline-variant bg-dark-surface">
      <div className="max-w-7xl mx-auto px-4 md:px-12 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div className="flex items-center gap-3">
          <span className="font-mono text-mono-sm text-dark-on-surface-variant">
            © 2026 {PORTFOLIO_PROFILE.name}
          </span>
        </div>
        <div className="flex items-center gap-6">
          <a
            href={`mailto:${PORTFOLIO_PROFILE.email}`}
            className="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary transition-colors duration-150 ease-state-change"
          >
            Email
          </a>
          <a
            href={PORTFOLIO_PROFILE.githubUrl}
            target="_blank"
            rel="noopener noreferrer"
            className="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary transition-colors duration-150 ease-state-change"
          >
            GitHub
          </a>
          <a
            href={PORTFOLIO_PROFILE.whatsappUrl}
            target="_blank"
            rel="noopener noreferrer"
            className="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary transition-colors duration-150 ease-state-change"
          >
            WhatsApp
          </a>
        </div>
      </div>
    </footer>
  );
}

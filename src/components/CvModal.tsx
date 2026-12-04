import { useEffect } from 'react';
import { Download, X } from 'lucide-react';
import { PORTFOLIO_PROFILE } from '../data/portfolioData';

interface CvModalProps {
  isOpen: boolean;
  onClose: () => void;
}

export function CvModal({ isOpen, onClose }: CvModalProps) {
  useEffect(() => {
    if (!isOpen) return;
    const handleKeyDown = (event: KeyboardEvent) => {
      if (event.key === 'Escape') {
        onClose();
      }
    };
    window.addEventListener('keydown', handleKeyDown);
    return () => window.removeEventListener('keydown', handleKeyDown);
  }, [isOpen, onClose]);

  if (!isOpen) return null;

  const handleDownloadTextCv = () => {
    const cvContent = [
      'SATRIA ARMANDA LUBIS',
      'Backend Developer · Web Developer · API Integration',
      '',
      'EDUCATION',
      'D3 Information Systems — Politeknik Negeri Padang',
      '',
      'CORE STACK',
      'PHP, Laravel, Node.js, Express.js, Python, Flask, React, JavaScript, MySQL, PostgreSQL, MongoDB, Docker Compose, Git',
      '',
      'FEATURED SYSTEMS',
      '1. Enterprise E-Commerce Platform (Laravel, PostgreSQL, REST API, Docker Compose)',
      '   - Pessimistic inventory locking, idempotent REST APIs, multi-container deployment.',
      '2. Movie Explorer & Favorites Web App (React, Node.js, Express.js, MongoDB)',
      '   - Server-side API proxy normalizing payloads, debounced search, MongoDB watchlist persistence.',
      '',
      'ORGANIZATIONAL EXPERIENCE',
      'Information Technology Student Association — Peer coding sessions, internal web tools, campus events.',
      '',
      'DIRECT CONTACT',
      `Email: ${PORTFOLIO_PROFILE.email}`,
      `GitHub: ${PORTFOLIO_PROFILE.githubHandle}`,
      `WhatsApp: ${PORTFOLIO_PROFILE.whatsappDisplay}`,
    ].join('\n');

    const blob = new Blob([cvContent], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'Satria_Armanda_Lubis_CV.txt';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    window.setTimeout(() => URL.revokeObjectURL(url), 1000);
  };

  return (
    <div
      role="dialog"
      aria-modal="true"
      aria-labelledby="cv-modal-title"
      onClick={onClose}
      className="fixed inset-0 z-50 bg-dark-surface/80 backdrop-blur-md p-4 flex items-center justify-center"
    >
      <div
        onClick={(e) => e.stopPropagation()}
        className="w-full max-w-2xl rounded-lg bg-dark-surface-container-low border border-dark-outline-variant p-6 md:p-8 flex flex-col gap-5"
      >
        <div className="flex items-start justify-between gap-4 border-b border-dark-outline-variant pb-4">
          <div>
            <span className="font-mono text-mono-sm text-dark-primary">
              CURRICULUM VITAE
            </span>
            <h2
              id="cv-modal-title"
              className="font-headline text-headline-md text-dark-on-surface"
            >
              {PORTFOLIO_PROFILE.name}
            </h2>
            <p className="font-body text-body-md text-dark-on-surface-variant">
              {PORTFOLIO_PROFILE.roleSummary}
            </p>
          </div>
          <button
            type="button"
            onClick={onClose}
            aria-label="Close CV preview"
            className="inline-flex items-center justify-center w-10 h-10 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface hover:border-dark-primary cursor-pointer"
          >
            <X className="w-5 h-5" aria-hidden="true" />
          </button>
        </div>

        <div className="flex flex-col gap-4 font-body text-body-md text-dark-on-surface-variant">
          <div>
            <h3 className="font-body text-title-md text-dark-on-surface mb-1">
              Education
            </h3>
            <p>
              {PORTFOLIO_PROFILE.educationTitle} — {PORTFOLIO_PROFILE.educationInstitution}
            </p>
          </div>
          <div>
            <h3 className="font-body text-title-md text-dark-on-surface mb-1">
              Core Stack
            </h3>
            <p>
              PHP, Laravel, Node.js, Express.js, Python, Flask, React, JavaScript, MySQL,
              PostgreSQL, MongoDB, Docker Compose, Git
            </p>
          </div>
          <div>
            <h3 className="font-body text-title-md text-dark-on-surface mb-1">
              Direct Contact
            </h3>
            <p className="font-mono text-mono-sm text-dark-primary">
              {PORTFOLIO_PROFILE.email} · {PORTFOLIO_PROFILE.githubHandle}
            </p>
          </div>
        </div>

        <div className="flex flex-wrap justify-end gap-3 pt-2 border-t border-dark-outline-variant">
          <button
            type="button"
            onClick={handleDownloadTextCv}
            className="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface font-body text-label-lg hover:border-dark-primary cursor-pointer"
          >
            <Download className="w-4 h-4 text-dark-primary" aria-hidden="true" />
            <span>Save CV (.txt)</span>
          </button>
          <button
            type="button"
            onClick={onClose}
            className="px-5 py-2.5 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg hover:bg-dark-primary-container hover:text-dark-on-primary-container cursor-pointer"
          >
            Close Dossier
          </button>
        </div>
      </div>
    </div>
  );
}

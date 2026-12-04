export interface HighlightItem {
  id: string;
  title: string;
  description: string;
  icon: 'api' | 'storage' | 'deployed_code';
}

export interface OrderRecord {
  id: string;
  channel: string;
  state: 'Settled' | 'Fulfilled' | 'Awaiting Sync';
  total: string;
  latencyMs: number;
  idempotencyKey: string;
}

export interface ServiceNode {
  id: string;
  name: string;
  stack: string;
  detail: string;
  endpoint: string;
}

export interface MovieItem {
  id: string;
  year: number;
  genre: string;
  title: string;
  rating: number;
  initialSaved: boolean;
  runtime: string;
  synopsis: string;
}

export interface StackGroup {
  id: string;
  label: string;
  items: string[];
}

export interface CapabilityItem {
  id: string;
  title: string;
  description: string;
  icon: 'dns' | 'sync_alt' | 'hub' | 'database' | 'layers' | 'terminal';
  relatedStack: string[];
}

export interface CertificationItem {
  title: string;
  subtitle: string;
}

export const PORTFOLIO_PROFILE = {
  initials: 'SAL',
  name: 'Satria Armanda Lubis',
  roleSummary: 'Backend Developer · Web Developer · API Integration',
  headline: 'Building Scalable Applications and Meaningful Digital Experiences.',
  bio: 'I am Satria Armanda Lubis, a software engineer focused on Laravel backends, contract-driven REST APIs, relational database architecture, and containerized microservices. I design systems that stay predictable under load and clear for the teams who maintain them.',
  educationTitle: 'D3 Information Systems',
  educationInstitution: 'Politeknik Negeri Padang',
  educationShort: 'D3 Information Systems · Politeknik Negeri Padang',
  portraitUrl:
    'https://lh3.googleusercontent.com/aida/ALJJyrAzZrvDdoX-MpBIi5obVLw1UJdd3HPJ_jXAHICqo8yTmewREHeje6vYT5f3pF4YzxFQM9DOL153vzr2eLG2JwoPSHs4HdqzkRi568Y25BADvpc2eoXvDfJiEnSyxKvqzakfBWOiVsCEf_spvZnQU17QbZPbW699ccA8E1xQlSFX6ta2EaF4DcebyIxyvL0d0EzbbUtZbTxEfXACOVj3zeBYWbQRFE0L4LuVwW9LsL9duIARVvak5CCu1A',
  email: 'satria.armanda@dev.id',
  githubHandle: 'github.com/satriaarmanda',
  githubUrl: 'https://github.com/satriaarmanda',
  whatsappDisplay: '+62 812-0000-0000',
  whatsappUrl: 'https://wa.me/6281200000000',
};

export const PROJECT_PREVIEW_VIDEOS = {
  ecommerce: import.meta.env.VITE_ECOMMERCE_PREVIEW_VIDEO,
  movie: import.meta.env.VITE_MOVIE_PREVIEW_VIDEO,
};

export const NAV_LINKS = [
  { label: 'Work', href: '#work' },
  { label: 'About', href: '#about' },
  { label: 'Skills', href: '#skills' },
  { label: 'Contact', href: '#contact' },
];

export const HIGHLIGHTS: HighlightItem[] = [
  {
    id: 'rest-apis',
    title: 'Contract-First REST APIs',
    description:
      'Versioned endpoints with strict request validation, consistent JSON error envelopes, and token-based authentication.',
    icon: 'api',
  },
  {
    id: 'relational-data',
    title: 'Relational & Document Data',
    description:
      'Normalized schemas in PostgreSQL and MySQL alongside flexible document models in MongoDB for fast read paths.',
    icon: 'storage',
  },
  {
    id: 'container-delivery',
    title: 'Containerized Delivery',
    description:
      'Isolated multi-service stacks orchestrated with Docker Compose and clean Git branching workflows.',
    icon: 'deployed_code',
  },
];

export const ECOMMERCE_SERVICES: ServiceNode[] = [
  {
    id: 'order-service',
    name: 'order-service',
    stack: 'Laravel 11',
    detail: 'Handles idempotent order creation, pessimistic row locks, and checkout state transitions.',
    endpoint: 'POST /api/v1/orders',
  },
  {
    id: 'catalog-db',
    name: 'catalog-db',
    stack: 'PostgreSQL 16',
    detail: 'ACID primary store holding SKU inventory counts, pricing tiers, and ledger entries.',
    endpoint: 'pg://primary:5432/commerce',
  },
  {
    id: 'webhook-worker',
    name: 'webhook-worker',
    stack: 'Queue Active',
    detail: 'Processes asynchronous payment gateway callbacks with dead-letter retry protection.',
    endpoint: 'POST /api/v1/webhooks/reconcile',
  },
];

export const INITIAL_ORDERS: OrderRecord[] = [
  {
    id: 'ORD-8492',
    channel: 'B2B Portal',
    state: 'Settled',
    total: 'Rp 4.250.000',
    latencyMs: 38,
    idempotencyKey: 'idem_8492_b2b_9f1a',
  },
  {
    id: 'ORD-8491',
    channel: 'Web Store',
    state: 'Fulfilled',
    total: 'Rp 1.890.000',
    latencyMs: 42,
    idempotencyKey: 'idem_8491_web_3c4d',
  },
  {
    id: 'ORD-8490',
    channel: 'Mobile API',
    state: 'Awaiting Sync',
    total: 'Rp 945.000',
    latencyMs: 64,
    idempotencyKey: 'idem_8490_mob_7e2b',
  },
];

export const MOVIE_CATALOG: MovieItem[] = [
  {
    id: 'orbital-drift',
    year: 2024,
    genre: 'SCI-FI',
    title: 'Orbital Drift',
    rating: 8.4,
    initialSaved: true,
    runtime: '128 min',
    synopsis: 'Deep-orbit relay engineers race to restore telemetry before solar storm blackout.',
  },
  {
    id: 'signal-zero',
    year: 2023,
    genre: 'THRILLER',
    title: 'Signal Zero',
    rating: 7.9,
    initialSaved: true,
    runtime: '114 min',
    synopsis: 'A maritime frequency analyst uncovers an encrypted broadcast hidden inside weather buoys.',
  },
  {
    id: 'meridian',
    year: 2022,
    genre: 'DRAMA',
    title: 'Meridian',
    rating: 8.1,
    initialSaved: false,
    runtime: '106 min',
    synopsis: 'Two cartographers chart shifting coastal towns across changing monsoon seasons.',
  },
];

export const STACK_GROUPS: StackGroup[] = [
  {
    id: 'backend',
    label: 'BACKEND & FRAMEWORKS',
    items: ['PHP', 'Laravel 12', 'Node.js', 'Express.js', 'Python', 'Flask'],
  },
  {
    id: 'frontend',
    label: 'FRONTEND',
    items: ['Blade', 'Tailwind CSS 4', 'Alpine.js', 'React', 'JavaScript'],
  },
  {
    id: 'databases',
    label: 'DATABASES',
    items: ['MySQL', 'PostgreSQL', 'MongoDB'],
  },
  {
    id: 'devops',
    label: 'DEVOPS & TOOLING',
    items: ['Vite', 'Docker', 'Docker Compose', 'Git'],
  },
];

export const CAPABILITIES: CapabilityItem[] = [
  {
    id: 'backend-dev',
    title: 'Backend Development',
    description:
      'Maintainable server-side business logic, routing, authentication, and Eloquent ORM services built with Laravel 12, Express.js, and Flask.',
    icon: 'dns',
    relatedStack: ['PHP', 'Laravel 12', 'Node.js', 'Express.js', 'Python', 'Flask'],
  },
  {
    id: 'rest-api',
    title: 'REST API Integration',
    description:
      'Designing and consuming third-party payment, media, and identity APIs with idempotent retries and clear payload contracts.',
    icon: 'sync_alt',
    relatedStack: ['Laravel 12', 'Express.js', 'Node.js', 'Flask'],
  },
  {
    id: 'microservices',
    title: 'Microservices Architecture',
    description:
      'Decoupling domain boundaries into independent containerized services with explicit service contracts and isolated data stores.',
    icon: 'hub',
    relatedStack: ['Docker', 'Docker Compose', 'Node.js', 'Laravel 12', 'PostgreSQL'],
  },
  {
    id: 'database-design',
    title: 'Database Design',
    description:
      'Entity-relationship modeling, index tuning, migration safety, and query optimization across MySQL, PostgreSQL, and MongoDB.',
    icon: 'database',
    relatedStack: ['MySQL', 'PostgreSQL', 'MongoDB'],
  },
  {
    id: 'full-stack',
    title: 'Full Stack Development',
    description:
      'Building responsive Blade + Tailwind CSS 4 + Alpine.js interfaces and React applications bundled with Vite.',
    icon: 'layers',
    relatedStack: ['Blade', 'Tailwind CSS 4', 'Alpine.js', 'React', 'JavaScript', 'Vite', 'Laravel 12'],
  },
  {
    id: 'automation',
    title: 'Automation',
    description:
      'Python and shell scripting for data synchronization, scheduled reporting jobs, and reproducible Docker environments.',
    icon: 'terminal',
    relatedStack: ['Python', 'Docker', 'Docker Compose', 'Vite', 'Git'],
  },
];

export const CERTIFICATIONS: CertificationItem[] = [
  {
    title: 'Backend & REST API Engineering',
    subtitle: 'Laravel · Express.js · API Design',
  },
  {
    title: 'Database Administration & SQL',
    subtitle: 'PostgreSQL · MySQL · Schema Design',
  },
  {
    title: 'Containerized Web Deployment',
    subtitle: 'Docker Compose · Git Workflows',
  },
];

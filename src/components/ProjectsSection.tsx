import { useState } from 'react';
import { motion, useReducedMotion } from 'motion/react';
import {
  ArrowRight,
  Bookmark,
  CheckCircle2,
  Film,
  RefreshCw,
  Search,
  Star,
} from 'lucide-react';
import {
  ECOMMERCE_SERVICES,
  INITIAL_ORDERS,
  MOVIE_CATALOG,
  OrderRecord,
  PROJECT_PREVIEW_VIDEOS,
} from '../data/portfolioData';

export function ProjectsSection() {
  // Case Study 1 state
  const [showEcommerceArch, setShowEcommerceArch] = useState(false);
  const [selectedServiceId, setSelectedServiceId] = useState<string | null>(null);
  const [orders, setOrders] = useState<OrderRecord[]>(INITIAL_ORDERS);
  const [selectedOrderId, setSelectedOrderId] = useState<string | null>(null);

  // Case Study 2 state
  const [showMovieArch, setShowMovieArch] = useState(false);
  const [movieQuery, setMovieQuery] = useState('');
  const [savedMovieIds, setSavedMovieIds] = useState<string[]>(() =>
    MOVIE_CATALOG.filter((m) => m.initialSaved).map((m) => m.id)
  );
  const [inspectedMovieId, setInspectedMovieId] = useState<string | null>(null);
  const reduceMotion = useReducedMotion();

  const selectedService = ECOMMERCE_SERVICES.find((s) => s.id === selectedServiceId) ?? null;
  const selectedOrder = orders.find((o) => o.id === selectedOrderId) ?? null;

  const toggleOrderSync = (orderId: string) => {
    setOrders((prev) =>
      prev.map((order) => {
        if (order.id !== orderId) return order;
        if (order.state === 'Awaiting Sync') {
          return { ...order, state: 'Settled' };
        }
        return order;
      })
    );
  };

  const resetOrders = () => {
    setOrders(INITIAL_ORDERS);
    setSelectedOrderId(null);
  };

  const toggleMovieSaved = (movieId: string) => {
    setSavedMovieIds((prev) =>
      prev.includes(movieId) ? prev.filter((id) => id !== movieId) : [...prev, movieId]
    );
  };

  const filteredMovies = MOVIE_CATALOG.filter((movie) => {
    const q = movieQuery.trim().toLowerCase();
    if (!q) return true;
    return (
      movie.title.toLowerCase().includes(q) ||
      movie.genre.toLowerCase().includes(q) ||
      String(movie.year).includes(q)
    );
  });

  const hasOrderChanges = orders.some(
    (order, idx) => order.state !== INITIAL_ORDERS[idx].state
  );

  return (
    <section
      id="work"
      className="max-w-7xl mx-auto px-4 md:px-12 py-16 md:py-24 flex flex-col gap-12"
    >
      <div className="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-dark-outline-variant pb-6">
        <div className="flex flex-col gap-2">
          <span className="font-mono text-mono-sm text-dark-primary">
            SELECTED CASE STUDIES
          </span>
          <h2 data-word-reveal className="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">
            Production Systems &amp; Applications
          </h2>
        </div>
        <p className="font-body text-body-md text-dark-on-surface-variant max-w-md text-pretty">
          Each project pairs backend service design with a clear operational interface.
        </p>
      </div>

      {/* Case Study 1: Enterprise E-Commerce Platform */}
      <motion.article
        initial={reduceMotion ? false : { opacity: 0, y: 28 }}
        whileInView={{ opacity: 1, y: 0 }}
        viewport={{ once: true, amount: 0.12 }}
        whileHover={reduceMotion ? undefined : { y: -6, scale: 1.005 }}
        transition={{ duration: reduceMotion ? 0 : 0.55, ease: 'easeOut' }}
        className="p-6 md:p-8 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant transition-colors duration-150 ease-state-change hover:border-dark-primary"
      >
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
          <div className="lg:col-span-5 flex flex-col gap-5">
            <header className="flex flex-col gap-2">
              <span className="font-mono text-mono-sm text-dark-primary">
                CASE STUDY 01 · FULL-STACK &amp; MICROSERVICES
              </span>
              <h3 className="font-headline text-headline-md text-dark-on-surface">
                Enterprise E-Commerce Platform
              </h3>
            </header>

            <p className="font-body text-body-md text-dark-on-surface-variant text-pretty">
              A modular commerce backend and operations console engineered for transactional
              integrity. Separates catalog management, order orchestration, and payment webhook
              reconciliation into decoupled services backed by PostgreSQL.
            </p>

            <ul className="flex flex-col gap-2 font-body text-body-md text-dark-on-surface">
              <li className="flex items-start gap-2.5">
                <CheckCircle2
                  className="w-4 h-4 text-dark-primary mt-1 shrink-0"
                  aria-hidden="true"
                />
                <span>Pessimistic inventory locking during concurrent checkout requests</span>
              </li>
              <li className="flex items-start gap-2.5">
                <CheckCircle2
                  className="w-4 h-4 text-dark-primary mt-1 shrink-0"
                  aria-hidden="true"
                />
                <span>Idempotent REST API endpoints with role-based admin access</span>
              </li>
              <li className="flex items-start gap-2.5">
                <CheckCircle2
                  className="w-4 h-4 text-dark-primary mt-1 shrink-0"
                  aria-hidden="true"
                />
                <span>Multi-container local &amp; staging parity via Docker Compose</span>
              </li>
            </ul>

            <div className="flex flex-wrap gap-2 pt-1">
              {['Laravel', 'PostgreSQL', 'REST API', 'Docker Compose'].map((tech) => (
                <span
                  key={tech}
                  className="inline-flex items-center px-3 py-1 rounded-full bg-dark-surface-container-high border border-dark-outline-variant text-dark-on-surface font-mono text-mono-sm"
                >
                  {tech}
                </span>
              ))}
            </div>

            <footer className="pt-2 flex flex-wrap items-center gap-4">
              <button
                type="button"
                aria-expanded={showEcommerceArch}
                onClick={() => setShowEcommerceArch((prev) => !prev)}
                className="inline-flex items-center gap-2 font-body text-label-lg text-dark-primary transition-transform duration-150 ease-state-change hover:translate-x-1 cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-dark-primary rounded-sm"
              >
                <span>
                  {showEcommerceArch ? 'Hide Service Topology' : 'Inspect Service Topology'}
                </span>
                <ArrowRight
                  className={`w-4 h-4 transition-transform duration-150 ${
                    showEcommerceArch ? 'rotate-90' : ''
                  }`}
                  aria-hidden="true"
                />
              </button>
            </footer>

            {showEcommerceArch && (
              <div className="p-4 rounded bg-dark-surface-container border border-dark-outline-variant font-mono text-mono-sm text-dark-on-surface-variant">
                Gateway (Nginx) -&gt; Auth Service (JWT) -&gt; Order Service (Laravel) -&gt;
                PostgreSQL Primary + Redis Queue
              </div>
            )}
          </div>

          {/* Software Dashboard Mockup: Enterprise E-Commerce Console */}
          <div className="lg:col-span-7">
            {PROJECT_PREVIEW_VIDEOS.ecommerce ? (
              <div className="aspect-video rounded-md bg-dark-surface-container-lowest border border-dark-outline-variant overflow-hidden">
                <video
                  src={PROJECT_PREVIEW_VIDEOS.ecommerce}
                  autoPlay
                  muted
                  loop
                  playsInline
                  preload="metadata"
                  aria-label="Enterprise E-Commerce Platform preview"
                  className="w-full h-full object-cover"
                />
              </div>
            ) : (
            <div className="rounded-md bg-dark-surface-container-lowest border border-dark-outline-variant overflow-hidden">
              {/* Window Chrome */}
              <div className="px-4 py-3 bg-dark-surface-container border-b border-dark-outline-variant flex items-center justify-between gap-4">
                <div className="flex items-center gap-2 min-w-0">
                  <span className="w-2.5 h-2.5 rounded-full bg-dark-outline-variant shrink-0" />
                  <span className="w-2.5 h-2.5 rounded-full bg-dark-outline-variant shrink-0" />
                  <span className="w-2.5 h-2.5 rounded-full bg-dark-outline-variant shrink-0" />
                  <span className="ml-2 font-mono text-mono-sm text-dark-on-surface-variant truncate">
                    commerce-admin · /api/v1/orders
                  </span>
                </div>
                <div className="flex items-center gap-2 shrink-0">
                  {hasOrderChanges && (
                    <button
                      type="button"
                      onClick={resetOrders}
                      title="Reset simulated order states"
                      className="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-dark-surface-container-high border border-dark-outline-variant text-dark-on-surface-variant hover:text-dark-on-surface font-mono text-mono-sm cursor-pointer"
                    >
                      <RefreshCw className="w-3 h-3" aria-hidden="true" />
                      <span>Reset</span>
                    </button>
                  )}
                  <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-dark-secondary-container text-dark-on-secondary-container font-mono text-mono-sm">
                    200 OK
                  </span>
                </div>
              </div>

              {/* Dashboard Body */}
              <div className="p-4 md:p-5 flex flex-col gap-4">
                {/* Service Health Strip */}
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                  {ECOMMERCE_SERVICES.map((service) => {
                    const isSelected = selectedServiceId === service.id;
                    return (
                      <button
                        key={service.id}
                        type="button"
                        onClick={() =>
                          setSelectedServiceId(isSelected ? null : service.id)
                        }
                        className={`p-3 rounded text-left border flex items-center justify-between gap-2 transition-colors duration-150 cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-dark-primary ${
                          isSelected
                            ? 'bg-dark-surface-container-high border-dark-primary'
                            : 'bg-dark-surface-container border-dark-outline-variant hover:border-dark-outline'
                        }`}
                      >
                        <div className="flex flex-col min-w-0">
                          <span className="font-mono text-mono-sm text-dark-on-surface-variant truncate">
                            {service.name}
                          </span>
                          <span className="font-body text-label-md text-dark-on-surface truncate">
                            {service.stack}
                          </span>
                        </div>
                        <span
                          className="w-2 h-2 rounded-full bg-dark-primary shrink-0"
                          aria-hidden="true"
                        />
                      </button>
                    );
                  })}
                </div>

                {selectedService && (
                  <div className="px-3 py-2.5 rounded bg-dark-surface-container-high border border-dark-outline-variant flex flex-col gap-1">
                    <div className="flex items-center justify-between gap-2">
                      <span className="font-mono text-mono-sm text-dark-primary">
                        {selectedService.endpoint}
                      </span>
                      <button
                        type="button"
                        onClick={() => setSelectedServiceId(null)}
                        className="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-on-surface cursor-pointer"
                      >
                        Dismiss
                      </button>
                    </div>
                    <p className="font-body text-body-md text-dark-on-surface-variant">
                      {selectedService.detail}
                    </p>
                  </div>
                )}

                {/* Order Pipeline Table */}
                <div className="rounded border border-dark-outline-variant bg-dark-surface-container overflow-x-auto">
                  <table className="w-full text-left border-collapse">
                    <thead>
                      <tr className="border-b border-dark-outline-variant bg-dark-surface-container-high">
                        <th className="py-2.5 px-3 font-mono text-mono-sm text-dark-on-surface-variant">
                          Order ID
                        </th>
                        <th className="py-2.5 px-3 font-mono text-mono-sm text-dark-on-surface-variant">
                          Channel
                        </th>
                        <th className="py-2.5 px-3 font-mono text-mono-sm text-dark-on-surface-variant">
                          State
                        </th>
                        <th className="py-2.5 px-3 font-mono text-mono-sm text-dark-on-surface-variant text-right">
                          Total
                        </th>
                      </tr>
                    </thead>
                    <tbody className="divide-y divide-dark-outline-variant">
                      {orders.map((order) => {
                        const isSelected = selectedOrderId === order.id;
                        return (
                          <tr
                            key={order.id}
                            onClick={() =>
                              setSelectedOrderId(isSelected ? null : order.id)
                            }
                            className={`cursor-pointer transition-colors ${
                              isSelected
                                ? 'bg-dark-surface-container-high/80'
                                : 'hover:bg-dark-surface-container-high/40'
                            }`}
                          >
                            <td className="py-2.5 px-3 font-mono text-mono-sm text-dark-on-surface whitespace-nowrap">
                              {order.id}
                            </td>
                            <td className="py-2.5 px-3 font-body text-body-md text-dark-on-surface-variant whitespace-nowrap">
                              {order.channel}
                            </td>
                            <td className="py-2.5 px-3 whitespace-nowrap">
                              {order.state === 'Settled' && (
                                <span className="inline-flex px-2 py-0.5 rounded-full bg-dark-secondary-container text-dark-on-secondary-container font-mono text-mono-sm">
                                  Settled
                                </span>
                              )}
                              {order.state === 'Fulfilled' && (
                                <span className="inline-flex px-2 py-0.5 rounded-full bg-dark-surface-container-high border border-dark-outline-variant text-dark-on-surface font-mono text-mono-sm">
                                  Fulfilled
                                </span>
                              )}
                              {order.state === 'Awaiting Sync' && (
                                <button
                                  type="button"
                                  onClick={(e) => {
                                    e.stopPropagation();
                                    toggleOrderSync(order.id);
                                  }}
                                  title="Reconcile pending payment webhook"
                                  className="inline-flex px-2 py-0.5 rounded-full bg-dark-surface-container-high border border-dark-outline-variant text-dark-tertiary hover:border-dark-primary font-mono text-mono-sm cursor-pointer"
                                >
                                  Awaiting Sync
                                </button>
                              )}
                            </td>
                            <td className="py-2.5 px-3 font-mono text-mono-sm text-dark-on-surface text-right tabular-nums whitespace-nowrap">
                              {order.total}
                            </td>
                          </tr>
                        );
                      })}
                    </tbody>
                  </table>
                </div>

                {selectedOrder && (
                  <div className="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant flex flex-wrap items-center justify-between gap-2 font-mono text-mono-sm text-dark-on-surface-variant">
                    <span>
                      key: <strong className="text-dark-on-surface font-medium">{selectedOrder.idempotencyKey}</strong>
                    </span>
                    <span className="tabular-nums">
                      p95 latency: <strong className="text-dark-primary font-medium">{selectedOrder.latencyMs}ms</strong>
                    </span>
                  </div>
                )}
              </div>
            </div>
            )}
          </div>
        </div>
      </motion.article>

      {/* Case Study 2: Movie Explorer & Favorites Web App */}
      <motion.article
        initial={reduceMotion ? false : { opacity: 0, y: 28 }}
        whileInView={{ opacity: 1, y: 0 }}
        viewport={{ once: true, amount: 0.12 }}
        whileHover={reduceMotion ? undefined : { y: -6, scale: 1.005 }}
        transition={{ duration: reduceMotion ? 0 : 0.55, ease: 'easeOut' }}
        className="p-6 md:p-8 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant transition-colors duration-150 ease-state-change hover:border-dark-primary"
      >
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
          {/* Software Application Mockup: Movie Explorer UI */}
          <div className="lg:col-span-7 order-2 lg:order-1">
            {PROJECT_PREVIEW_VIDEOS.movie ? (
              <div className="aspect-video rounded-md bg-dark-surface-container-lowest border border-dark-outline-variant overflow-hidden">
                <video
                  src={PROJECT_PREVIEW_VIDEOS.movie}
                  autoPlay
                  muted
                  loop
                  playsInline
                  preload="metadata"
                  aria-label="Movie Explorer project preview"
                  className="w-full h-full object-cover"
                />
              </div>
            ) : (
            <div className="rounded-md bg-dark-surface-container-lowest border border-dark-outline-variant overflow-hidden">
              {/* App Top Bar */}
              <div className="px-4 py-3 bg-dark-surface-container border-b border-dark-outline-variant flex flex-wrap items-center justify-between gap-3">
                <div className="flex items-center gap-2">
                  <Film className="w-4 h-4 text-dark-primary shrink-0" aria-hidden="true" />
                  <span className="font-body text-label-lg text-dark-on-surface">
                    CineVault Explorer
                  </span>
                </div>
                <div className="flex items-center gap-2">
                  <label className="px-3 py-1 rounded bg-dark-surface-container-lowest border border-dark-outline-variant flex items-center gap-2 focus-within:border-dark-primary">
                    <Search
                      className="w-3.5 h-3.5 text-dark-on-surface-variant shrink-0"
                      aria-hidden="true"
                    />
                    <input
                      type="text"
                      value={movieQuery}
                      onChange={(e) => setMovieQuery(e.target.value)}
                      placeholder='query: "sci-fi"'
                      aria-label="Filter movies in CineVault Explorer"
                      className="w-28 sm:w-36 bg-transparent font-mono text-mono-sm text-dark-on-surface placeholder:text-dark-on-surface-variant focus:outline-none"
                    />
                  </label>
                  <span
                    className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-dark-primary text-dark-on-primary font-mono text-mono-sm tabular-nums"
                    title="Saved favorites count"
                  >
                    <Bookmark className="w-3 h-3 fill-current" aria-hidden="true" />
                    <span>{savedMovieIds.length}</span>
                  </span>
                </div>
              </div>

              {/* App Content Grid */}
              <div className="p-4 md:p-5 flex flex-col gap-4">
                {filteredMovies.length === 0 ? (
                  <div className="p-6 rounded border border-dark-outline-variant bg-dark-surface-container text-center flex flex-col items-center gap-2">
                    <p className="font-body text-body-md text-dark-on-surface-variant">
                      No titles matched &ldquo;{movieQuery}&rdquo;.
                    </p>
                    <button
                      type="button"
                      onClick={() => setMovieQuery('')}
                      className="px-3 py-1.5 rounded bg-dark-surface-container-high border border-dark-outline-variant font-mono text-mono-sm text-dark-primary hover:border-dark-primary cursor-pointer"
                    >
                      Clear Filter
                    </button>
                  </div>
                ) : (
                  <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    {filteredMovies.map((movie) => {
                      const isSaved = savedMovieIds.includes(movie.id);
                      const isInspected = inspectedMovieId === movie.id;
                      return (
                        <div
                          key={movie.id}
                          className="rounded border border-dark-outline-variant bg-dark-surface-container p-3 flex flex-col justify-between gap-3"
                        >
                          <button
                            type="button"
                            onClick={() =>
                              setInspectedMovieId(isInspected ? null : movie.id)
                            }
                            className="h-24 w-full text-left rounded-sm bg-dark-surface-container-high border border-dark-outline-variant p-2.5 flex flex-col justify-between transition-colors hover:border-dark-primary cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-dark-primary"
                          >
                            <span
                              className={`font-mono text-mono-sm ${
                                isSaved
                                  ? 'text-dark-primary'
                                  : 'text-dark-on-surface-variant'
                              }`}
                            >
                              {movie.year} · {movie.genre}
                            </span>
                            <span className="font-body text-title-md text-dark-on-surface truncate">
                              {movie.title}
                            </span>
                          </button>

                          <div className="flex items-center justify-between gap-2">
                            <span className="inline-flex items-center gap-1 font-mono text-mono-sm text-dark-on-surface-variant tabular-nums">
                              <Star
                                className="w-3 h-3 fill-current text-dark-on-surface-variant"
                                aria-hidden="true"
                              />
                              <span>{movie.rating.toFixed(1)}</span>
                            </span>
                            <button
                              type="button"
                              onClick={() => toggleMovieSaved(movie.id)}
                              className={`inline-flex items-center gap-1 px-2.5 py-1 rounded font-mono text-mono-sm transition-colors duration-150 cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-dark-primary ${
                                isSaved
                                  ? 'bg-dark-secondary-container text-dark-on-secondary-container'
                                  : 'bg-dark-surface-container-high border border-dark-outline-variant text-dark-on-surface-variant hover:text-dark-on-surface'
                              }`}
                            >
                              {isSaved ? 'Saved' : 'Save'}
                            </button>
                          </div>
                        </div>
                      );
                    })}
                  </div>
                )}

                {inspectedMovieId && (
                  (() => {
                    const m = MOVIE_CATALOG.find((item) => item.id === inspectedMovieId);
                    if (!m) return null;
                    return (
                      <div className="px-3 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant flex flex-col gap-1">
                        <div className="flex items-center justify-between gap-2">
                          <span className="font-mono text-mono-sm text-dark-primary">
                            GET /api/movies/{m.id} · {m.runtime}
                          </span>
                          <button
                            type="button"
                            onClick={() => setInspectedMovieId(null)}
                            className="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-on-surface cursor-pointer"
                          >
                            Close
                          </button>
                        </div>
                        <p className="font-body text-body-md text-dark-on-surface-variant">
                          {m.synopsis}
                        </p>
                      </div>
                    );
                  })()
                )}
              </div>
            </div>
            )}
          </div>

          <div className="lg:col-span-5 order-1 lg:order-2 flex flex-col gap-5">
            <header className="flex flex-col gap-2">
              <span className="font-mono text-mono-sm text-dark-primary">
                CASE STUDY 02 · API INTEGRATION &amp; PERSISTENCE
              </span>
              <h3 className="font-headline text-headline-md text-dark-on-surface">
                Movie Explorer &amp; Favorites Web App
              </h3>
            </header>

            <p className="font-body text-body-md text-dark-on-surface-variant text-pretty">
              A responsive discovery client backed by a custom Express.js API gateway. Aggregates
              external cinema metadata, normalizes search responses, and persists user watchlists
              in MongoDB.
            </p>

            <ul className="flex flex-col gap-2 font-body text-body-md text-dark-on-surface">
              <li className="flex items-start gap-2.5">
                <CheckCircle2
                  className="w-4 h-4 text-dark-primary mt-1 shrink-0"
                  aria-hidden="true"
                />
                <span>
                  Server-side API proxy protecting upstream keys and normalizing payloads
                </span>
              </li>
              <li className="flex items-start gap-2.5">
                <CheckCircle2
                  className="w-4 h-4 text-dark-primary mt-1 shrink-0"
                  aria-hidden="true"
                />
                <span>Debounced real-time search with genre filtering and state sync</span>
              </li>
              <li className="flex items-start gap-2.5">
                <CheckCircle2
                  className="w-4 h-4 text-dark-primary mt-1 shrink-0"
                  aria-hidden="true"
                />
                <span>Persistent favorites CRUD endpoints backed by MongoDB</span>
              </li>
            </ul>

            <div className="flex flex-wrap gap-2 pt-1">
              {['React', 'Node.js', 'Express.js', 'MongoDB'].map((tech) => (
                <span
                  key={tech}
                  className="inline-flex items-center px-3 py-1 rounded-full bg-dark-surface-container-high border border-dark-outline-variant text-dark-on-surface font-mono text-mono-sm"
                >
                  {tech}
                </span>
              ))}
            </div>

            <footer className="pt-2 flex flex-wrap items-center gap-4">
              <button
                type="button"
                aria-expanded={showMovieArch}
                onClick={() => setShowMovieArch((prev) => !prev)}
                className="inline-flex items-center gap-2 font-body text-label-lg text-dark-primary transition-transform duration-150 ease-state-change hover:translate-x-1 cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-dark-primary rounded-sm"
              >
                <span>{showMovieArch ? 'Hide API Flow' : 'Inspect API Flow'}</span>
                <ArrowRight
                  className={`w-4 h-4 transition-transform duration-150 ${
                    showMovieArch ? 'rotate-90' : ''
                  }`}
                  aria-hidden="true"
                />
              </button>
            </footer>

            {showMovieArch && (
              <div className="p-4 rounded bg-dark-surface-container border border-dark-outline-variant font-mono text-mono-sm text-dark-on-surface-variant">
                React Client -&gt; Express.js BFF (/api/movies, /api/favorites) -&gt; External
                TMDB Feed + MongoDB Atlas
              </div>
            )}
          </div>
        </div>
      </motion.article>
    </section>
  );
}

import Alpine from 'alpinejs';
import 'lenis/dist/lenis.css';
import { initializeScrollEffects } from './scrollEffects';

window.Alpine = Alpine;

Alpine.data('cineVaultExplorer', () => ({
    movies: [
        {
            id: 'orbital-drift',
            year: '2024',
            genre: 'SCI-FI',
            title: 'Orbital Drift',
            rating: '8.4',
            saved: true,
        },
        {
            id: 'signal-zero',
            year: '2023',
            genre: 'THRILLER',
            title: 'Signal Zero',
            rating: '7.9',
            saved: true,
        },
        {
            id: 'meridian',
            year: '2022',
            genre: 'DRAMA',
            title: 'Meridian',
            rating: '8.1',
            saved: false,
        },
    ],
    get favCount() {
        return this.movies.filter((movie) => movie.saved).length;
    },
    toggleFavorite(id) {
        const target = this.movies.find((movie) => movie.id === id);
        if (target) {
            target.saved = !target.saved;
        }
    },
}));

Alpine.start();
initializeScrollEffects();


import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Scroll-reveal: fade sections up as they enter the viewport.
// Runs only when the user has no reduced-motion preference.
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

if (prefersReducedMotion.matches) {
    document.querySelectorAll('.reveal-up').forEach((el) => el.classList.add('is-visible'));
} else {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px -10% 0px' });

    document.querySelectorAll('.reveal-up').forEach((el) => observer.observe(el));
}

import {gsap} from 'gsap';
import {ScrollTrigger} from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {
    const mm = gsap.matchMedia();

    mm.add('(prefers-reduced-motion: no-preference)', () => {
        const hero = document.querySelector<HTMLElement>('.Hero');

        if (hero) {
            const intro = gsap.timeline({defaults: {duration: 0.7, ease: 'power2.out'}});

            intro
                .from(hero.querySelectorAll('.hero-eyebrow, .hero-content > *, .hero-buttons'), {y: 20, autoAlpha: 0, stagger: 0.08})
                .fromTo(hero.querySelector('.hero-image img'), {scale: 1.04, autoAlpha: 0}, {scale: 1, autoAlpha: 1, duration: 1.2}, 0)
                .from(hero.querySelectorAll('.hero-hover-item'), {y: 16, autoAlpha: 0, stagger: 0.1}, 0.5);
        }

        gsap.utils.toArray<HTMLElement>('.animatie').forEach((element) => {
            gsap.from(element, {
                y: 20,
                autoAlpha: 0,
                duration: 0.7,
                ease: 'power2.out',
                clearProps: 'transform',
                scrollTrigger: {trigger: element, start: 'top 88%', once: true},
            });
        });

        const items = gsap.utils.toArray<HTMLElement>('.animatie-groep > *');

        gsap.set(items, {y: 24, autoAlpha: 0});

        ScrollTrigger.batch(items, {
            start: 'top 92%',
            once: true,
            onEnter: (batch) => gsap.to(batch, {
                y: 0,
                autoAlpha: 1,
                duration: 0.6,
                ease: 'power2.out',
                stagger: 0.08,
                clearProps: 'transform',
            }),
        });
    });
});

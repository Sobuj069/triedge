import { animate, inView, scroll, stagger } from 'motion';

const EASE_EXPO = [0.16, 1, 0.3, 1];

export function initMotionUI() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    // 1. Top reading scroll progress bar
    const progressBar = document.querySelector('[data-motion-progress]');
    if (progressBar) {
        scroll(animate(progressBar, { scaleX: [0, 1] }, { ease: 'linear' }));
    }

    // 2. Hero entrance stagger (Framer Motion spring feel)
    const heroItems = document.querySelectorAll('[data-hero-stagger]');
    if (heroItems.length > 0) {
        animate(
            heroItems,
            { opacity: [0, 1], y: [26, 0] },
            {
                duration: 0.85,
                delay: stagger(0.09),
                ease: EASE_EXPO,
            }
        );
    }

    // 3. Scroll-linked subtle depth parallax on the hero 3D architectural solar render
    const heroMedia = document.querySelector('[data-hero-parallax]');
    const heroSection = document.querySelector('#hero');
    if (heroMedia && heroSection) {
        scroll(
            animate(heroMedia, {
                y: [0, 38],
                scale: [1, 1.045],
            }),
            {
                target: heroSection,
                offset: ['start start', 'end start'],
            }
        );
    }

    // 4. Viewport reveal animations for sections & cards
    document.querySelectorAll('[data-reveal]').forEach((el) => {
        el.style.opacity = '0';
        inView(
            el,
            () => {
                animate(
                    el,
                    { opacity: [0, 1], y: [28, 0] },
                    { duration: 0.72, ease: EASE_EXPO }
                );
            },
            { margin: '-40px 0px' }
        );
    });

    // 5. Staggered reveal for card groups
    document.querySelectorAll('[data-reveal-group]').forEach((group) => {
        const items = group.querySelectorAll('[data-reveal-item]');
        if (!items.length) return;
        items.forEach((item) => {
            item.style.opacity = '0';
        });
        inView(
            group,
            () => {
                animate(
                    items,
                    { opacity: [0, 1], y: [24, 0] },
                    {
                        duration: 0.68,
                        delay: stagger(0.075),
                        ease: EASE_EXPO,
                    }
                );
            },
            { margin: '-40px 0px' }
        );
    });

    // 6. Subtle hardware-accelerated 3D tilt on studio cards
    document.querySelectorAll('[data-tilt-card]').forEach((card) => {
        const maxTilt = 4.5;

        card.addEventListener('pointermove', (e) => {
            if (window.innerWidth < 1024) return;
            const rect = card.getBoundingClientRect();
            const px = (e.clientX - rect.left) / rect.width - 0.5;
            const py = (e.clientY - rect.top) / rect.height - 0.5;
            const rx = (-py * maxTilt).toFixed(2);
            const ry = (px * maxTilt).toFixed(2);
            card.style.transform = `perspective(1200px) rotateX(${rx}deg) rotateY(${ry}deg) translateY(-3px)`;
        });

        card.addEventListener('pointerleave', () => {
            card.style.transform = 'perspective(1200px) rotateX(0deg) rotateY(0deg) translateY(0px)';
        });
    });
}

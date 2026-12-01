import { animate, scroll, stagger } from 'motion';

const EASE_SPRING = [0.22, 1, 0.36, 1];

export function initMotionUI() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    // 1. Top reading scroll progress bar
    const progressBar = document.querySelector('[data-motion-progress]');
    if (progressBar) {
        scroll(animate(progressBar, { scaleX: [0, 1] }, { ease: 'linear' }));
    }

    // 2. Crisp hero stagger entrance
    const heroItems = document.querySelectorAll('[data-hero-stagger]');
    if (heroItems.length > 0) {
        animate(
            heroItems,
            { opacity: [0, 1], y: [32, 0] },
            {
                duration: 0.9,
                delay: stagger(0.1),
                ease: EASE_SPRING,
            }
        );
    }

    // 3. Smooth scroll-linked parallax on hero 3D solar banner
    const heroMedia = document.querySelector('[data-hero-parallax]');
    const heroSection = document.querySelector('#hero');
    if (heroMedia && heroSection) {
        scroll(
            animate(heroMedia, {
                y: [0, 56],
                scale: [1, 1.07],
            }),
            {
                target: heroSection,
                offset: ['start start', 'end start'],
            }
        );
    }

    // 4. Reliable IntersectionObserver + Motion reveals for sections & banners
    const revealEls = document.querySelectorAll('[data-reveal]');
    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                io.unobserve(el);
                animate(
                    el,
                    { opacity: [0, 1], y: [36, 0], scale: [0.985, 1] },
                    { duration: 0.78, ease: EASE_SPRING }
                );
            });
        },
        { threshold: 0.12 }
    );

    revealEls.forEach((el) => {
        el.style.opacity = '0';
        io.observe(el);
    });

    // 5. Masked word-by-word text reveal animation
    const textEls = document.querySelectorAll('[data-text-animate]');
    const textIo = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                textIo.unobserve(el);
                const inners = el.querySelectorAll('.text-word-inner');
                if (!inners.length) return;
                animate(
                    inners,
                    { y: ['105%', '0%'], opacity: [0, 1] },
                    { duration: 0.72, delay: stagger(0.07), ease: EASE_SPRING }
                );
            });
        },
        { threshold: 0.15 }
    );

    textEls.forEach((el) => {
        const raw = el.textContent.trim();
        if (!raw) return;
        const words = raw.split(/\s+/);
        el.innerHTML = words
            .map(
                (w) =>
                    `<span class="text-word-mask"><span class="text-word-inner" style="opacity:0;transform:translateY(105%)">${w}</span></span>`
            )
            .join(' ');
        textIo.observe(el);
    });

    // 6. Staggered reveal for card groups
    const groupIo = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const group = entry.target;
                groupIo.unobserve(group);
                const items = group.querySelectorAll('[data-reveal-item]');
                if (!items.length) return;
                animate(
                    items,
                    { opacity: [0, 1], y: [32, 0] },
                    { duration: 0.72, delay: stagger(0.09), ease: EASE_SPRING }
                );
            });
        },
        { threshold: 0.1 }
    );

    document.querySelectorAll('[data-reveal-group]').forEach((group) => {
        group.querySelectorAll('[data-reveal-item]').forEach((item) => {
            item.style.opacity = '0';
        });
        groupIo.observe(group);
    });

    // 6. Subtle hardware-accelerated 3D tilt on product & portrait cards
    document.querySelectorAll('[data-tilt-card]').forEach((card) => {
        const maxTilt = 5;
        card.addEventListener('pointermove', (e) => {
            if (window.innerWidth < 1024) return;
            const rect = card.getBoundingClientRect();
            const px = (e.clientX - rect.left) / rect.width - 0.5;
            const py = (e.clientY - rect.top) / rect.height - 0.5;
            card.style.transform = `perspective(1200px) rotateX(${(-py * maxTilt).toFixed(2)}deg) rotateY(${(px * maxTilt).toFixed(2)}deg) translateY(-4px)`;
        });
        card.addEventListener('pointerleave', () => {
            card.style.transform = 'perspective(1200px) rotateX(0deg) rotateY(0deg) translateY(0px)';
        });
    });
}

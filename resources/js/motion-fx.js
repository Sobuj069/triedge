import { animate, scroll, stagger } from 'motion';

const EASE_SPRING = [0.22, 1, 0.36, 1];

/**
 * Parses a formatted stat string like "175.7M", "$50B+", "~41%", "20%"
 * into { prefix, target, decimals, suffix }.
 */
function parseStatValue(raw) {
    const match = String(raw).trim().match(/^([^0-9.-]*)([0-9]+(?:\.[0-9]+)?)(.*)$/);
    if (!match) return null;
    const [, prefix, numStr, suffix] = match;
    const decimals = numStr.includes('.') ? numStr.split('.')[1].length : 0;
    return {
        prefix,
        target: parseFloat(numStr),
        decimals,
        suffix,
    };
}

export function initMotionUI() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    // 1. Top scroll progress bar
    const progressBar = document.querySelector('[data-motion-progress]');
    if (progressBar) {
        scroll(animate(progressBar, { scaleX: [0, 1] }, { ease: 'linear' }));
    }

    // 2. Hero stagger entrance
    const heroItems = document.querySelectorAll('[data-hero-stagger]');
    if (heroItems.length > 0) {
        animate(
            heroItems,
            { opacity: [0, 1], y: [28, 0] },
            {
                duration: 0.85,
                delay: stagger(0.09),
                ease: EASE_SPRING,
            }
        );
    }

    // 3. Scroll-linked parallax on hero 3D solar banner
    const heroMedia = document.querySelector('[data-hero-parallax]');
    const heroSection = document.querySelector('#hero');
    if (heroMedia && heroSection) {
        scroll(
            animate(heroMedia, {
                y: [0, 48],
                scale: [1, 1.06],
            }),
            {
                target: heroSection,
                offset: ['start start', 'end start'],
            }
        );
    }

    // 4. Reliable IntersectionObserver + Motion reveals (mobile & desktop safe)
    const revealEls = document.querySelectorAll('[data-reveal]');
    const revealIo = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                revealIo.unobserve(el);
                animate(
                    el,
                    { opacity: [0, 1], y: [30, 0], scale: [0.985, 1] },
                    { duration: 0.72, ease: EASE_SPRING }
                );
            });
        },
        { threshold: 0.01, rootMargin: '0px 0px -15px 0px' }
    );

    revealEls.forEach((el) => {
        el.style.opacity = '0';
        revealIo.observe(el);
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
                    { duration: 0.68, delay: stagger(0.065), ease: EASE_SPRING }
                );
            });
        },
        { threshold: 0.01, rootMargin: '0px 0px -10px 0px' }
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

    // 6. Smooth Number Count-Up Animation (175.7M, $50B+, ~41%, 20%)
    const counterEls = document.querySelectorAll('[data-count-up]');
    const counterIo = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                counterIo.unobserve(el);

                const parsed = parseStatValue(el.dataset.countUp || el.textContent);
                if (!parsed) return;

                animate(0, parsed.target, {
                    duration: 1.45,
                    ease: EASE_SPRING,
                    onUpdate: (latest) => {
                        const formatted =
                            parsed.decimals > 0
                                ? latest.toFixed(parsed.decimals)
                                : Math.round(latest).toString();
                        el.textContent = `${parsed.prefix}${formatted}${parsed.suffix}`;
                    },
                });
            });
        },
        { threshold: 0.05 }
    );

    counterEls.forEach((el) => {
        const parsed = parseStatValue(el.dataset.countUp || el.textContent);
        if (parsed) {
            const zeroStr = parsed.decimals > 0 ? (0).toFixed(parsed.decimals) : '0';
            el.textContent = `${parsed.prefix}${zeroStr}${parsed.suffix}`;
        }
        counterIo.observe(el);
    });

    // 7. Staggered reveal for card groups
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
                    { opacity: [0, 1], y: [28, 0] },
                    { duration: 0.68, delay: stagger(0.08), ease: EASE_SPRING }
                );
            });
        },
        { threshold: 0.01, rootMargin: '0px 0px -15px 0px' }
    );

    document.querySelectorAll('[data-reveal-group]').forEach((group) => {
        group.querySelectorAll('[data-reveal-item]').forEach((item) => {
            item.style.opacity = '0';
        });
        groupIo.observe(group);
    });

    // 8. Subtle hardware-accelerated 3D tilt on desktop cards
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

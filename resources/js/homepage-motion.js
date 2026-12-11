import { animate, inView, stagger } from 'motion';

const EASING = [0.16, 1, 0.3, 1];
let cleanupCallbacks = [];
let listenersBound = false;

function prefersReducedMotion() {
    return (
        typeof window !== 'undefined' &&
        window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches
    );
}

function cleanupMotion() {
    cleanupCallbacks.forEach((stop) => {
        if (typeof stop === 'function') {
            try {
                stop();
            } catch (_) {
                // Ignore already-disconnected observer cleanup
            }
        }
    });
    cleanupCallbacks = [];
}

export function initHomepageMotion() {
    cleanupMotion();

    if (prefersReducedMotion()) {
        return;
    }

    // 1. Hero Entrance (immediate, subtle fade + slide / scale)
    document.querySelectorAll('[data-motion="hero-content"]').forEach((el) => {
        if (el.dataset.motionDone) return;
        el.dataset.motionDone = '1';
        animate(
            el,
            { opacity: [0, 1], transform: ['translateY(16px)', 'translateY(0px)'] },
            { duration: 0.65, easing: EASING }
        );
    });

    document.querySelectorAll('[data-motion="hero-image"]').forEach((el) => {
        if (el.dataset.motionDone) return;
        el.dataset.motionDone = '1';
        animate(
            el,
            { transform: ['scale(1.04)', 'scale(1)'] },
            { duration: 1.0, easing: EASING }
        );
    });

    // 2. Section Headings & CTA Reveal on Scroll
    document.querySelectorAll('[data-motion="reveal"]').forEach((el) => {
        if (el.dataset.motionDone) return;
        const stop = inView(
            el,
            () => {
                if (el.dataset.motionDone) return;
                el.dataset.motionDone = '1';
                animate(
                    el,
                    { opacity: [0, 1], transform: ['translateY(18px)', 'translateY(0px)'] },
                    { duration: 0.55, easing: EASING }
                );
            },
            { amount: 0.12 }
        );
        cleanupCallbacks.push(stop);
    });

    // 3. Staggered Card Grids
    document.querySelectorAll('[data-motion="stagger-group"]').forEach((group) => {
        if (group.dataset.motionDone) return;
        const items = Array.from(group.querySelectorAll('[data-motion="stagger-item"]'));
        if (items.length === 0) return;

        const stop = inView(
            group,
            () => {
                if (group.dataset.motionDone) return;
                group.dataset.motionDone = '1';
                animate(
                    items,
                    { opacity: [0, 1], transform: ['translateY(16px)', 'translateY(0px)'] },
                    {
                        duration: 0.45,
                        delay: stagger(0.06, { startDelay: 0.04 }),
                        easing: EASING,
                    }
                );
            },
            { amount: 0.08 }
        );
        cleanupCallbacks.push(stop);
    });

    // About page statistics: animate only the configured number, once when visible.
    document.querySelectorAll('[data-motion-counter]').forEach((el) => {
        if (el.dataset.motionCountDone) return;

        const stop = inView(
            el,
            () => {
                if (el.dataset.motionCountDone) return;
                el.dataset.motionCountDone = '1';

                const target = Number(el.dataset.counterTarget);
                const suffix = el.dataset.counterSuffix || '';
                const decimals = Number(el.dataset.counterDecimals || 0);
                if (!Number.isFinite(target)) return;

                const formatter = new Intl.NumberFormat(document.documentElement.lang || 'en', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals,
                });
                el.textContent = `0${suffix}`;

                const controls = animate(0, target, {
                    duration: 1.35,
                    easing: EASING,
                    onUpdate: (value) => {
                        el.textContent = `${formatter.format(Number(value.toFixed(decimals)))}${suffix}`;
                    },
                });
                cleanupCallbacks.push(() => controls.stop());
            },
            { amount: 0.65 }
        );

        cleanupCallbacks.push(stop);
    });
}

if (typeof window !== 'undefined' && !listenersBound) {
    listenersBound = true;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHomepageMotion, { once: true });
    } else {
        initHomepageMotion();
    }

    document.addEventListener('livewire:navigating', cleanupMotion);
    document.addEventListener('livewire:navigated', initHomepageMotion);
}

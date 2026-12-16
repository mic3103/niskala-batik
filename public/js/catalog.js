document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;
    const grid = document.getElementById('catalogGrid');
    const skeletons = document.getElementById('catalogSkeletons');
    const toggle = document.getElementById('cartToggle');
    const drawer = document.getElementById('cartDrawer');
    const close = document.getElementById('cartClose');
    const scrim = document.getElementById('cartScrim');

    const finishSkeleton = () => {
        root.classList.remove('js-loading-catalog');
    };

    if (grid && skeletons) {
        const images = Array.from(grid.querySelectorAll('img'));
        const imageLoads = images.map((image) => {
            if (image.complete) {
                return Promise.resolve();
            }

            return new Promise((resolve) => {
                image.addEventListener('load', resolve, { once: true });
                image.addEventListener('error', resolve, { once: true });
            });
        });

        Promise.race([
            Promise.all(imageLoads),
            new Promise((resolve) => window.setTimeout(resolve, 1100)),
        ]).then(() => window.setTimeout(finishSkeleton, 300));
    } else {
        finishSkeleton();
    }

    if (!toggle || !drawer || !close || !scrim) {
        return;
    }

    const setCartOpen = (isOpen) => {
        toggle.setAttribute('aria-expanded', String(isOpen));
        drawer.setAttribute('aria-hidden', String(!isOpen));
        drawer.classList.toggle('is-open', isOpen);
        scrim.hidden = !isOpen;
        document.body.classList.toggle('cart-open', isOpen);
        if (isOpen) {
            close.focus();
        } else {
            toggle.focus();
        }
    };

    toggle.addEventListener('click', () => {
        setCartOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });
    close.addEventListener('click', () => setCartOpen(false));
    scrim.addEventListener('click', () => setCartOpen(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setCartOpen(false);
        }
    });
});

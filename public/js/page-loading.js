(() => {
    const overlay = document.createElement('div');
    overlay.className = 'page-loading-overlay';
    overlay.setAttribute('role', 'status');
    overlay.setAttribute('aria-live', 'polite');
    overlay.setAttribute('aria-hidden', 'true');
    overlay.innerHTML = '<span class="page-loading-brand">Niskala Batik</span>';
    document.body.append(overlay);

    let hideTimer;
    const show = () => {
        window.clearTimeout(hideTimer);
        overlay.setAttribute('aria-hidden', 'false');
        overlay.classList.add('is-visible');
    };
    const hide = () => {
        hideTimer = window.setTimeout(() => {
            overlay.classList.remove('is-visible');
            overlay.setAttribute('aria-hidden', 'true');
        }, 220);
    };

    show();

    if (document.readyState === 'complete') {
        hide();
    } else {
        window.addEventListener('load', hide, { once: true });
        window.setTimeout(hide, 5000);
    }

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented) {
            return;
        }

        const target = event.target;
        if (!(target instanceof Element)) {
            return;
        }

        const anchor = target.closest('a');
        if (!anchor || anchor.target || anchor.hasAttribute('download')) {
            return;
        }

        const destination = new URL(anchor.href, window.location.href);
        if (destination.origin !== window.location.origin) {
            return;
        }

        if (destination.pathname === window.location.pathname) {
            return;
        }

        if (anchor.dataset.noPageLoading !== undefined) {
            return;
        }

        show();
    });

    document.addEventListener('submit', (event) => {
        if (event.target.dataset.pageLoading !== undefined) {
            show();
        }
    });
})();

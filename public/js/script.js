document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('siteHeader');
    const scrollProgress = document.getElementById('scrollProgress');
    const navToggle = document.getElementById('navToggle');
    const primaryNav = document.getElementById('primaryNav');
    const navLinks = document.querySelectorAll('.nav-link');

    /* ----------------------------------------------------------------------
       1. Populate Empty Product Titles Gracefully (Preserves .katalog_produk)
       ---------------------------------------------------------------------- */
    document.querySelectorAll('.katalog_produk').forEach((heading) => {
        if (!heading.textContent.trim() && heading.dataset.defaultTitle) {
            heading.textContent = heading.dataset.defaultTitle;
        }
    });

    /* ----------------------------------------------------------------------
       2. Mobile Hamburger Navigation Toggle
       ---------------------------------------------------------------------- */
    const setMenuState = (isOpen) => {
        navToggle.setAttribute('aria-expanded', String(isOpen));
        primaryNav.classList.toggle('open', isOpen);
        document.body.style.overflow = isOpen ? 'hidden' : '';
    };

    if (navToggle && primaryNav) {
        navToggle.addEventListener('click', () => {
            const isExpanded = navToggle.getAttribute('aria-expanded') === 'true';
            setMenuState(!isExpanded);
        });

        // Close mobile menu when clicking a link
        primaryNav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setMenuState(false));
        });

        // Close mobile menu on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && primaryNav.classList.contains('open')) {
                setMenuState(false);
                navToggle.focus();
            }
        });

        // Reset menu state if resized back to desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768 && primaryNav.classList.contains('open')) {
                setMenuState(false);
            }
        });
    }

    /* ----------------------------------------------------------------------
       3. Scroll Effects: Sticky Header Shadow & Top Reading Progress Bar
       ---------------------------------------------------------------------- */
    const handleScroll = () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;

        if (header) {
            header.classList.toggle('scrolled', header.hasAttribute('data-always-scrolled') || scrollTop > 20);
        }

        if (scrollProgress && docHeight > 0) {
            const progress = Math.min((scrollTop / docHeight) * 100, 100);
            scrollProgress.style.width = `${progress}%`;
        }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    /* ----------------------------------------------------------------------
       4. Smooth In-Page Scroll for Homepage Sections (Keeps hrefs intact)
       ---------------------------------------------------------------------- */
    document.querySelectorAll('[data-scroll]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const targetSelector = anchor.getAttribute('data-scroll');
            const targetEl = targetSelector ? document.querySelector(targetSelector) : null;

            // Only intercept if the target section exists on the current page
            if (targetEl) {
                e.preventDefault();
                targetEl.scrollIntoView({ behavior: 'smooth' });

                navLinks.forEach((link) => link.classList.remove('active'));
                if (anchor.classList.contains('nav-link')) {
                    anchor.classList.add('active');
                }
            }
        });
    });

    /* ----------------------------------------------------------------------
       5. Intersection Observer for Scroll-Triggered Reveal Animations
       ---------------------------------------------------------------------- */
    const revealElements = document.querySelectorAll('.reveal');

    // Beri jeda berurutan (stagger) khusus untuk anak elemen di dalam [data-stagger]
    document.querySelectorAll('[data-stagger]').forEach((group) => {
        const items = group.querySelectorAll('.reveal');
        items.forEach((item, index) => {
            item.style.transitionDelay = `${index * 130}ms`;
        });
    });

    // Beri jeda berurutan untuk elemen di dalam Hero
    document.querySelectorAll('.hero-content .reveal').forEach((item, index) => {
        item.style.transitionDelay = `${index * 140}ms`;
    });

    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const target = entry.target;
                        target.classList.add('is-visible');

                        // Bersihkan transition-delay setelah animasi selesai agar hover tidak lambat
                        target.addEventListener(
                            'transitionend',
                            () => {
                                target.classList.add('reveal-done');
                            },
                            { once: true }
                        );

                        observer.unobserve(target);
                    }
                });
            },
            {
                threshold: 0.14,
                rootMargin: '0px 0px -50px 0px',
            }
        );

        revealElements.forEach((el) => revealObserver.observe(el));
    } else {
        revealElements.forEach((el) => el.classList.add('is-visible', 'reveal-done'));
    }
});
/* Code Wave — small vanilla JS, no dependencies */
(function () {
    document.documentElement.classList.add('js');

    // Navbar background on scroll
    const nav = document.getElementById('nav');
    const onScroll = () => nav && nav.classList.toggle('is-scrolled', window.scrollY > 20);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Mobile menu
    const toggle = document.getElementById('navToggle');
    const menu = document.getElementById('navMenu');
    const setMenu = (open) => {
        if (!toggle || !menu) return;
        menu.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        document.body.classList.toggle('menu-open', open);
    };
    if (toggle) {
        toggle.addEventListener('click', () => setMenu(!menu.classList.contains('is-open')));
        menu.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setMenu(false)));
        document.addEventListener('keydown', (e) => e.key === 'Escape' && setMenu(false));
    }

    // Reveal on scroll
    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        revealEls.forEach((el) => {
            // stagger siblings in grids
            const siblings = el.parentElement ? [...el.parentElement.children].filter((c) => c.classList.contains('reveal')) : [];
            const i = siblings.indexOf(el);
            if (i > 0) el.style.transitionDelay = Math.min(i * 80, 400) + 'ms';
            io.observe(el);
        });
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // Animated counters
    const counters = document.querySelectorAll('[data-count]');
    const animate = (el) => {
        const target = parseInt(el.dataset.count, 10) || 0;
        const duration = 1600;
        const start = performance.now();
        const step = (now) => {
            const p = Math.min((now - start) / duration, 1);
            el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };
    if ('IntersectionObserver' in window) {
        const co = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) { animate(entry.target); co.unobserve(entry.target); }
            });
        }, { threshold: 0.6 });
        counters.forEach((c) => co.observe(c));
    } else {
        counters.forEach((c) => (c.textContent = c.dataset.count));
    }

    // Project filters
    const filters = document.querySelectorAll('.filter');
    const cards = document.querySelectorAll('#projectsGrid .pcard');
    filters.forEach((btn) => {
        btn.addEventListener('click', () => {
            const f = btn.dataset.filter;
            filters.forEach((b) => {
                b.classList.toggle('is-active', b === btn);
                b.setAttribute('aria-selected', String(b === btn));
            });
            cards.forEach((card) => {
                const show = f === 'all' || card.dataset.category === f;
                card.classList.toggle('is-hidden', !show);
                if (show) card.classList.add('is-visible');
            });
        });
    });
})();

document.addEventListener('DOMContentLoaded', () => {
    // Smooth Scroll Perlahan Lalu Cepat (easeInCubic / easeInQuart) untuk section di halaman utama
    function scrollSlowThenFast(targetEl, duration = 900) {
        if (!targetEl) return;
        const navHeight = 80;
        const startY = window.scrollY;
        const targetY = Math.max(0, targetEl.getBoundingClientRect().top + window.scrollY - navHeight);
        const distance = targetY - startY;
        if (Math.abs(distance) < 2) return;

        let startTime = null;
        const easeInCubic = (t) => t * t * t;

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            const elapsed = timestamp - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = easeInCubic(progress);

            window.scrollTo(0, startY + distance * eased);

            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        }

        window.requestAnimationFrame(step);
    }

    // Travela/mlaku.io Navbar Scroll Spy & Smooth Scroll (khusus saat berada di halaman utama)
    const navLinks = document.querySelectorAll('.travela-nav-link[data-nav-section]');
    const sections = ['home', 'destinasi', 'about', 'services']
        .map((id) => ({ id, el: document.getElementById(id) }))
        .filter((item) => item.el !== null);

    const isLandingPage = sections.length > 0;

    if (navLinks.length > 0) {
        const setActiveNav = (activeId) => {
            navLinks.forEach((link) => {
                if (link.dataset.navSection === activeId) {
                    link.classList.add('bg-travela-navy', 'text-white');
                    link.classList.remove('hover:text-travela-navy');
                } else {
                    link.classList.remove('bg-travela-navy', 'text-white');
                    link.classList.add('hover:text-travela-navy');
                }
            });
        };

        navLinks.forEach((link) => {
            link.addEventListener('click', (e) => {
                const targetId = link.dataset.navSection;
                const targetEl = document.getElementById(targetId);

                if (isLandingPage && targetEl) {
                    e.preventDefault();
                    setActiveNav(targetId);
                    history.replaceState(null, '', '#' + targetId);
                    scrollSlowThenFast(targetEl, 900);
                }
                // Jika bukan di halaman utama, biarkan link mengarah langsung ke /wisata#section tanpa scroll dari home
            });
        });

        if (isLandingPage) {
            const onScroll = () => {
                const scrollPos = window.scrollY + 140;
                let currentId = sections[0].id;
                for (const sec of sections) {
                    if (sec.el.offsetTop <= scrollPos) {
                        currentId = sec.id;
                    }
                }
                setActiveNav(currentId);
            };

            window.addEventListener('scroll', onScroll, { passive: true });
            if (window.location.hash) {
                const hashId = window.location.hash.replace('#', '');
                if (sections.some((s) => s.id === hashId)) {
                    setActiveNav(hashId);
                }
            } else {
                onScroll();
            }
        }
    }

    // Tombol CTA di halaman utama (Discover Now & Jelajahi Sekarang)
    document.querySelectorAll('[data-smooth-scroll]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            const targetId = trigger.dataset.smoothScroll;
            const targetEl = document.getElementById(targetId);
            if (targetEl) {
                e.preventDefault();
                history.replaceState(null, '', '#' + targetId);
                scrollSlowThenFast(targetEl, 900);
            }
        });
    });
});

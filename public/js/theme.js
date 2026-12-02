document.addEventListener('DOMContentLoaded', () => {
    // Smooth Scroll (easeInOutCubic) untuk section di halaman utama
    function scrollSmoothToSection(targetEl, duration = 750) {
        if (!targetEl) return;
        const navHeight = 80;
        const startY = window.scrollY;
        const targetY = Math.max(0, targetEl.getBoundingClientRect().top + window.scrollY - navHeight);
        const distance = targetY - startY;
        if (Math.abs(distance) < 2) return;

        let startTime = null;
        const easeInOutCubic = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            const elapsed = timestamp - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = easeInOutCubic(progress);

            window.scrollTo(0, startY + distance * eased);

            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        }

        window.requestAnimationFrame(step);
    }

    // mlaku.io Navbar Scroll Spy & Smooth Scroll (khusus saat berada di halaman utama)
    const navLinks = document.querySelectorAll('.travela-nav-link[data-nav-section]');
    const sections = ['home', 'destinasi', 'about', 'services', 'newsletter']
        .map((id) => ({ id, el: document.getElementById(id) }))
        .filter((item) => item.el !== null);

    const isLandingPage = sections.length > 0;

    const setActiveNav = (activeId) => {
        navLinks.forEach((link) => {
            if (link.dataset.navSection === activeId) {
                link.classList.add('bg-[#13357B]', 'text-white');
                link.classList.remove('hover:text-[#13357B]');
            } else {
                link.classList.remove('bg-[#13357B]', 'text-white');
                link.classList.add('hover:text-[#13357B]');
            }
        });
    };

    if (navLinks.length > 0) {
        navLinks.forEach((link) => {
            link.addEventListener('click', (e) => {
                const targetId = link.dataset.navSection;
                const targetEl = document.getElementById(targetId);

                if (isLandingPage && targetEl) {
                    e.preventDefault();
                    setActiveNav(targetId);
                    history.replaceState(null, '', '#' + targetId);
                    scrollSmoothToSection(targetEl, 750);
                }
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
                const hashTarget = document.getElementById(hashId);
                if (sections.some((s) => s.id === hashId) && hashTarget) {
                    setActiveNav(hashId);
                    setTimeout(() => scrollSmoothToSection(hashTarget, 750), 80);
                }
            } else {
                onScroll();
            }
        }
    }

    // Tombol CTA & Navigasi Footer di halaman utama
    document.querySelectorAll('[data-smooth-scroll]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            const targetId = trigger.dataset.smoothScroll;
            const targetEl = document.getElementById(targetId);
            if (isLandingPage && targetEl) {
                e.preventDefault();
                setActiveNav(targetId);
                history.replaceState(null, '', '#' + targetId);
                scrollSmoothToSection(targetEl, 750);
            }
        });
    });
});

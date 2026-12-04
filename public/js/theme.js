document.addEventListener('DOMContentLoaded', () => {
    let activeScrollRaf = null;
    let isProgrammaticScroll = false;

    const getNavHeight = () => {
        const nav = document.querySelector('nav');
        return nav ? nav.offsetHeight : 80;
    };

    // Custom Smooth Scroll (easeInOutCubic, 900ms) tanpa konflik CSS scroll-behavior
    function scrollSmoothToSection(targetEl, duration = 900) {
        if (!targetEl) return;

        if (activeScrollRaf !== null) {
            cancelAnimationFrame(activeScrollRaf);
            activeScrollRaf = null;
        }

        const navHeight = getNavHeight();
        const startY = window.scrollY;
        const targetY = Math.max(0, targetEl.getBoundingClientRect().top + window.scrollY - navHeight);
        const distance = targetY - startY;

        if (Math.abs(distance) < 2) {
            isProgrammaticScroll = false;
            return;
        }

        isProgrammaticScroll = true;
        document.documentElement.style.scrollBehavior = 'auto';

        let startTime = null;
        const easeInOutCubic = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            const elapsed = timestamp - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = easeInOutCubic(progress);

            window.scrollTo({
                top: startY + distance * eased,
                behavior: 'instant',
            });

            if (progress < 1) {
                activeScrollRaf = window.requestAnimationFrame(step);
            } else {
                activeScrollRaf = null;
                isProgrammaticScroll = false;
            }
        }

        activeScrollRaf = window.requestAnimationFrame(step);
    }

    // mlaku.io Navbar Scroll Spy & Smooth Scroll (khusus saat berada di halaman utama)
    const navLinks = document.querySelectorAll('.travela-nav-link[data-nav-section]');
    const sections = ['home', 'about', 'services', 'destinasi', 'newsletter']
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

    const navigateToSection = (targetId) => {
        const targetEl = document.getElementById(targetId);
        if (!isLandingPage || !targetEl) return false;

        setActiveNav(targetId);
        history.replaceState(null, '', '#' + targetId);
        scrollSmoothToSection(targetEl, 900);
        return true;
    };

    if (navLinks.length > 0) {
        navLinks.forEach((link) => {
            link.addEventListener('click', (e) => {
                const targetId = link.dataset.navSection;
                if (navigateToSection(targetId)) {
                    e.preventDefault();
                }
            });
        });

        if (isLandingPage) {
            const onScroll = () => {
                if (isProgrammaticScroll) return;

                const scrollPos = window.scrollY + getNavHeight() + 60;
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
                    setTimeout(() => scrollSmoothToSection(hashTarget, 900), 80);
                }
            } else {
                onScroll();
            }
        }
    }

    // Tombol CTA, Mobile Menu, & Navigasi Footer di halaman utama
    document.querySelectorAll('[data-smooth-scroll]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            const targetId = trigger.dataset.smoothScroll;
            if (navigateToSection(targetId)) {
                e.preventDefault();
            }
        });
    });
});

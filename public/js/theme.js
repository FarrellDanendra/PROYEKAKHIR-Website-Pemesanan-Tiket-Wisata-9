document.addEventListener('DOMContentLoaded', () => {
    const mobileMenuBtn = document.getElementById('mobile-sidebar-toggle');
    const sidebar = document.getElementById('rubick-sidebar');

    if (mobileMenuBtn && sidebar) {
        mobileMenuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('hidden');
        });
    }

    // Travela Navbar Scroll Spy & Click Active Block
    const navLinks = document.querySelectorAll('.travela-nav-link[data-nav-section]');
    if (navLinks.length > 0) {
        const sections = ['home', 'destinasi', 'about', 'services']
            .map((id) => ({ id, el: document.getElementById(id) }))
            .filter((item) => item.el !== null);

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
            link.addEventListener('click', () => {
                setActiveNav(link.dataset.navSection);
            });
        });

        if (sections.length > 0) {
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

    // Infinite Looping Carousels (Works even with 2-3 items)
    document.querySelectorAll('.carousel-track').forEach((track) => {
        const originals = Array.from(track.children);
        if (originals.length < 2) return;

        track.classList.remove('snap-x', 'snap-mandatory', 'scroll-smooth');

        const firstWidth = originals[0].getBoundingClientRect().width || 340;
        const gap = 24;
        const setWidth = originals.length * (firstWidth + gap);

        // Clone sets before and after so it always overflows & loops seamlessly
        const cloneCount = Math.max(2, Math.ceil((track.clientWidth * 2) / setWidth));
        for (let c = 0; c < cloneCount; c++) {
            originals.forEach((item) => {
                const cloneAfter = item.cloneNode(true);
                cloneAfter.setAttribute('aria-hidden', 'true');
                track.appendChild(cloneAfter);
            });
        }
        for (let c = 0; c < cloneCount; c++) {
            [...originals].reverse().forEach((item) => {
                const cloneBefore = item.cloneNode(true);
                cloneBefore.setAttribute('aria-hidden', 'true');
                track.insertBefore(cloneBefore, track.firstChild);
            });
        }

        const startOffset = setWidth * cloneCount;
        track.scrollLeft = startOffset;

        const normalizeLoop = () => {
            if (track.scrollLeft <= setWidth * 0.5) {
                track.scrollLeft += setWidth;
            } else if (track.scrollLeft >= startOffset + setWidth * 1.5) {
                track.scrollLeft -= setWidth;
            }
        };

        track.addEventListener('scroll', normalizeLoop, { passive: true });

        // Drag-to-Scroll with cursor
        let isDown = false;
        let hasDragged = false;
        let startX = 0;
        let scrollLeft = 0;

        track.addEventListener('mousedown', (e) => {
            isDown = true;
            hasDragged = false;
            track.classList.add('cursor-grabbing');
            startX = e.pageX - track.offsetLeft;
            scrollLeft = track.scrollLeft;
        });

        track.addEventListener('mouseleave', () => {
            isDown = false;
            track.classList.remove('cursor-grabbing');
        });

        track.addEventListener('mouseup', () => {
            isDown = false;
            track.classList.remove('cursor-grabbing');
        });

        track.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - track.offsetLeft;
            const walk = (x - startX) * 1.4;
            if (Math.abs(x - startX) > 6) {
                hasDragged = true;
            }
            track.scrollLeft = scrollLeft - walk;
            normalizeLoop();
        });

        track.addEventListener('click', (e) => {
            if (hasDragged) {
                e.preventDefault();
                e.stopPropagation();
                hasDragged = false;
            }
        }, true);

        // Mouse wheel horizontal scroll
        track.addEventListener('wheel', (e) => {
            if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
                e.preventDefault();
                track.scrollLeft += e.deltaY;
                normalizeLoop();
            }
        }, { passive: false });
    });

    // Prev / Next Arrow Buttons
    document.querySelectorAll('[data-carousel-target]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const track = document.getElementById(btn.dataset.carouselTarget);
            if (!track) return;
            const direction = btn.dataset.carouselDir === 'prev' ? -1 : 1;
            const step = 374;
            track.scrollBy({ left: direction * step, behavior: 'smooth' });
        });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    // Mobile Menu
    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const openIcon = document.getElementById('menu-icon-open');
    const closeIcon = document.getElementById('menu-icon-close');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', !expanded);
            mobileMenu.classList.toggle('hidden');
            openIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });

        // Tutup menu saat link diklik
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                menuToggle.setAttribute('aria-expanded', 'false');
                mobileMenu.classList.add('hidden');
                openIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            });
        });
    }

    // Active Navigation Links (Scrollspy)
    const navLinks = document.querySelectorAll('.nav-pill, [data-nav-link]');
    const sections = Array.from(navLinks)
        .map(link => {
            const href = link.getAttribute('href');
            if (href && href.startsWith('#')) {
                return document.getElementById(href.substring(1));
            }
            return null;
        })
        .filter(Boolean);

    function updateActiveLink() {
        let currentSection = null;
        let minDistance = Infinity;

        sections.forEach((section, index) => {
            const rect = section.getBoundingClientRect();
            const distance = Math.abs(rect.top - 100);
            if (rect.top <= 100 && distance < minDistance) {
                minDistance = distance;
                currentSection = section;
            }
        });

        navLinks.forEach((link, index) => {
            const href = link.getAttribute('href');
            const target = href && href.startsWith('#') ? document.getElementById(href.substring(1)) : null;

            if (target === currentSection) {
                // Active state
                link.classList.add('bg-neutral-800', 'text-white', 'border', 'border-electric-blue/50');
                link.classList.remove('text-neutral-400');
            } else {
                // Inactive state
                link.classList.remove('bg-neutral-800', 'text-white', 'border', 'border-electric-blue/50');
                link.classList.add('text-neutral-400');
            }
        });
    }

    // Update on scroll
    if (sections.length > 0) {
        window.addEventListener('scroll', updateActiveLink, { passive: true });
        updateActiveLink(); // Initial call
    }

    // Update when link is clicked
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            if (href && href.startsWith('#')) {
                // Give time for scroll to complete
                setTimeout(updateActiveLink, 100);
            }
        });
    });
});

/**
 * Arena Maroon - interaksi halaman publik
 */
(function () {
    'use strict';

    // Navbar berubah menjadi solid saat halaman di-scroll
    var nav = document.getElementById('siteNav');

    function toggleNavbar() {
        if (!nav) return;
        nav.classList.toggle('scrolled', window.scrollY > 24);
    }

    toggleNavbar();
    window.addEventListener('scroll', toggleNavbar, { passive: true });

    // Elemen .reveal muncul perlahan ketika masuk ke layar
    var items = document.querySelectorAll('.reveal');

    if (!('IntersectionObserver' in window)) {
        items.forEach(function (el) {
            el.classList.add('in');
        });
        return;
    }

    var observer = new IntersectionObserver(
        function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 }
    );

    items.forEach(function (el) {
        observer.observe(el);
    });
})();

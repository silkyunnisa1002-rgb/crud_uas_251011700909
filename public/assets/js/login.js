/**
 * Arena Maroon - halaman login
 */
(function () {
    'use strict';

    var tombol = document.getElementById('togglePassword');
    var input = document.getElementById('password');

    if (!tombol || !input) return;

    // Tampilkan / sembunyikan password
    tombol.addEventListener('click', function () {
        var terlihat = input.type === 'text';
        input.type = terlihat ? 'password' : 'text';
        tombol.querySelector('i').className = terlihat ? 'bi bi-eye' : 'bi bi-eye-slash';
        tombol.setAttribute('aria-label', terlihat ? 'Tampilkan password' : 'Sembunyikan password');
    });
})();

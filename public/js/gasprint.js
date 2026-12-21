/* GasPrint | Bagian Naila */
/* GasPrint - efek halaman. Pemilik: Naila (dibuat saat rapat awal). */
(function () {
    // 1. Paragraf .gp-reveal: tiap kata berubah dari abu-abu ke hitam saat di-scroll.
    document.querySelectorAll('.gp-reveal').forEach(function (el) {
        var words = el.textContent.trim().split(/\s+/);
        el.innerHTML = words.map(function (w) { return '<span class="w">' + w + '</span>'; }).join(' ');
    });

    function updateReveal() {
        document.querySelectorAll('.gp-reveal').forEach(function (el) {
            var rect = el.getBoundingClientRect();
            var vh = window.innerHeight;
            // 0 saat paragraf baru masuk dari bawah, 1 saat sudah di tengah layar.
            var progress = (vh * 0.9 - rect.top) / (rect.height + vh * 0.4);
            progress = Math.max(0, Math.min(1, progress));
            var spans = el.querySelectorAll('.w');
            var nyala = Math.round(progress * spans.length);
            spans.forEach(function (s, i) { s.classList.toggle('on', i < nyala); });
        });
    }
    window.addEventListener('scroll', updateReveal, { passive: true });
    window.addEventListener('resize', updateReveal);
    updateReveal();

    // 2. Elemen .gp-fadein muncul halus saat masuk layar.
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
            });
        }, { threshold: 0.15 });
        document.querySelectorAll('.gp-fadein').forEach(function (el) { io.observe(el); });
    } else {
        document.querySelectorAll('.gp-fadein').forEach(function (el) { el.classList.add('is-visible'); });
    }

    // 3. Navbar publik jadi solid setelah melewati hero.
    var nav = document.querySelector('.gp-nav[data-auto-solid]');
    if (nav) {
        var cek = function () { nav.classList.toggle('gp-nav-solid', window.scrollY > window.innerHeight * 0.8); };
        window.addEventListener('scroll', cek, { passive: true });
        cek();
    }
})();

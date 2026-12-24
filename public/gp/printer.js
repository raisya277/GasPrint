// GasPrint | Bagian Naila - animasi kertas pada printer beranda.
(() => {
    const machine = document.querySelector('.hero .machine');
    if (!machine) return;

    const extent = machine.querySelector('#extent');
    const ink = machine.querySelector('#ink');
    const lamp = machine.querySelector('#lamp');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    let frame, start, visible = true;

    function render(seconds) {
        const progress = Math.max(0, Math.min(1, (seconds - 0.38) / 1.94));
        // Buka kertas dari celah printer, lalu ikuti lengkungannya dengan teks.
        const feed = 178 * (1 - (1 - progress) ** 2);
        const y = feed - 74;
        const x = 215 - 46 * Math.exp(-Math.max(0, y) / 31);
        const angle = 8 + 20 * Math.exp(-Math.max(0, y) / 22);
        extent.setAttribute('height', feed);
        ink.setAttribute('transform', 'translate(' + x + ' ' + y + ') skewX(' + angle + ')');
        lamp.style.opacity = progress > 0 && progress < 1 ? 0.55 + 0.45 * Math.cos(seconds * 20) : 1;
    }

    function play(now) {
        render(Math.max(0, now - start) / 1000 % 6);
        frame = requestAnimationFrame(play);
    }

    function update() {
        cancelAnimationFrame(frame);
        if (reduced.matches || !visible) {
            render(3);
            return;
        }
        start = performance.now();
        render(0);
        frame = requestAnimationFrame(play);
    }

    update();
    reduced.addEventListener('change', update);
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            if (visible === entry.isIntersecting) return;
            visible = entry.isIntersecting;
            update();
        }).observe(machine);
    }
})();

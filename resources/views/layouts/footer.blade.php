{{-- GasPrint | Bagian Naila - footer bersama dari beranda --}}
<footer class="gp-end">
    <div class="end-wrap">
        <div class="end-grid">
            <div class="end-hours"><small>JAM BUKA</small>Buka <b>24 jam.</b><span>Kiamat tutup.</span></div>
            <button class="end-printer" aria-label="Cetak ulang daftar anggota Adnan, Naila, Raisya" type="button">
            <svg aria-hidden="true" viewBox="0 0 300 256" font-family="Plus Jakarta Sans" fill="#101d49">
            <defs><linearGradient id="gp-end-lid" x2="0" y2="1"><stop stop-color="#fffda4"/><stop offset="1" stop-color="#f7e636"/></linearGradient><linearGradient id="gp-end-face" x2="0" y2="1"><stop stop-color="#528cc5"/><stop offset="1" stop-color="#214778"/></linearGradient><linearGradient id="gp-end-roll" x2="0" y2="1"><stop stop-color="#9eabc3"/><stop offset=".15" stop-color="#fff"/><stop offset="1" stop-color="#fffbea"/></linearGradient><clipPath id="gp-end-slot"><rect x="40" y="70" width="220" height="190"/></clipPath></defs>
            <rect x="5" y="29" width="290" height="76" rx="17" fill="url(#gp-end-face)"/>
            <path d="M7 28L25 6Q29 2 38 2H262Q272 2 276 7L293 28Q298 37 286 37H14Q2 37 7 28" fill="url(#gp-end-lid)"/>
            <rect x="54" y="14" width="192" height="7" rx="4"/>
            <circle class="end-lamp" cx="268" cy="53" r="5" fill="#ffef45"/>
            <text x="25" y="56" font-weight="800" font-size="14" letter-spacing="-1" fill="white">GasPrint</text>
            <rect x="33" y="65" width="234" height="25" rx="7" fill="#08112c"/>
            <g clip-path="url(#gp-end-slot)"><g class="end-paper">
            <path fill="url(#gp-end-roll)" d="M50 70H250V239l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 l-5 5 -5 -5 Z"/>
            <text x="150" y="104" text-anchor="middle" font-size="13" font-weight="800" letter-spacing="2">ANGGOTA</text>
            <path d="M69 115H231M69 202H231" stroke="#65748b" stroke-dasharray="4 3"/>
            <g font-size="17" font-weight="700"><text x="70" y="137">Adnan</text><text x="207" y="137" fill="#5076a2" font-family="monospace">01</text><text x="70" y="162">Naila</text><text x="207" y="162" fill="#5076a2" font-family="monospace">02</text><text x="70" y="187">Raisya</text><text x="207" y="187" fill="#5076a2" font-family="monospace">03</text></g>
            @for ($bar = 75; $bar < 225; $bar += 4)
                <rect x="{{ $bar }}" y="212" width="{{ 1 + $bar % 3 }}" height="15"/>
            @endfor
            </g></g></svg></button>
            <a class="end-up" href="#atas" aria-label="Kembali ke atas">↑</a>
        </div>
        <div class="end-credit">© {{ date('Y') }} GasPrint <span>Tugas PWBF</span></div>
    </div>
    <div class="end-birds" aria-hidden="true">
        @foreach([11,22,29,71,77,84,92] as $x)
            <svg style="left:{{$x}}%;top:calc(var(--unit)*{{($x*11)%49}});width:calc(var(--unit)*{{12+$x%20}})" viewBox="0 0 30 12">
                <path fill="currentColor" d="M0 1Q10 1 15 7Q22 1 30 0Q20 4 15 11Q10 5 0 1"/>
            </svg>
        @endforeach
    </div>
    <div class="end-brand" aria-hidden="true">GasPrint</div>
</footer>
<script>
(() => {
    const printer = document.querySelector('.gp-end .end-printer');
    printer.addEventListener('click', () => {
        const paper = printer.querySelector('.end-paper');
        paper.getAnimations?.().forEach(animation => animation.currentTime = 0);
    });
    const brand = document.querySelector('.gp-end .end-brand');
    if (!('IntersectionObserver' in window)) return;
    new IntersectionObserver(([entry]) => {
        brand.classList.toggle('lit', entry.isIntersecting);
    }, {threshold: 0.7}).observe(brand);
})();
</script>

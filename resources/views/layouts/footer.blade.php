{{-- GasPrint | Bagian Naila - footer bersama dari beranda --}}
<footer class="gp-end">
    <div class="end-wrap">
        <div class="end-grid">
            <div><small>ANGGOTA</small>Adnan<br>Naila<br>Raisya</div>
            <div><small>JAM BUKA</small>Senin–Sabtu<br>08.00–20.00 WIB</div>
            <div>
                <small>MENU</small>
                <a href="{{ route('home') }}#atas">Beranda</a>
                <a href="{{ route('home') }}#layanan">Layanan</a>
                <a href="{{ route('home') }}#harga">Daftar harga</a>
                @if(request()->routeIs('home'))
                    <button type="button" data-dialog="cara">Cara pesan</button>
                @else
                    <a href="{{ route('cara-pesan') }}">Cara pesan</a>
                @endif
            </div>
            <div>
                <small>AKUN</small>
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('profil.edit') }}">Profil</a>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}">Daftar</a>
                @endauth
                @if(!auth()->check() || auth()->user()->isCustomer())
                    <a href="{{ route('pesanan.create') }}">Buat pesanan</a>
                @endif
            </div>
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
    const brand = document.querySelector('.gp-end .end-brand');
    if (!('IntersectionObserver' in window)) return;
    new IntersectionObserver(([entry]) => {
        brand.classList.toggle('lit', entry.isIntersecting);
    }, {threshold: 0.7}).observe(brand);
})();
</script>

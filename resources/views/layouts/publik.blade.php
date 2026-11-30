{{-- Layout halaman publik. Pemilik: Anggota 2.
     Dipakai juga oleh: halaman login/daftar (Deta) dan katalog ATK (Anggota 3) lewat @extends.
     Halaman dengan hero (beranda) menulis @section('nav_transparan', '1') supaya navbar transparan di atas langit. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Print, Jilid & ATK Kampus') · GasPrint</title>
    <meta name="description" content="GasPrint: pesan print, jilid, dan alat tulis kampus secara online. Harga langsung terhitung, bayar QRIS atau di tempat.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/gasprint.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php
    $menu = [
        ['home', 'Beranda'],
        ['layanan', 'Layanan'],
        ['atk.katalog', 'Katalog ATK'],
        ['cara-pesan', 'Cara Pesan'],
        ['lacak', 'Lacak'],
        ['kontak', 'Kontak'],
    ];
    $transparan = View::hasSection('nav_transparan');
@endphp

<nav class="gp-nav {{ $transparan ? '' : 'gp-nav-solid' }}" @if ($transparan) data-auto-solid @endif>
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="gp-logo">GasPrint<span>.</span></a>

        <div class="gp-nav-links d-none d-lg-flex">
            @foreach ($menu as [$nama, $label])
                @if (Route::has($nama))
                    <a href="{{ route($nama) }}" class="{{ request()->routeIs($nama) ? 'active' : '' }}">{{ $label }}</a>
                @endif
            @endforeach
        </div>

        <div class="d-flex align-items-center gap-2">
            @auth
                <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}" class="btn-pill btn-pill-sm">Dashboard</a>
            @else
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="gp-small text-decoration-none d-none d-sm-inline me-2">Masuk</a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-pill btn-pill-sm">Daftar</a>
                @endif
            @endauth
            <button class="btn btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuHp" aria-label="Menu">
                <i class="bi bi-list fs-4"></i>
            </button>
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-end" tabindex="-1" id="menuHp">
    <div class="offcanvas-header">
        <span class="gp-logo">GasPrint<span>.</span></span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body vstack gap-3 fs-5">
        @foreach ($menu as [$nama, $label])
            @if (Route::has($nama))
                <a href="{{ route($nama) }}" class="text-decoration-none">{{ $label }}</a>
            @endif
        @endforeach
    </div>
</div>

@unless ($transparan)
    <div class="gp-nav-spacer"></div>
@endunless

@if (session('sukses') || session('gagal'))
    <div class="container {{ $transparan ? 'position-absolute start-50 translate-middle-x' : '' }}" style="z-index: 30; {{ $transparan ? 'top: 90px;' : '' }}">
        @if (session('sukses')) <div class="alert alert-success rounded-4 border-0 mt-3">{{ session('sukses') }}</div> @endif
        @if (session('gagal')) <div class="alert alert-danger rounded-4 border-0 mt-3">{{ session('gagal') }}</div> @endif
    </div>
@endif

@yield('content')

<footer class="gp-footer mt-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <h2 class="gp-h3 mb-1">Lacak pesananmu</h2>
                <p class="gp-small" style="color:rgba(255,255,255,.6)">Masukkan kode pesanan, contoh GP-0012.</p>
                @if (Route::has('lacak'))
                    <form action="{{ route('lacak') }}" method="GET" class="d-flex align-items-center gap-2">
                        <input name="kode" class="gp-underline-input" placeholder="Kode pesanan" aria-label="Kode pesanan">
                        <button class="btn btn-link text-white fs-4 p-0" aria-label="Lacak"><i class="bi bi-arrow-right"></i></button>
                    </form>
                @endif
            </div>
            <div class="col-6 col-lg-3">
                {{-- Ganti dengan alamat & kontak toko yang sebenarnya --}}
                <div class="gp-eyebrow mb-2" style="color:rgba(255,255,255,.45)">Lokasi</div>
                <p class="gp-small mb-3">Area kampus<br>(ganti dengan alamat toko)</p>
                <div class="gp-eyebrow mb-2" style="color:rgba(255,255,255,.45)">Jam buka</div>
                <p class="gp-small mb-0">Senin–Sabtu<br>08.00–20.00</p>
            </div>
            <div class="col-6 col-lg-2">
                <div class="gp-eyebrow mb-2" style="color:rgba(255,255,255,.45)">Menu</div>
                <ul class="list-unstyled vstack gap-1 gp-small">
                    @foreach ($menu as [$nama, $label])
                        @if (Route::has($nama))
                            <li><a href="{{ route($nama) }}">{{ $label }}</a></li>
                        @endif
                    @endforeach
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <div class="gp-eyebrow mb-2" style="color:rgba(255,255,255,.45)">Akun</div>
                <ul class="list-unstyled vstack gap-1 gp-small">
                    @if (Route::has('login')) <li><a href="{{ route('login') }}">Masuk</a></li> @endif
                    @if (Route::has('register')) <li><a href="{{ route('register') }}">Daftar</a></li> @endif
                    @if (Route::has('pesanan.create')) <li><a href="{{ route('pesanan.create') }}">Buat pesanan</a></li> @endif
                </ul>
            </div>
        </div>
        <div class="d-flex justify-content-between gp-small mt-5" style="color:rgba(255,255,255,.45)">
            <span>© {{ date('Y') }} GasPrint</span>
            <span>Tugas PWBF</span>
        </div>
        <div class="gp-footer-wordmark" aria-hidden="true">GasPrint</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/gasprint.js') }}"></script>
@stack('scripts')
</body>
</html>

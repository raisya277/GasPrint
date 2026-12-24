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
    <link href="/inter.css" rel="stylesheet">
    <link href="/bootstrap.min.css" rel="stylesheet">
    <link href="/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/css/gasprint.css" rel="stylesheet">
    @stack('styles')
<link rel="stylesheet" href="/gp/header.css">
<link rel="stylesheet" href="/gp/tilt.css">
<script defer src="/gp/tilt.js"></script>
<link rel="stylesheet" href="{{ asset('gp/footer.css') }}">
</head>
<body id="atas">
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

@include('layouts.footer')

<script src="/bootstrap.bundle.min.js"></script>
<script src="/js/gasprint.js"></script>
@stack('scripts')
</body>
</html>

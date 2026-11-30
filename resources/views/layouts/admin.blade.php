{{-- Layout admin. Pemilik: Deta.
     Dipakai juga oleh CRUD layanan (Anggota 2) dan CRUD produk (Anggota 3) lewat @extends('layouts.admin').
     Menu memakai Route::has supaya tidak error saat route anggota lain belum di-merge. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · GasPrint Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/gasprint.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php
    $menuUtama = [
        ['admin.dashboard', 'admin.dashboard', 'bi-grid-1x2', 'Dashboard'],
        ['kasir.index', 'kasir.*', 'bi-cash-coin', 'Kasir'],
        ['percetakan.index', 'percetakan.*', 'bi-printer', 'Antrean Percetakan'],
    ];
    $menuKelola = [
        ['admin.users.index', 'admin.users.*', 'bi-people', 'Pengguna'],
        ['admin.layanan.index', 'admin.layanan.*', 'bi-tags', 'Layanan & Harga'],
        ['admin.produk.index', 'admin.produk.*', 'bi-box-seam', 'Produk ATK'],
        ['admin.laporan', 'admin.laporan', 'bi-graph-up-arrow', 'Laporan Penjualan'],
    ];
@endphp
<div class="gp-app">
    <aside class="gp-sidebar gp-no-print">
        <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="gp-logo d-block px-2 mb-4">GasPrint<span>.</span></a>

        <div class="gp-side-label">Utama</div>
        <nav class="nav flex-column gap-1">
            @foreach ($menuUtama as [$nama, $pola, $ikon, $label])
                @if (Route::has($nama))
                    <a class="nav-link {{ request()->routeIs($pola) ? 'active' : '' }}" href="{{ route($nama) }}"><i class="bi {{ $ikon }}"></i>{{ $label }}</a>
                @endif
            @endforeach
        </nav>

        <div class="gp-side-label">Kelola</div>
        <nav class="nav flex-column gap-1">
            @foreach ($menuKelola as [$nama, $pola, $ikon, $label])
                @if (Route::has($nama))
                    <a class="nav-link {{ request()->routeIs($pola) ? 'active' : '' }}" href="{{ route($nama) }}"><i class="bi {{ $ikon }}"></i>{{ $label }}</a>
                @endif
            @endforeach
        </nav>

        <div class="gp-side-label">Akun</div>
        <nav class="nav flex-column gap-1">
            <a class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}" href="{{ route('profil.edit') }}"><i class="bi bi-person-circle"></i>{{ auth()->user()->name }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="nav-link w-100 text-start border-0 bg-transparent"><i class="bi bi-box-arrow-right"></i>Keluar</button>
            </form>
        </nav>
    </aside>

    <main class="gp-main">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <div class="gp-eyebrow">@yield('eyebrow', 'Admin')</div>
                <h1 class="gp-h2 mb-0">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="gp-no-print">@yield('actions')</div>
        </div>

        @if (session('sukses'))
            <div class="alert alert-success rounded-4 border-0">{{ session('sukses') }}</div>
        @endif
        @if (session('gagal'))
            <div class="alert alert-danger rounded-4 border-0">{{ session('gagal') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger rounded-4 border-0">
                <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/gasprint.js') }}"></script>
@stack('scripts')
</body>
</html>

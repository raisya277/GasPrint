{{-- Layout halaman customer. Pemilik: Anggota 2.
     Dipakai juga oleh halaman pembayaran (Anggota 3) dan profil (Deta) lewat @extends. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ trim(strip_tags($__env->yieldContent('title', 'Akun'))) }} · GasPrint</title>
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
        ['customer.dashboard', 'customer.dashboard', 'Dashboard'],
        ['pesanan.create', 'pesanan.*', 'Buat Pesanan'],
        ['customer.riwayat', 'customer.riwayat', 'Riwayat'],
        ['atk.katalog', 'atk.*', 'Katalog ATK'],
    ];
    $jumlahNotif = auth()->user()->unreadNotifications()->count();
@endphp

<nav class="gp-nav gp-nav-solid">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="gp-logo">GasPrint<span>.</span></a>
        <div class="gp-nav-links d-none d-lg-flex">
            @foreach ($menu as [$nama, $pola, $label])
                @if (Route::has($nama))
                    <a href="{{ route($nama) }}" class="{{ request()->routeIs($pola) ? 'active' : '' }}">{{ $label }}</a>
                @endif
            @endforeach
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('customer.dashboard') }}#notifikasi" class="position-relative text-decoration-none fs-5" aria-label="Notifikasi">
                <i class="bi bi-bell"></i>
                @if ($jumlahNotif > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background:var(--gp-accent);font-size:.6rem">{{ $jumlahNotif }}</span>
                @endif
            </a>
            <div class="dropdown">
                <button class="btn-pill btn-pill-sm dropdown-toggle" data-bs-toggle="dropdown">{{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }}</button>
                <ul class="dropdown-menu dropdown-menu-end rounded-4 shadow-sm border-0">
                    @foreach ($menu as [$nama, $pola, $label])
                        @if (Route::has($nama))
                            <li class="d-lg-none"><a class="dropdown-item" href="{{ route($nama) }}">{{ $label }}</a></li>
                        @endif
                    @endforeach
                    @if (Route::has('profil.edit'))
                        <li><a class="dropdown-item" href="{{ route('profil.edit') }}">Profil</a></li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="dropdown-item">Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
<div class="gp-nav-spacer"></div>

<main class="container py-4 py-lg-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="gp-eyebrow">@yield('eyebrow', 'Akun saya')</div>
            <h1 class="gp-h1 mb-0">@yield('title', 'Dashboard')</h1>
        </div>
        <div>@yield('actions')</div>
    </div>

    @if (! auth()->user()->hasVerifiedEmail() && Route::has('verification.notice'))
        <div class="alert rounded-4 border-0 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background:#fff4e5">
            <span><i class="bi bi-envelope-exclamation me-2"></i>Email belum diverifikasi. Kamu baru bisa memesan setelah verifikasi.</span>
            <a href="{{ route('verification.notice') }}" class="btn-pill btn-pill-sm">Verifikasi</a>
        </div>
    @endif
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/gasprint.js') }}"></script>
@stack('scripts')
</body>
</html>

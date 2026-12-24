{{-- Layout halaman customer. Pemilik: Anggota 2.
     Dipakai juga oleh halaman pembayaran (Anggota 3) dan profil (Deta) lewat @extends. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ trim(strip_tags($__env->yieldContent('title', 'Akun'))) }} · GasPrint</title>
    <link rel="stylesheet" href="/gp/font.css">
    <link href="/inter.css" rel="stylesheet">
    <link href="/bootstrap.min.css" rel="stylesheet">
    <link href="/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/css/gasprint.css" rel="stylesheet">
    <link href="/gp/customer.css" rel="stylesheet">
    @stack('styles')
<link rel="stylesheet" href="/gp/header.css">
<link rel="stylesheet" href="{{ asset('gp/footer.css') }}">
</head>
<body id="atas">
@php
    $kodeTerbaru = App\Models\Order::where('user_id',auth()->id())->aktif()->latest('id')->value('kode');
    $menu = [
        ['customer.dashboard', 'customer.dashboard', 'Dashboard'],
        ['pesanan.create', 'pesanan.*', 'Buat Pesanan'],
        ['customer.riwayat', 'customer.riwayat', 'Riwayat'],
        ['atk.katalog', 'atk.*', 'Katalog ATK'],
        ['lacak', 'lacak', 'Lacak'],
    ];
    $jumlahNotif = auth()->user()->unreadNotifications()->count();
@endphp

<nav class="gp-nav gp-nav-solid">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="gp-logo" aria-label="Beranda GasPrint"><svg viewBox="0 0 60 52" width="60" fill="currentColor"><path d="M12 1h35v10H12zM0 40V20q0-7 7-7h45q7 0 7 7v20h-9V28H10v12zM14 31h31v10q0 10-11 10H6q8-4 8-20"/><path stroke="#F7EB4F" stroke-width="2.6" d="M20 38h19m-21 6h14"/><circle cx="50" cy="20" r="3" fill="#F7EB4F"/></svg></a>
        <div class="gp-nav-links d-none d-lg-flex">
            @foreach ($menu as [$nama, $pola, $label])
                @if (Route::has($nama))
                    <a href="{{ route($nama, $nama==='lacak' && $kodeTerbaru ? ['kode'=>$kodeTerbaru] : []) }}" class="{{ request()->routeIs($pola) ? 'active' : '' }}">{{ $label }}</a>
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
                <button aria-expanded="false" class="btn-pill btn-pill-sm dropdown-toggle" data-bs-toggle="dropdown"> <i class="bi bi-person-circle"></i><span class="text-truncate">{{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }}</span></button>
                <ul class="dropdown-menu dropdown-menu-end rounded-4 shadow-sm border-0">
                    @foreach ($menu as [$nama, $pola, $label])
                        @if (Route::has($nama))
                            <li class="d-lg-none"><a class="dropdown-item" href="{{ route($nama, $nama==='lacak' && $kodeTerbaru ? ['kode'=>$kodeTerbaru] : []) }}">{{ $label }}</a></li>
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
    @unless(request()->routeIs('customer.dashboard'))
    <div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="gp-eyebrow">@yield('eyebrow', 'Akun saya')</div>
            <h1 class="gp-h1 mb-0">@yield('title', 'Dashboard')</h1>
        </div>
        <div>@yield('actions')</div>
    </div>

    @endunless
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
@include('layouts.footer')

<script src="/bootstrap.bundle.min.js"></script>
<script src="/js/gasprint.js"></script>
@stack('scripts')
</body>
</html>

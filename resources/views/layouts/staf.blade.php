{{-- Layout staf (kasir & percetakan). Pemilik: Anggota 3. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Staf') · GasPrint Staf</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/gasprint.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php
    $role = auth()->user()->role;
    $menu = [];
    if (in_array($role, ['kasir', 'admin'], true)) {
        $menu[] = ['kasir.index', 'kasir.*', 'bi-cash-coin', 'Kasir'];
    }
    if (in_array($role, ['percetakan', 'admin'], true)) {
        $menu[] = ['percetakan.index', 'percetakan.*', 'bi-printer', 'Antrean Percetakan'];
    }
    if ($role === 'admin') {
        $menu[] = ['admin.dashboard', 'admin.*', 'bi-grid-1x2', 'Dashboard Admin'];
    }
@endphp
<div class="gp-app">
    <aside class="gp-sidebar gp-no-print">
        <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="gp-logo d-block px-2 mb-1">GasPrint<span>.</span></a>
        <div class="px-2 mb-4 gp-small" style="color:rgba(255,255,255,.5)">{{ auth()->user()->labelRole() }}</div>

        <div class="gp-side-label">Kerja</div>
        <nav class="nav flex-column gap-1">
            @foreach ($menu as [$nama, $pola, $ikon, $label])
                @if (Route::has($nama))
                    <a class="nav-link {{ request()->routeIs($pola) ? 'active' : '' }}" href="{{ route($nama) }}"><i class="bi {{ $ikon }}"></i>{{ $label }}</a>
                @endif
            @endforeach
        </nav>

        @if (Route::has('kasir.cari') && in_array($role, ['kasir', 'admin'], true))
            <div class="gp-side-label">Cari pesanan</div>
            <form action="{{ route('kasir.cari') }}" method="GET" class="px-2">
                <input name="kode" class="form-control form-control-sm" placeholder="GP-0012" style="background:#1a1a1d;border-color:#333;color:#fff">
            </form>
        @endif

        <div class="gp-side-label">Akun</div>
        <nav class="nav flex-column gap-1">
            @if (Route::has('profil.edit'))
                <a class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}" href="{{ route('profil.edit') }}"><i class="bi bi-person-circle"></i>{{ auth()->user()->name }}</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="nav-link w-100 text-start border-0 bg-transparent"><i class="bi bi-box-arrow-right"></i>Keluar</button>
            </form>
        </nav>
    </aside>

    <main class="gp-main">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <div class="gp-eyebrow">@yield('eyebrow', 'Staf')</div>
                <h1 class="gp-h2 mb-0">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="gp-no-print">@yield('actions')</div>
        </div>

        @if (session('sukses')) <div class="alert alert-success rounded-4 border-0">{{ session('sukses') }}</div> @endif
        @if (session('gagal')) <div class="alert alert-danger rounded-4 border-0">{{ session('gagal') }}</div> @endif
        @if ($errors->any())
            <div class="alert alert-danger rounded-4 border-0"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/gasprint.js') }}"></script>
@stack('scripts')
</body>
</html>

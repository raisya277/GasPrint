<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') · GasPrint</title>
<link rel="stylesheet" href="/bootstrap.min.css">
<link rel="stylesheet" href="/bootstrap-icons.min.css">
<link rel="stylesheet" href="/gp/font.css">
<link rel="stylesheet" href="/css/gasprint.css">
<link rel="stylesheet" href="/gp/customer.css">
<link rel="stylesheet" href="/gp/kasir.css">
<script defer src="/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="/gp/percetakan.css">
<script defer src="/gp/percetakan.js"></script>
<link rel="stylesheet" href="/gp/header.css">
<link rel="stylesheet" href="{{ asset('gp/footer.css') }}">
</head>
<body id="atas">
<nav class="gp-nav gp-nav-solid">
<div class="container d-flex justify-content-between align-items-center">
<a href="/" class="gp-logo" aria-label="Beranda GasPrint">@include('layouts.logo-kasir')</a>
<div class="gp-nav-links d-none d-lg-flex">
@foreach(['baru'=>'Pesanan baru','diproses'=>'Diproses','siap'=>'Siap diambil','riwayat'=>'Riwayat'] as $key=>$name)
<a href="/percetakan?tab={{$key}}" @class(['active'=>($tab??null)===$key])>{{ $name }}</a>
@endforeach
</div>
<div class="dropdown">
<button class="btn-pill dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-person-circle"></i><span class="text-truncate">{{ auth()->user()->name }}</span></button>
<div class="dropdown-menu dropdown-menu-end border-0 shadow rounded-4">
<a class="dropdown-item" href="/percetakan">Dashboard percetakan</a>
@if(auth()->user()->isAdmin())<a class="dropdown-item" href="/admin">Dashboard admin</a>@endif
<a class="dropdown-item" href="/profil">Profil</a>
<form method="post" action="/logout">@csrf<button class="dropdown-item">Keluar</button></form>
</div>
</div>
</nav>
<div class="gp-nav-spacer"></div>
<main class="container py-4 pb-5">
@if(session('sukses'))<div class="alert alert-success rounded-4" role="status">{{ session('sukses') }}</div>@endif
@if(session('gagal') || $errors->any())<div class="alert alert-danger rounded-4" role="alert">{{ session('gagal') ?: $errors->first() }}</div>@endif
@unless(request()->routeIs('percetakan.index'))
<a class="back" href="/percetakan?tab={{$tab??'baru'}}"><i class="bi bi-arrow-left"></i> Kembali ke antrean</a>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 my-4"><h1 class="gp-h1 m-0">@yield('title')</h1>@yield('actions')</div>
@endunless
@yield('content')
</main>
@include('layouts.footer')
@stack('scripts')
</body></html>

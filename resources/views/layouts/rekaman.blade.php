{{-- GasPrint | Bagian Naila - navigasi publik --}}
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') · GasPrint</title>
<link rel="stylesheet" href="/gp/font.css"><link rel="stylesheet" href="/bootstrap-icons.min.css"><link rel="stylesheet" href="/gp/site.css?v=3">
<script defer src="/gp/site.js"></script>
@stack('head')
<link rel="stylesheet" href="/gp/header.css">
<link rel="stylesheet" href="/gp/tilt.css?v=2">
<script defer src="/gp/tilt.js"></script>
<link rel="stylesheet" href="{{ asset('gp/footer.css') }}">
</head>
<body id="atas" class="{{ request()->routeIs('lacak')?'tracking':'home' }}">
<header>
<a href="/" aria-label="GasPrint"><svg viewBox="0 0 60 52" width="60" fill="currentColor"><path d="M12 1h35v10H12zM0 40V20q0-7 7-7h45q7 0 7 7v20h-9V28H10v12zM14 31h31v10q0 10-11 10H6q8-4 8-20"/><path stroke="#F7EB4F" stroke-width="2.6" d="M20 38h19m-21 6h14"/><circle cx="50" cy="20" r="3" fill="#F7EB4F"/></svg></a>
<nav id="nav"><a class="{{request()->routeIs('home')?'active':''}}" href="/">Beranda</a><a class="{{ request()->routeIs('layanan')?'active':'' }}" href="/#layanan">Layanan</a><a href="/#tentang">Tentang Kami</a><a href="{{ route('cara-pesan') }}">Cara Pesan</a><a class="{{request()->routeIs('lacak')?'active':''}}" href="/lacak">Lacak</a><a href="/#lokasi">Lokasi</a></nav>
<div class="accounts">@auth<a class="pill" href="/dashboard">Dashboard</a>@else<a href="/login">Masuk</a><a class="pill" href="/register">Daftar</a>@endauth<button id="menu" aria-controls="nav" aria-expanded="false" aria-label="Menu"><i class="bi bi-list"></i></button></div>
</header>
@yield('content')
@include('layouts.footer')

</body></html>

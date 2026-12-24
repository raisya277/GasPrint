<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Dashboard Admin · GasPrint</title>
<!--styles-->
@foreach(['bootstrap.min','bootstrap-icons.min','gp/font','css/gasprint','gp/customer','gp/kasir','gp/admin'] as $style)
<link href="/{{$style}}.css" rel="stylesheet">
@endforeach
<!--endstyles-->
<link rel="stylesheet" href="/gp/header.css">
<link rel="stylesheet" href="{{ asset('gp/footer.css') }}">
</head>
<body id="atas">
<nav class="gp-nav gp-nav-solid">
<div class="container d-flex justify-content-between align-items-center">
<a class="gp-logo" href="/" aria-label="Beranda GasPrint">@include('layouts.logo-kasir')</a>
<div id="links"></div>
<!--account-->
<details class="account"><summary class="btn-pill"><i class="bi bi-person-circle"></i> Admin <i class="bi bi-chevron-down"></i></summary>
<div class="gp-panel"><a href="/">Beranda</a><a href="/kasir">Kasir</a><a href="/percetakan">Percetakan</a><a href="/profil">Profil</a><form method="POST" action="/logout">@csrf<button>Keluar</button></form></div></details>
<!--endaccount-->
</div>
</nav>
<div class="gp-nav-spacer"></div>
<main class="container py-4 pb-5">
<section class="cashhero">
<div><div class="gp-eyebrow" id="date"></div><h1 class="gp-h1" id="heading"></h1></div>
<svg viewBox="0 0 330 170" class="register" aria-hidden="true">
<g transform="rotate(-5 165 90)">
<path fill="#101D49" d="M119 151h75l-12-30h-51z"/><rect x="89" y="147" width="134" height="10" rx="5" fill="#101D49"/>
<rect x="43" y="14" width="229" height="124" rx="13" fill="#101D49"/><rect x="53" y="24" width="209" height="94" rx="6" fill="white"/>
<path stroke="#bad9f6" stroke-width="4" d="M69 41h48m-48 9h29"/>
<path stroke="#82B0DB" stroke-width="17" d="M84 106V92m31 14V78m31 28V86m31 20V65m31 41V52"/>
<path stroke="#101D49" stroke-width="4" stroke-linejoin="round" stroke-linecap="round" fill="none" d="M77 80l37-18 30 9 57-36m-12 1 13-2-1 12"/>
<circle cx="157" cy="128" r="3" fill="#F7EB4F"/>
<circle cx="252" cy="101" r="44" fill="#F7EB4F" stroke="#101D49" stroke-width="6"/><circle cx="252" cy="101" r="34" fill="none" stroke="#dfc634" stroke-width="3"/>
<text x="252" y="111" font-size="30" text-anchor="middle" font-weight="900" fill="#101D49">Rp</text>
<path d="M24 39v28M10 53h28m254-29v20m-10-10h20" stroke="#F7EB4F" stroke-width="5" stroke-linecap="round"/>
</g></svg>
</section>
<div id="page"></div>
</main>
@include('layouts.footer')
<dialog id="modal" class="gp-panel"></dialog>
<div id="notice" role="status" hidden></div>
<!--script-->
<script>const data={{Illuminate\Support\Js::from($data)}}, demo=false;</script>
<script src="/gp/admin.js?v=3"></script>
</body></html>

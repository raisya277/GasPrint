{{-- GasPrint | Bagian Naila - beranda dan animasi printer --}}
@push('head')
{{-- Batasi gambar di dalam hero selama stylesheet dimuat. --}}
<style>
.home .hero {overflow:hidden}
:where(.hero .stage) {position:absolute;inset:0 auto auto 0;width:100%;aspect-ratio:1700/918}
.hero .stage .word {height:auto;background:none}
:where(.hero .stage svg) {position:absolute;inset:0 auto auto 0;width:100%}
:where(.hero .stage svg.machine) {width:35%;left:32.5%;top:40%}
</style>
<link rel="stylesheet" href="/gp/beranda.css?v=4">
<script defer src="/gp/printer.js?v=4"></script>
@endpush
@extends('layouts.rekaman')
@section('title','Cetak tanpa antre')
@section('content')
<main>

<section class="hero" aria-label="GasPrint">
<div class="stage">
<svg class="curve" viewBox="0 0 1700 918" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="shine"><stop stop-color="#fff" stop-opacity=".35"/><stop offset="1" stop-color="#fff" stop-opacity=".96"/></linearGradient></defs><path fill="url(#shine)" d="M-1200 900 C-200 840 -160 735 705 614 Q1480 505 1830 65 L2900 -400 V-220L1830 194 Q1480 588 705 680 C-160 801 -200 906 -1200 966Z"/></svg>
<div class="brand word"><div>GasPrint</div></div>
<svg class="machine" viewBox="326 214 600 510" role="img" aria-label="Printer GasPrint mencetak tulisan Print, Jilid, ATK">
<defs>
<clipPath id="casing"><path d="M356 292Q356 271 374 269L801 240Q813 239 820 246L892 331Q905 353 890 359L883 458Q881 474 861 488L551 583 495 519 448 523Q436 523 429 512L361 428Q353 421 354 405L361 301Z"/></clipPath>
<linearGradient id="page" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#a0abc1"/><stop offset=".13" stop-color="#fff"/><stop offset=".48" stop-color="#e1e8f5"/><stop offset=".79" stop-color="white"/><stop offset="1" stop-color="#f0f4ff"/></linearGradient>
<linearGradient id="tray" x2="0" y2="1"><stop stop-color="#061535"/><stop offset=".66" stop-color="#113975"/><stop offset="1" stop-color="#0a2248"/></linearGradient>
<clipPath id="cut"><rect id="extent" x="0" y="0" width="440" height="178"/></clipPath>
</defs>
<image href="/gp/art.webp"  width="1270" height="768" clip-path="url(#casing)"/>
<path d="M486 506L488 472 840 448 838 482Z" fill="#03112b"/>
<path d="M490 505L839 481 869 530Q874 543 859 550L552 583Z" fill="url(#tray)"/>
<circle id="lamp" cx="790" cy="410" r="10" fill="#fff359"/>
<g transform="translate(510 487) skewY(-3.7)" clip-path="url(#cut)">
<path d="M0 0C81 24 38 139 88 178H400C345 145 388 26 307 0Z" fill="url(#page)"/>
<g id="ink" transform="translate(215 104) skewX(9)" fill="#101d49" text-anchor="middle" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="32" letter-spacing="-1.6">
<text>Print · Jilid · ATK</text>
</g></g>
</svg>
</div>
<div class="intro" id="tentang"><h1>Cetak tanpa antre.</h1><p>Print, jilid, dan ATK dalam satu pesanan.</p></div>
<a href="{{ route('pesanan.create', [], false) }}"  class="order"><i class="bi bi-cart-plus-fill"></i>Pesan<br>Sekarang</a>
</section>
@php
    $hargaAwal = fn($n) => $n === null ? 'Tutup' : 'Rp '.number_format($n,0,',','.');
@endphp
<div id="layanan">
<section class="price" id="harga"><div class="wrap split">
<div><h2>Harga jelas <span>dari awal.</span></h2><p>Pilih layanan dan jumlah cetakan. Total biaya langsung terlihat sebelum kamu memesan.</p><a href="/layanan" class="pill price-link">Daftar harga lengkap <i aria-hidden="true" class="bi bi-arrow-right"></i></a></div>
<div class="rates">
@foreach([['/layanan#print','Print mulai',$hargaAwal($mulaiPrint),'per halaman'],['/layanan#jilid','Jilid mulai',$hargaAwal($mulaiJilid),'per buku'],['/cara-pesan#dokumen','Ukuran file maksimal','20 MB','PDF, DOCX, JPG, PNG'],['/cara-pesan#pembayaran','Pembayaran','QRIS','atau tunai di tempat']] as [$href,$label,$value,$unit])
<a href="{{ $href }}" class="rate" data-tilt><img draggable="false" src="/gp/i{{ $loop->iteration }}.webp" alt=""><b>{{ $label }}</b><strong>{{ $value }}</strong>{{ $unit }}</a>
@endforeach
</div></div></section>
</div>
<section class="services"><div class="wrap">
<div class="more" style="margin-top:0"><h2>Lebih dari <span>sekadar cetak.</span></h2><a class="pill" href="/cara-pesan">Lihat cara pesan <i class="bi bi-arrow-right"></i></a></div>
<div class="cards">
@foreach([['geo-alt-fill','Lacak Pesanan','Lacak','/lacak'],['qr-code','Bayar QRIS atau di Tempat','Selengkapnya','/cara-pesan#pembayaran'],['list-check','Antrean yang Rapi','Lihat harga','#harga']] as [$icon,$title,$cta,$url])
<article>
@if($loop->first)
<i class="bi bi-geo-alt-fill"></i>
@elseif($loop->iteration===2)
<svg viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="11" stroke-linejoin="round" stroke-linecap="round"><rect x="7" y="7" width="24" height="24" rx="4"/><rect x="69" y="7" width="24" height="24" rx="4"/><rect x="7" y="69" width="24" height="24" rx="4"/><path d="M7 50h.1M26 50h19q5 0 5-5V26M50 7h.1M69 50h.1M93 50h.1M50 69h.1M50 93h.1M69 93V74q0-5 5-5h19M93 93h.1"/></svg>
@else
<svg viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="11" stroke-linejoin="round" stroke-linecap="round"><path d="M7 26l9 9 18-18m-27 57 9 9 18-18M52 22h41M52 50h41M52 78h41"/></svg>
@endif<h3>{{ $title }}</h3><a href="{{ $url }}" class="pill">{{ $cta }} <i class="bi bi-arrow-right"></i></a></article>
@endforeach
</div>
</div></section>
@php($place='Nanasan,+Malangjiwan,+Colomadu,+Karanganyar,+Jawa+Tengah+57177')
<section id="lokasi"><div class="wrap split">
<div><small><i class="bi bi-geo-alt"></i> LOKASI PENGAMBILAN</small><h2>Temukan<br><span>GasPrint.</span></h2><p>Nanasan, Malangjiwan, Kec. Colomadu,<br>Kab. Karanganyar, Jawa Tengah 57177</p>
<a href="https://www.google.com/maps/dir/?api=1&destination={{$place}}" target="_blank" rel="noopener" class="pill"><i class="bi bi-cursor"></i> Petunjuk arah</a> <a class="maps" href="https://www.google.com/maps/search/?api=1&query={{$place}}" target="_blank" rel="noopener">Google Maps &nbsp;↗</a></div>
<div class="map"><img src="/gp/map.webp" alt="Lokasi pengambilan di sekitar Jl. Adisucipto, Colomadu"><iframe loading="lazy" title="Peta lokasi pengambilan" data-src="https://maps.google.com/maps?q={{$place}}&z=16&output=embed"></iframe></div>
</div></section>
</main>
@endsection

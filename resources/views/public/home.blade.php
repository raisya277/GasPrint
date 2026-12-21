{{-- GasPrint | Bagian Naila --}}@extends('layouts.rekaman')
@section('title','Cetak tanpa antre')
@section('content')
<main>
<section class="hero">
<div class="art"><img src="/gp/art.webp" alt="GASPRINT"><img class="sheet" src="/gp/paper.webp" alt=""></div>
<svg class="ribbon" viewBox="0 0 1270 889" aria-hidden="true"><defs><linearGradient id="white" x1="0" x2="0" y1="0" y2="1"><stop stop-color="#e4effa"/><stop offset="1" stop-color="#cee2f6"/></linearGradient></defs><path fill="url(#white)" d="M0 695 Q116 654 352 612 L352 673 Q125 717 0 765Z"/></svg>
<div class="intro"><h1>Cetak tanpa antre.</h1><p>Print, jilid, dan ATK dalam satu pesanan.</p></div>
<a href="/pesan" class="order"><i class="bi bi-cart-plus-fill"></i>Pesan<br>Sekarang</a>
</section>
<section class="brand" id="tentang"><div>GasPrint</div>Print · Jilid · ATK</section>
<section class="services" id="layanan"><div class="wrap">
<div class="heading"><small>LAYANAN</small><h2>Bagaimana GasPrint <span>membantumu.</span></h2></div>
@php
    $hargaAwal = fn($n) => $n === null ? 'Tutup' : 'Rp '.number_format($n,0,',','.');
    $keterangan = fn($n,$unit) => $n === null ? 'Sedang tidak tersedia.' : 'Mulai '.$hargaAwal($n).' per '.$unit.'.';
@endphp
@foreach(['print'=>[$layanan['print']->nama,$layanan['print']->deskripsi.' '.$keterangan($mulaiPrint,'halaman')], 'jilid'=>[$layanan['jilid']->nama,$layanan['jilid']->deskripsi.' '.$keterangan($mulaiJilid,'buku')], 'atk'=>['ATK','Tambahkan pulpen ke pesanan cetak atau beli satuan. '.$keterangan($mulaiAtk,'buah')]] as $slug=>[$name,$copy])
<a class="service" href="{{ $slug==='atk'?'/atk':'/pesan?layanan='.$slug }}"><b>{{ $loop->iteration }}</b><p>{{ $copy }}</p><strong>{{ $name }}</strong><i class="bi bi-arrow-right"></i></a>
@endforeach
<div class="more"><h2>Lebih dari <span>sekadar cetak.</span></h2><a class="pill" href="/cara-pesan">Lihat cara pesan <i class="bi bi-arrow-right"></i></a></div>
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
<section class="price" id="harga"><div class="wrap split">
<div><h2>Harga jelas <span>dari awal.</span></h2><p>Pilih layanan dan jumlah cetakan. Total biaya langsung terlihat sebelum kamu memesan.</p><a href="/layanan" class="pill price-link">Daftar harga lengkap <i aria-hidden="true" class="bi bi-arrow-right"></i></a></div>
<div class="rates">
@foreach([['/layanan#print','Print mulai',$hargaAwal($mulaiPrint),'per halaman'],['/layanan#jilid','Jilid mulai',$hargaAwal($mulaiJilid),'per buku'],['/cara-pesan#dokumen','Ukuran file maksimal','20 MB','PDF, DOCX, JPG, PNG'],['/cara-pesan#pembayaran','Pembayaran','QRIS','atau tunai di tempat']] as [$href,$label,$value,$unit])
<a href="{{ $href }}" class="rate" data-tilt><img draggable="false" src="/gp/i{{ $loop->iteration }}.webp" alt=""><b>{{ $label }}</b><strong>{{ $value }}</strong>{{ $unit }}</a>
@endforeach
</div></div></section>
@php($place='Nanasan,+Malangjiwan,+Colomadu,+Karanganyar,+Jawa+Tengah+57177')
<section id="lokasi"><div class="wrap split">
<div><small><i class="bi bi-geo-alt"></i> LOKASI PENGAMBILAN</small><h2>Temukan<br><span>GasPrint.</span></h2><p>Nanasan, Malangjiwan, Kec. Colomadu,<br>Kab. Karanganyar, Jawa Tengah 57177</p>
<a href="https://www.google.com/maps/dir/?api=1&destination={{$place}}" target="_blank" rel="noopener" class="pill"><i class="bi bi-cursor"></i> Petunjuk arah</a> <a class="maps" href="https://www.google.com/maps/search/?api=1&query={{$place}}" target="_blank" rel="noopener">Google Maps &nbsp;↗</a></div>
<div class="map"><img src="/gp/map.webp" alt="Lokasi pengambilan di sekitar Jl. Adisucipto, Colomadu"><iframe loading="lazy" title="Peta lokasi pengambilan" data-src="https://maps.google.com/maps?q={{$place}}&z=16&output=embed"></iframe></div>
</div></section>
</main>
<footer><div class="wrap"><div class="columns">
<div><small>ANGGOTA</small>Adnan<br>Naila<br>Raisya</div><div><small>JAM BUKA</small>Senin–Sabtu<br>08.00–20.00 WIB</div>
<div><small>MENU</small><a href="#atas">Beranda</a><a href="#layanan">Layanan</a><a href="#harga">Daftar harga</a><button data-dialog="cara">Cara pesan</button></div>
<div><small>AKUN</small>@auth<a href="/dashboard">Dashboard</a><a href="/profil">Profil</a>@else<a href="/login">Masuk</a><a href="/register">Daftar</a>@endauth
@if(!auth()->check() || auth()->user()->isCustomer())<a href="/pesan">Buat pesanan</a>@endif</div>
<a class="up" href="#atas" aria-label="Kembali ke atas">↑</a>
</div><div class="credit">© 2026 GasPrint <span>Tugas PWBF</span></div></div><div class="flock" aria-hidden="true">@foreach([11,22,29,71,77,84,92] as $x)<svg style="left:{{$x}}%;top:{{($x*11)%49}}rem;width:{{12+$x%20}}rem" viewBox="0 0 30 12"><path fill="currentColor" d="M0 1Q10 1 15 7Q22 1 30 0Q20 4 15 11Q10 5 0 1"/></svg>@endforeach</div><div class="giant">GasPrint</div></footer>
@endsection

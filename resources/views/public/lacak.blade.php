{{-- GasPrint | Bagian Naila --}}@extends('layouts.rekaman')
@section('title','Lacak pesanan')
@section('content')
@php
[$title,$method,$step]=['','',-1];
if($order){
    $title=$order->items->first()?->deskripsi??'Pesanan';
    $method=strtoupper($order->metode_bayar ?? 'Belum dipilih');
    $step=match($order->status->value){
        'menunggu_pembayaran','menunggu_kedatangan'=>0,'menunggu_verifikasi','lunas'=>1,'diproses'=>2,'siap_diambil'=>3,'selesai'=>4,default=>-1
    };
}
$steps=['Pesanan diterima',$method==='QRIS'?'Verifikasi QRIS':($method==='TUNAI'?'Pembayaran tunai':'Pembayaran'),'Diproses','Siap diambil','Selesai'];
$notes=['Pesanan sudah diterima. Silakan lanjutkan pembayaran.','Periksa status pembayaran di halaman pesanan.','Pesananmu sedang dikerjakan. Tunggu hingga statusnya Siap diambil.','Tunjukkan kode pesanan saat mengambil pesananmu.','Pesanan sudah diambil. Terima kasih!'];
@endphp
<main class="track">
<div><h1>Lacak<br><span>pesanan.</span></h1>
<p>Masukkan kode pesanan untuk melihat progres dan cek apakah pesanan sudah siap diambil.</p>
<form action="/lacak"><i class="bi bi-search"></i><input name="kode" aria-label="Kode pesanan" required maxlength="30" placeholder="Kode pesanan" value="{{ $kode }}"><button class="pill">Lacak <i class="bi bi-arrow-right"></i></button></form>
<div class="demo">@if($recent->isNotEmpty())Pesanan kamu @foreach($recent as $key)<a href="?kode={{$key}}">{{$key}}</a>@endforeach @else <a href="/dashboard">Lihat dashboard</a> @endif</div>
</div>
<section class="ticket">
<div class="tickethead"><div><small>KODE PESANAN</small><h2>{{ $kode ?: "GP-…" }}</h2></div><div class="barcode"></div></div>
<div class="paper">
@if(!$kode)
@foreach($steps as $label)<div class="step"><i class="bi bi-circle"></i>{{$label}}</div>@endforeach
<aside>Masukkan kode pada struk atau halaman detail pesanan.</aside>
@elseif($step<0)
<strong>{{ $order?->status->label() ?? 'Pesanan tidak ditemukan.' }}</strong>
@else
<div class="line"><b>{{$title}}</b><span>{{$method}}</span></div>
@foreach($steps as $i=>$label)
<div class="step {{$step>$i?'done':($step===$i?'current':'')}}"><i class="bi bi-{{ $i<$step?'check2':['check2','credit-card','printer','box-seam','check2'][$i] }}"></i>{{$label}}</div>
@endforeach
<aside><i class="bi bi-info-circle"></i><div><b>{{ $order?->status->label() ?? $steps[$step] }}</b><br>{{$notes[$step]}}</div></aside>
@endif
</div></section>
</main>
@endsection

{{-- GasPrint | Bagian Adnan --}}@extends('layouts.percetakan')
@section('title','Antrean percetakan')
@php
    $tabs=['baru'=>['Pesanan baru','inbox'],'diproses'=>['Diproses','printer'],'siap'=>['Siap diambil','bag-check'],'riwayat'=>['Riwayat','clock-history']];
@endphp
@section('content')
<section class="cashhero">
<div><div class="gp-eyebrow">{{now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y')}}</div>
<h1 class="gp-h1">Antrean <span class="gp-fade">percetakan.</span></h1></div>
@include('layouts.printer')
</section>
<div id="metrics">
@foreach($tabs as $key=>[$label,$icon])
<a class="metric {{$tab===$key?'selected':''}}" href="/percetakan?tab={{$key}}" data-tab="{{$key}}">
<i class="bi bi-{{$icon}}"></i><strong>{{$hitung[$key]}}</strong><span>{{$label}}</span><i class="bi bi-arrow-up-right"></i></a>
@endforeach
</div>
<section class="gp-panel desk">
<form class="tools" id="printFilters">
<input type="hidden" name="tab" value="{{$tab}}">
<div class="searchbox"><i class="bi bi-search"></i><input type="search" name="q" value="{{$q}}" aria-label="Cari kode atau nama" placeholder="Cari kode atau nama" maxlength="100"><button class="btn-pill">Cari</button></div>
<div class="filters">
<select name="metode" class="form-select" aria-label="Metode bayar"><option value="">Semua metode</option>
<option value="tunai" @selected($metode==='tunai')>Tunai</option><option value="qris" @selected($metode==='qris')>QRIS</option></select>
<select name="layanan" class="form-select" aria-label="Layanan"><option value="">Semua layanan</option>
@foreach(['print'=>'Print','jilid'=>'Jilid','atk'=>'ATK'] as $value=>$name)
<option value="{{$value}}" @selected($layanan===$value)>{{$name}}</option>
@endforeach
</select>
<button type="button" class="refresh" aria-label="Perbarui antrean" title="Perbarui antrean"><i class="bi bi-arrow-clockwise"></i></button>
</div>
</form>
<div id="queue" aria-live="polite">
<div class="section-top"><h2>{{$tabs[$tab][0]}} <span>{{$orders->total()}}</span></h2>
@if($q!==''||$metode||$layanan)<a href="/percetakan?tab={{$tab}}">Hapus filter ×</a>
@else<small id="lastCheck">Diperbarui {{now('Asia/Jakarta')->format('H:i:s')}} WIB</small>@endif</div>
@forelse($orders as $o)
<div class="job">
<a class="job-data" href="{{route('percetakan.show',$o->kode)}}">
<div><b>{{$o->kode}}</b><small>{{$o->updated_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M · H:i')}} WIB</small></div>
<div><b>{{$o->user?->name}}</b><small>{{$o->items->pluck('tipe')->unique()->map(fn($t)=>$t==='atk'?'ATK':ucfirst($t))->join(' + ')}}</small></div>
<div><span class="state {{$o->metode_bayar==='tunai' && $tab==='baru'?'menunggu':''}}">{{ $o->metode_bayar==='tunai' ? ($tab==='baru'?'Tunai · Prioritas':'Tunai') : 'QRIS' }}</span>
@if($o->perlu_cek_harga)<small>Cek harga akhir</small>@endif</div>
</a>
@if($o->files->count() && $tab!=='riwayat')
<a class="get-file" download href="{{route('percetakan.unduh',$o->files->first())}}"><i class="bi bi-download"></i> Unduh file</a>
@else
<span class="source-label">{{$o->dokumen_fisik?'Dokumen fisik':($o->files->count()?'Dokumen digital':'Tanpa file')}}</span>
@endif
<a class="open-order" href="{{route('percetakan.show',$o->kode)}}">{{['baru'=>'Buka pesanan','diproses'=>'Lanjutkan','siap'=>'Lihat detail','riwayat'=>'Lihat detail'][$tab]}} <i class="bi bi-arrow-right"></i></a>
</div>
@empty
<div class="blank"><i class="bi bi-{{$tabs[$tab][1]}}"></i><b>{{ $q||$metode||$layanan?'Tidak ada pesanan yang cocok':'Belum ada pesanan di sini' }}</b>
<small>{{ $tab==='baru'?'Pesanan muncul setelah kasir menerima pembayaran.':'Antrean diperbarui otomatis setiap 15 detik.' }}</small></div>
@endforelse
@if($orders->hasPages())<div class="mt-3">{{$orders->links()}}</div>@endif
</div>
</section>
@endsection

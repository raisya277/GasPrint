{{-- GasPrint | Bagian Adnan --}}@extends('layouts.percetakan')
@use('App\Services\HargaService')
@section('title','Pesanan '.$order->kode)
@section('content')
@php
    $steps=['baru'=>'Pesanan baru','diproses'=>'Diproses','siap'=>'Siap diambil','riwayat'=>'Diserahkan'];
    $level=array_search($tab,array_keys($steps));
@endphp
<div class="row g-4">
<div class="col-lg-7">
<section class="gp-panel">
<div class="section-top"><h2>{{$order->user?->name}}</h2><span class="state diterima">{{strtoupper($order->metode_bayar)}} · Lunas</span></div>
<p class="gp-small text-gp-muted mt-3">{{$order->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y · H:i')}} WIB · {{$order->user?->phone ?: $order->user?->email}}</p>
@foreach($order->items as $item)
<div class="bill-line"><i class="bi {{$item->ikon()}}"></i><span>{{$item->deskripsi}}</span><b>{{HargaService::rupiah($item->subtotal)}}</b></div>
@endforeach
<div class="bill-line fw-bold fs-5">{{$order->perlu_cek_harga?'Estimasi':'Total'}}<b>{{HargaService::rupiah($order->totalBerlaku())}}</b></div>
@if($order->catatan)<div class="job-note">{{$order->catatan}}</div>@endif
</section>
<section class="gp-panel mt-4">
<h2 class="gp-h3 mb-3">Dokumen</h2>
@forelse($order->files as $file)
<div class="document"><i class="bi bi-file-earmark-text"></i><div>{{$file->nama_asli}}<small>{{$file->ukuranTerbaca()}}</small></div>
@if($tab!=='riwayat')<a class="btn-pill" download href="{{route('percetakan.unduh',$file)}}"><i class="bi bi-download"></i> Unduh</a>@endif</div>
@empty
<p class="gp-small mb-0">{{$order->dokumen_fisik?'Pelanggan membawa dokumen fisik. Periksa jumlah halaman sebelum mencetak.':'Pesanan ini hanya berisi ATK. Siapkan produk sesuai jumlah yang dipesan.'}}</p>
@endforelse
</section>
</div>
<div class="col-lg-5">
<section class="gp-panel progress-card">
<h2 class="gp-h3">Status pengerjaan</h2>
<ol class="stages">
@foreach($steps as $key=>$label)
<li class="{{$loop->index<=$level?'reached':''}}"><i class="bi {{$loop->index<$level?'bi-check-circle-fill':($key===$tab?'bi-record-circle':'bi-circle')}}"></i>{{$label}}</li>
@endforeach
</ol>
@if($level<2)
@if($level===1 && $order->perlu_cek_harga)
<a href="#price" class="btn-pill w-100">Periksa harga akhir <i class="bi bi-arrow-down"></i></a>
@else
<form method="post" action="{{route('percetakan.status',$order->kode)}}" id="work">@csrf
<input type="hidden" name="status" value="{{$level===0?'diproses':'siap_diambil'}}">
<button class="btn-pill w-100"><i class="bi {{$level===0?'bi-play-fill':'bi-check2-all'}}"></i>{{$level===0?'Mulai kerjakan':'Selesai, siap diambil'}}</button>
</form>
@endif
@elseif($level===2)
<p class="gp-small">Serahkan pesanan ke kasir. Pelanggan sudah mendapat notifikasi di akun GasPrint.</p>
<a class="btn-pill w-100" href="/percetakan?tab=baru">Lihat pesanan baru <i class="bi bi-arrow-right"></i></a>
@else
<p class="gp-small mb-0">Kasir sudah menyerahkan pesanan ke pelanggan.</p>
@endif
</section>
@if($level<2)
<section class="gp-panel mt-4" id="price">
<h2 class="gp-h3">Harga akhir</h2>
<p class="gp-small text-gp-muted">{{$order->perlu_cek_harga?'Wajib diperiksa untuk dokumen fisik.':'Ubah jika jumlah halaman atau biaya berbeda.'}} Selisih dibayarkan atau dikembalikan di kasir.</p>
<form method="post" action="{{route('percetakan.harga',$order->kode)}}" class="vstack gap-2">@csrf
<label for="finalPrice" class="form-label mb-0">Total akhir (Rp)</label>
<input id="finalPrice" type="number" min="0" max="100000000" class="form-control" required name="total_akhir" value="{{old('total_akhir',$order->totalBerlaku())}}" data-original="{{$order->total}}">
<small id="delta" aria-live="polite"></small>
<label for="note" class="form-label mb-0">Alasan perubahan (opsional)</label>
<input id="note" class="form-control" name="alasan" maxlength="200" value="{{old('alasan')}}" placeholder="Misalnya, ada tambahan 2 halaman">
<button class="btn-pill btn-pill-outline mt-2">Simpan harga akhir</button>
</form>
</section>
@endif
</div></div>
@endsection

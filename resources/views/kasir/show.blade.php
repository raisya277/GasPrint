{{-- GasPrint | Bagian Adnan --}}@extends('layouts.kasir')
@use('App\Enums\StatusPesanan')
@use('App\Services\HargaService')
@section('title','Pesanan '.$order->kode)
@section('actions')
@if(in_array($order->status,[StatusPesanan::Lunas,StatusPesanan::Diproses,StatusPesanan::SiapDiambil,StatusPesanan::Selesai]))
<a class="btn-pill" href="{{ route('kasir.struk',$order->kode) }}"><i class="bi bi-receipt"></i>Lihat struk</a>
@endif
@endsection
@section('content')
<div class="row g-4">
<div class="col-lg-7">
<section class="gp-panel">
<div class="section-top"><h2>{{ $order->user?->name }}</h2><span class="state {{ $order->status->value }}">{{ $order->status->label() }}</span></div>
<div class="gp-small text-gp-muted my-3">{{ $order->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y · H:i') }} WIB · {{ $order->user?->phone ?: $order->user?->email }}</div>
@foreach($order->items as $item)
<div class="bill-line"><i class="bi {{ $item->ikon() }}"></i><span>{{ $item->deskripsi }}</span><b>{{ HargaService::rupiah($item->subtotal) }}</b></div>
@endforeach
@if($order->total_akhir!==null)
<div class="bill-line">Total awal <b>{{ HargaService::rupiah($order->total) }}</b></div>
@endif
<div class="bill-line fs-5 fw-bold">{{ $order->perlu_cek_harga?'Estimasi':'Total' }}<b>{{ HargaService::rupiah($order->totalBerlaku()) }}</b></div>
@if($order->dokumen_fisik)<p class="gp-small mb-1">Dokumen fisik dibawa pelanggan.</p>@endif
@if($order->catatan)<p class="gp-small mb-0 text-gp-muted">{{ $order->catatan }}</p>@endif
</section>
@if($payments->isNotEmpty())
<section class="gp-panel mt-4">
<h2 class="gp-h3">Riwayat pembayaran</h2>
@foreach($payments as $p)
<div class="py-3 border-top">
<div class="d-flex flex-wrap justify-content-between gap-1"><b>{{ strtoupper($p->metode) }} · {{ HargaService::rupiah($p->jumlah) }}</b><span class="state {{$p->status}}">{{ ucfirst($p->status) }}</span></div>
<small>{{ ($p->diverifikasi_at ?? $p->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · {{ $p->verifikator?->name ?? 'Pelanggan' }}</small>
@if($p->catatan)<p class="mt-2 mb-0 gp-small">{{ $p->catatan }}</p>@endif
@if($p->bukti_path)<a href="{{route('kasir.bukti',$p)}}" target="_blank" rel="noopener" class="gp-small fw-bold">Buka bukti ↗</a>@endif
</div>
@endforeach
</section>
@endif
</div>
<div class="col-lg-5">
<section class="gp-panel cashier-total">
<div class="d-flex justify-content-between"><span>Sudah dibayar</span><b>{{ HargaService::rupiah($dibayar) }}</b></div>
@if($order->status!==StatusPesanan::Dibatalkan)
<div class="bill-line">{{ $selisih<0?'Kembalikan':'Sisa tagihan' }}<b>{{ HargaService::rupiah(abs($selisih)) }}</b></div>
@endif
</section>
<section class="gp-panel mt-4">
@if($order->status===StatusPesanan::MenungguVerifikasi && $pending)
<h2 class="gp-h3">Verifikasi QRIS</h2>
<p class="gp-small text-gp-muted">Cocokkan kode, nominal, dan waktu pada bukti dengan transaksi masuk di aplikasi merchant.</p>
<a href="{{route('kasir.bukti',$pending)}}" target="_blank" rel="noopener" class="proof"><img src="{{route('kasir.bukti',$pending)}}" alt="Bukti QRIS {{ $order->kode }}"><span>Perbesar bukti <i class="bi bi-arrows-angle-expand"></i></span></a>
<form method="post" action="{{route('kasir.verifikasi',$pending)}}" id="review">
@csrf
<label for="reason" class="form-label mt-3">Alasan jika ditolak</label>
<textarea name="catatan" id="reason" maxlength="255" rows="2" class="form-control" placeholder="Misalnya, nominal tidak sesuai">{{old('catatan')}}</textarea>
<div class="d-flex gap-2 mt-3"><button name="aksi" value="tolak" class="btn-pill btn-pill-outline">Tolak</button>
<button name="aksi" value="terima" class="btn-pill flex-grow-1">Terima QRIS</button></div>
</form>
@elseif($order->status===StatusPesanan::MenungguKedatangan)
<h2 class="gp-h3 mb-3">Pembayaran tunai</h2>
<form action="{{route('kasir.tunai',$order->kode)}}" method="post" id="cash">
@csrf
<label class="form-label" for="uang">Uang diterima (Rp)</label>
<input type="number" min="{{ $order->totalBerlaku() }}" max="9999999999" name="uang" id="uang" value="{{old('uang')}}" class="form-control" inputmode="numeric" placeholder="Masukkan nominal" required>
<div class="quick">
@foreach(collect([$order->totalBerlaku(),10000,20000,50000,100000])->unique()->filter(fn($n)=>$n>=$order->totalBerlaku()) as $n)
<button type="button" data-amount="{{$n}}">{{ $loop->first?'Uang pas':HargaService::rupiah($n) }}</button>
@endforeach
</div>
<div class="bill-line" aria-live="polite"><span id="changeLabel">Kembalian</span><b id="change">Rp 0</b></div>
<button class="btn-pill w-100">Terima tunai <i class="bi bi-check2-circle"></i></button>
</form>
@elseif($order->status===StatusPesanan::SiapDiambil)
<h2 class="gp-h3">Serahkan pesanan</h2>
<p>Cocokkan kode pesanan pelanggan. @if($selisih>0) Tagih {{HargaService::rupiah($selisih)}} secara tunai. @elseif($selisih<0) Kembalikan {{HargaService::rupiah(-$selisih)}} secara tunai. @endif</p>
<form method="post" action="{{route('kasir.serahkan',$order->kode)}}" id="handover">@csrf<button class="btn-pill w-100">Serahkan & buka struk</button></form>
@else
<h2 class="gp-h3">{{ $order->status->label() }}</h2>
<p class="gp-small">{{ match($order->status->value){
'menunggu_pembayaran'=>$order->metode_bayar==='qris'?'Menunggu pelanggan mengunggah bukti QRIS.':'Pelanggan belum memilih metode pembayaran.',
'ditolak'=>'Pelanggan perlu mengunggah ulang bukti QRIS.',
'lunas'=>'Pesanan sudah masuk antrean percetakan.',
'diproses'=>'Staf percetakan sedang mengerjakan pesanan.',
'selesai'=>'Pesanan sudah diserahkan ke pelanggan.',
'dibatalkan'=>'Pesanan ditutup. Pembayaran tidak dapat diproses.',
default=>'Bukti pembayaran belum tersedia.'} }}</p>
<a href="/kasir" class="btn-pill">Kembali ke dashboard</a>
@endif
</section>
</div>
</div>
@endsection

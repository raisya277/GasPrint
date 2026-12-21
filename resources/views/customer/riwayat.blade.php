{{-- GasPrint | Bagian Naila --}}@extends('layouts.customer')
@section('title', request('status')==='selesai'?'Pesanan selesai':'Riwayat pesanan')
@section('eyebrow', 'Pesanan saya')
@section('actions')
<a class="btn-pill" href="{{ request('status')==='selesai'?'/customer/riwayat':'/customer/riwayat?status=selesai' }}">{{ request('status')==='selesai'?'Semua pesanan':'Pesanan selesai' }}</a>
@endsection
@section('content')
<section class="gp-panel">
@forelse ($orders as $o)
    <a class="entry" href="{{ route('customer.pesanan.show',$o->kode) }}">
        <div><b>{{ $o->kode }}</b><small>{{ $o->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y') }} · {{ $o->items_count }} item</small></div>
        <div class="text-end"><b>{{ App\Services\HargaService::rupiah($o->totalBerlaku()) }}</b><small class="status">{{ $o->status->label() }}</small></div>
        <span class="history-action">Detail <i class="bi bi-arrow-right"></i></span>
    </a>
@empty
    <div class="blank"><i class="bi bi-inbox"></i><b>{{request('status')==='selesai'?'Belum ada pesanan selesai.':'Belum ada pesanan.'}}</b><a href="/pesan">Buat pesanan <i class="bi bi-arrow-right"></i></a></div>
@endforelse
@if($orders->hasPages())<div class="mt-3">{{ $orders->links() }}</div>@endif
</section>
@endsection

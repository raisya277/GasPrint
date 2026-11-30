@extends('layouts.publik')

@section('title', 'Lacak Pesanan')

@use('App\Enums\StatusPesanan')
@php
    $alurQris = [StatusPesanan::MenungguPembayaran, StatusPesanan::MenungguVerifikasi, StatusPesanan::Lunas, StatusPesanan::Diproses, StatusPesanan::SiapDiambil, StatusPesanan::Selesai];
    $alurTunai = [StatusPesanan::MenungguKedatangan, StatusPesanan::Lunas, StatusPesanan::Diproses, StatusPesanan::SiapDiambil, StatusPesanan::Selesai];
@endphp

@section('content')
<section class="container py-5" style="max-width: 900px;">
    <span class="gp-eyebrow">Lacak pesanan</span>
    <h1 class="gp-display mt-2 mb-4">Di mana <span class="gp-fade">pesananku?</span></h1>

    <form method="GET" action="{{ route('lacak') }}" class="d-flex gap-2 mb-5">
        <input name="kode" value="{{ $kode }}" class="form-control form-control-lg" placeholder="Contoh: GP-0012" required>
        <button class="btn-pill px-4">Lacak</button>
    </form>

    @if ($kode !== '' && ! $order)
        <div class="gp-panel text-center text-gp-muted">Pesanan dengan kode <strong>{{ $kode }}</strong> tidak ditemukan.</div>
    @elseif ($order)
        @php
            $alur = $order->metode_bayar === 'tunai' ? $alurTunai : $alurQris;
            $posisi = array_search($order->status, $alur, true);
        @endphp
        <div class="gp-panel">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <div class="gp-eyebrow">Kode</div>
                    <div class="gp-h2">{{ $order->kode }}</div>
                </div>
                <span class="gp-badge text-bg-{{ $order->status->warna() }} fs-6">{{ $order->status->label() }}</span>
            </div>

            @if (in_array($order->status, [StatusPesanan::Dibatalkan, StatusPesanan::Ditolak], true))
                <p class="text-gp-muted">
                    {{ $order->status === StatusPesanan::Dibatalkan ? 'Pesanan ini sudah dibatalkan.' : 'Bukti bayar ditolak. Pemilik pesanan perlu upload ulang bukti bayar.' }}
                </p>
            @else
                <ol class="list-unstyled vstack gap-3 mb-4">
                    @foreach ($alur as $i => $tahap)
                        @php $lewat = $posisi !== false && $i <= $posisi; @endphp
                        <li class="d-flex align-items-center gap-3 {{ $lewat ? '' : 'text-gp-muted' }}">
                            <i class="bi {{ $lewat ? 'bi-check-circle-fill' : 'bi-circle' }} fs-5"></i>
                            <span class="{{ $posisi === $i ? 'fw-semibold' : '' }}">{{ $tahap->label() }}</span>
                        </li>
                    @endforeach
                </ol>
            @endif

            <div class="gp-eyebrow mb-2">Isi pesanan</div>
            <ul class="gp-small mb-2">
                @foreach ($order->items as $item)
                    <li>{{ $item->deskripsi }}</li>
                @endforeach
            </ul>
            <div class="gp-small text-gp-muted">Dibuat {{ $order->created_at->translatedFormat('d M Y, H:i') }} · Diperbarui {{ $order->updated_at->diffForHumans() }}</div>
        </div>
    @endif
</section>
@endsection

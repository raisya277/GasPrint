{{-- GasPrint | Bagian Naila --}}@extends('layouts.customer')

@use('App\Enums\StatusPesanan')

@section('title', 'Pesanan '.$order->kode)
@section('eyebrow', 'Detail pesanan')

@section('actions')
    <div class="d-flex gap-2">
        @if (Route::has('pembayaran.show') && in_array($order->status, [StatusPesanan::MenungguPembayaran, StatusPesanan::Ditolak, StatusPesanan::MenungguKedatangan], true))
            <a href="{{ route('pembayaran.show', $order->kode) }}" class="btn-pill"><i class="bi bi-wallet2"></i>Pembayaran</a>
        @endif
        @if ($order->bisaDibatalkan())
            <form method="POST" action="{{ route('customer.pesanan.batal', $order->kode) }}" onsubmit="return confirm('Batalkan pesanan {{ $order->kode }}?')">
                @csrf
                <button class="btn-pill btn-pill-outline">Batalkan</button>
            </form>
        @endif
    </div>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="gp-panel mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="gp-h3 mb-0">Rincian</h2>
                <span class="gp-badge text-bg-{{ $order->status->warna() }}">{{ $order->status->label() }}</span>
            </div>
            <table class="gp-table">
                <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td style="width:36px"><i class="bi {{ $item->ikon() }} fs-5"></i></td>
                        <td>{{ $item->deskripsi }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td></td>
                    <td class="fw-semibold">{{ $order->dokumen_fisik ? 'Total estimasi' : 'Total' }}</td>
                    <td class="text-end fw-bold fs-5">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
                @if ($order->total_akhir !== null)
                    <tr>
                        <td></td>
                        <td class="fw-semibold">Total akhir dari staf</td>
                        <td class="text-end fw-bold fs-5">Rp {{ number_format($order->total_akhir, 0, ',', '.') }}</td>
                    </tr>
                @endif
                </tbody>
            </table>
            @if ($order->dokumen_fisik)
                <p class="gp-small text-gp-muted mt-3 mb-0">Kamu memilih membawa dokumen fisik. Harga akhir ditentukan staf setelah dokumen diterima. Selisihnya diselesaikan di kasir.</p>
            @endif
        </div>

        @if ($order->catatan)
            <div class="gp-panel mb-4">
                <h2 class="gp-h3">Catatan</h2>
                <p class="mb-0">{{ $order->catatan }}</p>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="gp-panel mb-4">
            <h2 class="gp-h3">Dokumen</h2>
            @forelse ($order->files as $f)
                <a class="d-flex align-items-center gap-2 gp-small download" href="{{ route('customer.pesanan.download', [$order->kode, $f->id]) }}" download><i class="bi bi-file-earmark-text fs-4"></i>
                    <div><div class="fw-semibold text-break">{{ $f->nama_asli }}</div><div class="text-gp-muted">{{ $f->ukuranTerbaca() }}</div></div>
                    <i class="bi bi-download ms-auto" aria-label="Unduh"></i>
                </a>
            @empty
                <p class="gp-small text-gp-muted mb-0">{{ $order->dokumen_fisik ? 'Dokumen fisik dibawa ke toko.' : 'Tidak ada dokumen (hanya ATK).' }}</p>
            @endforelse
        </div>
        <div class="gp-panel" style="background:var(--gp-ink);color:#fff;border-color:var(--gp-ink)">
            <div class="gp-eyebrow" style="color:rgba(255,255,255,.5)">Tunjukkan ke kasir</div>
            <div class="gp-display" style="font-size:2.6rem">{{ $order->kode }}</div>
            <div class="gp-small" style="color:rgba(255,255,255,.6)">Metode: {{ $order->metode_bayar ? strtoupper($order->metode_bayar) : 'belum dipilih' }}</div>
        </div>
    </div>
</div>
@endsection

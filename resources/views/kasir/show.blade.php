@extends('layouts.staf')

@use('App\Enums\StatusPesanan')

@section('title', 'Pesanan '.$order->kode)
@section('eyebrow', 'Kasir')

@section('actions')
    @if (in_array($order->status, [StatusPesanan::Lunas, StatusPesanan::Diproses, StatusPesanan::SiapDiambil, StatusPesanan::Selesai], true))
        <a href="{{ route('kasir.struk', $order->kode) }}" class="btn-pill btn-pill-outline" target="_blank"><i class="bi bi-receipt"></i>Struk</a>
    @endif
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="gp-panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div class="fw-semibold">{{ $order->user?->name }}</div>
                    <div class="gp-small text-gp-muted">{{ $order->user?->phone ?? $order->user?->email }}</div>
                </div>
                <span class="gp-badge text-bg-{{ $order->status->warna() }}">{{ $order->status->label() }}</span>
            </div>
            <table class="gp-table">
                <tbody>
                @foreach ($order->items as $item)
                    <tr><td>{{ $item->deskripsi }}</td><td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td></tr>
                @endforeach
                <tr><td class="fw-semibold">Total awal</td><td class="text-end fw-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td></tr>
                @if ($order->total_akhir !== null)
                    <tr><td class="fw-semibold">Total akhir (staf)</td><td class="text-end fw-semibold">Rp {{ number_format($order->total_akhir, 0, ',', '.') }}</td></tr>
                @endif
                </tbody>
            </table>
            @if ($order->catatan)
                <div class="gp-small text-gp-muted mt-3" style="white-space:pre-line">{{ $order->catatan }}</div>
            @endif
        </div>
    </div>

    <div class="col-lg-5 vstack gap-4">
        <div class="gp-panel" style="background:var(--gp-ink);color:#fff;border-color:var(--gp-ink)">
            <div class="d-flex justify-content-between"><span>Sudah dibayar</span><span class="fw-semibold">Rp {{ number_format($dibayar, 0, ',', '.') }}</span></div>
            <div class="d-flex justify-content-between mt-2">
                <span>{{ $selisih >= 0 ? 'Kurang bayar' : 'Kelebihan (kembalikan)' }}</span>
                <span class="gp-h2 mb-0">Rp {{ number_format(abs($selisih), 0, ',', '.') }}</span>
            </div>
        </div>

        @if ($order->status === StatusPesanan::MenungguKedatangan)
            <form method="POST" action="{{ route('kasir.tunai', $order->kode) }}" class="gp-panel" onsubmit="return confirm('Terima tunai Rp {{ number_format($order->total, 0, ',', '.') }}?')">
                @csrf
                <h2 class="gp-h3">Pelanggan datang</h2>
                <p class="gp-small text-gp-muted">Terima pembayaran tunai sebesar total. Pesanan langsung masuk antrean percetakan sebagai prioritas.</p>
                <button class="btn-pill w-100 justify-content-center"><i class="bi bi-cash"></i>Terima tunai Rp {{ number_format($order->total, 0, ',', '.') }}</button>
            </form>
        @elseif ($order->status === StatusPesanan::SiapDiambil)
            <form method="POST" action="{{ route('kasir.serahkan', $order->kode) }}" class="gp-panel" onsubmit="return confirm('Serahkan pesanan {{ $order->kode }}?')">
                @csrf
                <h2 class="gp-h3">Serahkan pesanan</h2>
                <p class="gp-small text-gp-muted">
                    @if ($selisih > 0) Tagih kekurangan Rp {{ number_format($selisih, 0, ',', '.') }} secara tunai sebelum menyerahkan.
                    @elseif ($selisih < 0) Kembalikan kelebihan Rp {{ number_format(abs($selisih), 0, ',', '.') }} ke pelanggan.
                    @else Pembayaran sudah pas. @endif
                </p>
                <button class="btn-pill w-100 justify-content-center"><i class="bi bi-bag-check"></i>Serahkan & cetak struk</button>
            </form>
        @endif

        <div class="gp-panel">
            <h2 class="gp-h3">Pembayaran</h2>
            @forelse ($payments as $p)
                <div class="d-flex justify-content-between align-items-center gp-small py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                    <span>{{ strtoupper($p->metode) }} · Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                        @if ($p->bukti_path) · <a href="{{ route('kasir.bukti', $p) }}" target="_blank">bukti</a> @endif
                    </span>
                    <span class="gp-badge text-bg-{{ $p->warnaStatus() }}">{{ ucfirst($p->status) }}</span>
                </div>
            @empty
                <p class="gp-small text-gp-muted mb-0">Belum ada pembayaran.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

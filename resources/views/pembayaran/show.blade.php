{{-- GasPrint | Bagian Adnan --}}@extends('layouts.customer')

@use('App\Enums\StatusPesanan')

@section('title')
    Pembayaran <span class="gp-fade">{{ $order->kode }}</span>
@endsection
@section('eyebrow', 'Langkah terakhir')

@section('actions')
    @if (Route::has('customer.pesanan.show'))
        <a href="{{ route('customer.pesanan.show', $order->kode) }}" class="btn-pill btn-pill-outline">Detail pesanan</a>
    @endif
@endsection

@section('content')
@php
    $demoQr = config('preview.enabled') && app()->environment('local');
@endphp
<div class="row g-4">
    <div class="col-lg-7 vstack gap-4">

        @if ($order->status === StatusPesanan::Dibatalkan)
            <div class="gp-panel text-center py-5">
                <p class="gp-h3">Pesanan ini sudah dibatalkan.</p>
                <p class="text-gp-muted mb-0">{{ $order->catatan }}</p>
            </div>
        @elseif (in_array($order->status, [StatusPesanan::MenungguPembayaran, StatusPesanan::MenungguKedatangan], true))
            {{-- PILIH METODE --}}
            <div class="gp-panel">
                <h2 class="gp-h3 mb-3">Pilih metode bayar</h2>
                <form method="POST" action="{{ route('pembayaran.metode', $order->kode) }}" class="vstack gap-2">
                    @csrf
                    <label class="gp-option">
                        <input class="form-check-input me-2" type="radio" name="metode" value="qris" @checked($order->metode_bayar === 'qris') onchange="this.form.submit()">
                        <strong>QRIS</strong>
                        <div class="gp-small text-gp-muted">{{ $demoQr ? "Simulasikan pembayaran dan kirim bukti," : "Scan QRIS toko, upload bukti," }} pesanan dikerjakan setelah dicek kasir. Batas upload {{ $batasJam }} jam.</div>
                    </label>
                    <label class="gp-option {{ $wajibQris ? 'opacity-50' : '' }}">
                        <input class="form-check-input me-2" type="radio" name="metode" value="tunai" @checked($order->metode_bayar === 'tunai') @disabled($wajibQris) onchange="this.form.submit()">
                        <strong>Bayar di tempat</strong>
                        <div class="gp-small text-gp-muted">
                            @if ($wajibQris)
                                Tidak tersedia: pesanan berisi jilid hardcover wajib QRIS.
                            @else
                                Pesanan dikerjakan saat kamu datang dan membayar di kasir. Otomatis batal bila tidak datang dalam {{ $batasHari }} hari.
                            @endif
                        </div>
                    </label>
                    <noscript><button class="btn-pill mt-2">Simpan metode</button></noscript>
                </form>
            </div>
        @endif

        @if ($order->metode_bayar === 'qris' && in_array($order->status, [StatusPesanan::MenungguPembayaran, StatusPesanan::Ditolak], true))
            {{-- QRIS + UPLOAD BUKTI --}}
            <div class="gp-panel">
                @if ($order->status === StatusPesanan::Ditolak)
                    <div class="alert alert-danger rounded-4 border-0">Bukti sebelumnya ditolak: {{ $payments->firstWhere('status', 'ditolak')?->catatan ?? 'tidak valid' }}. Silakan upload ulang.</div>
                @endif
                <div class="row g-4 align-items-center">
                    <div class="col-md-5 text-center">
                        @if ($demoQr)
                            @include('pembayaran.qr')
                        @elseif ($adaQris)
                            <img src="{{ asset('images/qris.png') }}" alt="QRIS GasPrint" class="img-fluid rounded-4 border">
                        @else
                            {{-- Taruh gambar QRIS toko di public/images/qris.png --}}
                            <div class="rounded-4 border d-flex align-items-center justify-content-center p-4 text-gp-muted" style="aspect-ratio:1">
                                <div><i class="bi bi-qr-code display-3"></i><div class="gp-small mt-2">QRIS belum tersedia.<br>Jangan transfer uang.</div></div>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-7">
                        <div class="gp-eyebrow">Bayar tepat</div>
                        <div class="gp-display" style="font-size:2.6rem">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                        <p class="gp-small text-gp-muted">{{ $demoQr ? 'Tanpa transfer uang. Konfirmasi simulasi, lalu kirim bukti ke kasir.' : ($adaQris ? 'Unggah tangkapan layar bukti pembayaran.' : 'Simulasi QRIS. Unggah gambar contoh untuk mencoba verifikasi kasir.') }} Maksimal 5 MB.</p>
                        <form method="POST" action="{{ route('pembayaran.bukti', $order->kode) }}" enctype="multipart/form-data" class="vstack gap-2">
                            @csrf
                            <input type="file" name="bukti" accept="image/*" class="form-control" required>
                            <button class="btn-pill justify-content-center">Kirim bukti bayar <i class="bi bi-arrow-right"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        @elseif ($order->status === StatusPesanan::MenungguVerifikasi)
            <div class="gp-panel text-center py-5">
                <i class="bi bi-hourglass-split display-5"></i>
                <p class="gp-h3 mt-3">Bukti bayar sedang dicek kasir.</p>
                <p class="text-gp-muted mb-0">Kamu akan mendapat notifikasi setelah pembayaran diterima.</p>
            </div>
        @elseif ($order->status === StatusPesanan::MenungguKedatangan)
            <div class="gp-panel" style="background:#fff4e5;border-color:#ffe2bd">
                <p class="mb-0"><i class="bi bi-shop me-2"></i>Datang ke toko, tunjukkan kode <strong>{{ $order->kode }}</strong>, lalu bayar di kasir. Pesanan dikerjakan setelah itu.</p>
            </div>
        @elseif (! in_array($order->status, [StatusPesanan::Dibatalkan, StatusPesanan::MenungguPembayaran], true))
            <div class="gp-panel text-center py-5">
                <i class="bi bi-check2-circle display-5"></i>
                <p class="gp-h3 mt-3">Pembayaran sudah diterima.</p>
                <p class="text-gp-muted mb-0">Status sekarang: {{ $order->status->label() }}.</p>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="gp-panel" style="background:var(--gp-ink);color:#fff;border-color:var(--gp-ink)">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="gp-eyebrow" style="color:rgba(255,255,255,.5)">Ringkasan</div>
                <span class="gp-badge text-bg-{{ $order->status->warna() }}">{{ $order->status->label() }}</span>
            </div>
            <div class="vstack gap-2 gp-small mb-3">
                @foreach ($order->items as $item)
                    <div class="d-flex justify-content-between gap-3"><span>{{ $item->deskripsi }}</span><span class="text-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span></div>
                @endforeach
            </div>
            <div class="d-flex justify-content-between align-items-end border-top pt-3" style="border-color:rgba(255,255,255,.2)!important">
                <span>{{ $order->dokumen_fisik ? 'Total estimasi' : 'Total' }}</span>
                <span class="gp-h2 mb-0">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        @if ($payments->isNotEmpty())
            <div class="gp-panel mt-4">
                <h2 class="gp-h3">Riwayat pembayaran</h2>
                @foreach ($payments as $p)
                    <div class="d-flex justify-content-between gp-small py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                        <span>{{ strtoupper($p->metode) }} · {{ $p->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M H:i').' WIB' }}</span>
                        <span class="gp-badge text-bg-{{ $p->warnaStatus() }}">{{ ucfirst($p->status) }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

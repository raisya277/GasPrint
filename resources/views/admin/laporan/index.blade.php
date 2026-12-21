{{-- GasPrint | Bagian Raisya --}}@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('eyebrow', $dari->translatedFormat('d M Y').' – '.$sampai->translatedFormat('d M Y'))

@section('actions')
    <button onclick="window.print()" class="btn-pill btn-pill-outline"><i class="bi bi-printer"></i>Cetak</button>
@endsection

@section('content')
<form class="gp-panel row g-2 align-items-end mb-4 gp-no-print" method="GET">
    <div class="col-md-4">
        <label class="form-label" for="dari">Dari</label>
        <input id="dari" type="date" name="dari" value="{{ $dari->toDateString() }}" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="sampai">Sampai</label>
        <input id="sampai" type="date" name="sampai" value="{{ $sampai->toDateString() }}" class="form-control">
    </div>
    <div class="col-md-4"><button class="btn-pill w-100 justify-content-center">Tampilkan</button></div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="gp-stat"><div class="label">Total penjualan</div><div class="angka">Rp {{ number_format($total, 0, ',', '.') }}</div></div></div>
    <div class="col-md-4"><div class="gp-stat"><div class="label">Lewat QRIS</div><div class="angka">Rp {{ number_format($totalQris, 0, ',', '.') }}</div></div></div>
    <div class="col-md-4"><div class="gp-stat"><div class="label">Tunai di tempat</div><div class="angka">Rp {{ number_format($totalTunai, 0, ',', '.') }}</div></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="gp-panel">
            <h2 class="gp-h3 mb-3">Per hari</h2>
            <table class="gp-table">
                <tbody>
                @forelse ($perHari as $tanggal => $jumlah)
                    <tr><td>{{ \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('d M Y') }}</td><td class="text-end fw-semibold">Rp {{ number_format($jumlah, 0, ',', '.') }}</td></tr>
                @empty
                    <tr><td class="text-gp-muted">Tidak ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="gp-panel">
            <h2 class="gp-h3 mb-3">Rincian pembayaran</h2>
            <div class="table-responsive">
                <table class="gp-table">
                    <thead><tr><th>Waktu</th><th>Kode</th><th>Pelanggan</th><th>Metode</th><th class="text-end">Jumlah</th></tr></thead>
                    <tbody>
                    @forelse ($baris as $b)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($b->diverifikasi_at)->format('d/m/Y H:i') }}</td>
                            <td class="fw-semibold">{{ $b->kode }}</td>
                            <td>{{ $b->pelanggan ?? '-' }}</td>
                            <td>{{ strtoupper($b->metode) }}</td>
                            <td class="text-end">Rp {{ number_format($b->jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-gp-muted py-4">Belum ada pembayaran pada periode ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

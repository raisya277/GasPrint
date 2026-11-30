@extends('layouts.admin')

@section('title', 'Dashboard')
@section('eyebrow', 'Ringkasan hari ini · '.now()->translatedFormat('d F Y'))

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="gp-stat">
            <div class="label">Omzet hari ini</div>
            <div class="angka">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="gp-stat">
            <div class="label">Omzet bulan ini</div>
            <div class="angka">Rp {{ number_format($omzetBulanIni, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="gp-stat">
            <div class="label">Pesanan masuk hari ini</div>
            <div class="angka">{{ $pesananHariIni }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="gp-stat" style="background: var(--gp-ink); color:#fff; border-color: var(--gp-ink);">
            <div class="label" style="color:rgba(255,255,255,.6)">Bukti bayar menunggu dicek</div>
            <div class="angka">{{ $menungguVerifikasi }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="gp-panel h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="gp-h3 mb-0">Pesanan terbaru</h2>
                <span class="gp-small text-gp-muted">{{ $jumlahCustomer }} customer terdaftar</span>
            </div>
            <div class="table-responsive">
                <table class="gp-table">
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Metode</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($terbaru as $o)
                        @php $st = \App\Enums\StatusPesanan::tryFrom($o->status); @endphp
                        <tr>
                            <td class="fw-semibold">{{ $o->kode }}</td>
                            <td>{{ $o->pelanggan ?? '-' }}</td>
                            <td>{{ $o->metode_bayar ? strtoupper($o->metode_bayar) : '-' }}</td>
                            <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                            <td><span class="gp-badge text-bg-{{ $st?->warna() ?? 'secondary' }}">{{ $st?->label() ?? $o->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-gp-muted text-center py-4">Belum ada pesanan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="gp-panel h-100">
            <h2 class="gp-h3 mb-3">Pesanan per status</h2>
            <ul class="list-unstyled vstack gap-2 mb-0">
                @foreach ($statusList as $s)
                    <li class="d-flex justify-content-between align-items-center">
                        <span class="gp-badge text-bg-{{ $s->warna() }}">{{ $s->label() }}</span>
                        <span class="fw-semibold">{{ $perStatus[$s->value] ?? 0 }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection

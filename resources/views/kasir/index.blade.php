@extends('layouts.staf')

@section('title', 'Kasir')
@section('eyebrow', now()->translatedFormat('l, d F Y'))

@section('actions')
    <form action="{{ route('kasir.cari') }}" method="GET" class="d-flex gap-2">
        <input name="kode" class="form-control" placeholder="Kode pesanan" required>
        <button class="btn-pill">Cari</button>
    </form>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="gp-stat" style="background:var(--gp-ink);color:#fff;border-color:var(--gp-ink)"><div class="label" style="color:rgba(255,255,255,.6)">Bukti QRIS menunggu dicek</div><div class="angka">{{ $menungguVerifikasi->count() }}</div></div></div>
    <div class="col-md-4"><div class="gp-stat"><div class="label">Bayar di tempat (belum datang)</div><div class="angka">{{ $menungguKedatangan->count() }}</div></div></div>
    <div class="col-md-4"><div class="gp-stat"><div class="label">Siap diambil</div><div class="angka">{{ $siapDiambil->count() }}</div></div></div>
</div>

{{-- VERIFIKASI QRIS --}}
<div class="gp-panel mb-4">
    <h2 class="gp-h3 mb-3">Verifikasi bukti QRIS</h2>
    @forelse ($menungguVerifikasi as $p)
        <div class="row g-3 align-items-center py-3 {{ ! $loop->last ? 'border-bottom' : '' }}">
            <div class="col-md-2">
                <a href="{{ route('kasir.bukti', $p) }}" target="_blank" title="Buka bukti ukuran penuh">
                    <img src="{{ route('kasir.bukti', $p) }}" alt="Bukti {{ $p->order?->kode }}" class="img-fluid rounded-3 border" style="max-height:110px;object-fit:cover">
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('kasir.show', $p->order->kode) }}" class="fw-semibold fs-5 text-decoration-none">{{ $p->order->kode }}</a>
                <div class="gp-small text-gp-muted">{{ $p->order->user?->name }} · diupload {{ $p->created_at->diffForHumans() }}</div>
                <div class="fw-semibold mt-1">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</div>
            </div>
            <div class="col-md-6">
                <form method="POST" action="{{ route('kasir.verifikasi', $p) }}" class="d-flex flex-wrap gap-2">
                    @csrf
                    <input name="catatan" class="form-control form-control-sm flex-grow-1" style="min-width:160px" placeholder="Alasan bila ditolak">
                    <button name="aksi" value="terima" class="btn-pill btn-pill-sm"><i class="bi bi-check2"></i>Terima</button>
                    <button name="aksi" value="tolak" class="btn-pill btn-pill-sm btn-pill-danger"><i class="bi bi-x"></i>Tolak</button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-gp-muted mb-0">Tidak ada bukti yang perlu dicek.</p>
    @endforelse
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="gp-panel h-100">
            <h2 class="gp-h3 mb-3">Siap diambil</h2>
            <table class="gp-table">
                <tbody>
                @forelse ($siapDiambil as $o)
                    <tr>
                        <td class="fw-semibold">{{ $o->kode }}</td>
                        <td>{{ $o->user?->name }}</td>
                        <td class="text-end"><a href="{{ route('kasir.show', $o->kode) }}" class="btn-pill btn-pill-sm">Serahkan</a></td>
                    </tr>
                @empty
                    <tr><td class="text-gp-muted">Belum ada.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="gp-panel h-100">
            <h2 class="gp-h3 mb-3">Bayar di tempat</h2>
            <table class="gp-table">
                <tbody>
                @forelse ($menungguKedatangan as $o)
                    <tr>
                        <td class="fw-semibold">{{ $o->kode }}</td>
                        <td>{{ $o->user?->name }}</td>
                        <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                        <td class="text-end"><a href="{{ route('kasir.show', $o->kode) }}" class="btn-pill btn-pill-sm btn-pill-outline">Terima tunai</a></td>
                    </tr>
                @empty
                    <tr><td class="text-gp-muted">Belum ada.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@extends('layouts.customer')

@section('title')
    Halo, {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }}. <span class="gp-fade">Mau cetak apa hari ini?</span>
@endsection
@section('eyebrow', 'Dashboard')

@section('actions')
    <a href="{{ route('pesanan.create') }}" class="btn-pill {{ $aktif->count() >= $maksAktif ? 'disabled' : '' }}"><i class="bi bi-plus-lg"></i>Buat pesanan</a>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="gp-stat"><div class="label">Pesanan aktif</div><div class="angka">{{ $aktif->count() }}<span class="fs-6 text-gp-muted">/{{ $maksAktif }}</span></div></div></div>
    <div class="col-6 col-lg-3"><div class="gp-stat"><div class="label">Pesanan selesai</div><div class="angka">{{ $jumlahSelesai }}</div></div></div>
</div>

@if ($aktif->count() >= $maksAktif)
    <div class="alert rounded-4 border-0" style="background:#fff4e5">Kamu sudah punya {{ $maksAktif }} pesanan aktif. Selesaikan atau batalkan salah satunya untuk memesan lagi.</div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <h2 class="gp-h3 mb-3">Pesanan aktif</h2>
        @forelse ($aktif as $o)
            <a href="{{ route('customer.pesanan.show', $o->kode) }}" class="gp-panel d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3 text-decoration-none">
                <div>
                    <div class="fw-semibold fs-5">{{ $o->kode }}</div>
                    <div class="gp-small text-gp-muted">{{ $o->items_count }} item · {{ $o->created_at->translatedFormat('d M, H:i') }}</div>
                </div>
                <div class="text-end">
                    <div class="fw-semibold">Rp {{ number_format($o->totalBerlaku(), 0, ',', '.') }}</div>
                    <span class="gp-badge text-bg-{{ $o->status->warna() }}">{{ $o->status->label() }}</span>
                </div>
            </a>
        @empty
            <div class="gp-panel text-center py-5">
                <p class="gp-h3 mb-2">Belum ada pesanan aktif.</p>
                <p class="text-gp-muted mb-3">Upload dokumenmu dan lihat totalnya langsung.</p>
                <a href="{{ route('pesanan.create') }}" class="btn-pill">Buat pesanan pertama <i class="bi bi-arrow-right"></i></a>
            </div>
        @endforelse
    </div>

    <div class="col-lg-4" id="notifikasi">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="gp-h3 mb-0">Notifikasi</h2>
            @if ($notifikasi->isNotEmpty())
                <form method="POST" action="{{ route('customer.notifikasi.baca') }}">@csrf
                    <button class="btn btn-link btn-sm text-decoration-none p-0">Tandai dibaca</button>
                </form>
            @endif
        </div>
        <div class="gp-panel">
            @forelse ($notifikasi as $n)
                <div class="py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                    <div class="gp-small">{{ $n->data['pesan'] ?? '' }}</div>
                    <div class="gp-small text-gp-muted">{{ $n->created_at->diffForHumans() }}</div>
                </div>
            @empty
                <p class="text-gp-muted gp-small mb-0">Tidak ada notifikasi baru.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

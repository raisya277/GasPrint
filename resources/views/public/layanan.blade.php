@extends('layouts.publik')

@section('title', 'Layanan & Harga')

@php $rp = fn ($n) => 'Rp '.number_format((int) $n, 0, ',', '.'); @endphp

@section('content')
<section class="container py-5">
    <span class="gp-eyebrow">Layanan & harga</span>
    <h1 class="gp-display mt-2 mb-5">Harga jelas. <span class="gp-fade">Tanpa tanya-tanya.</span></h1>

    <div class="row g-5">
        <div class="col-lg-6 gp-fadein">
            <div class="d-flex align-items-baseline justify-content-between">
                <h2 class="gp-h1 mb-3">Print</h2><span class="text-gp-muted gp-small">per halaman</span>
            </div>
            @forelse ($hargaPrint as $h)
                <div class="gp-price-card">
                    <span>{{ $h->label() }}</span>
                    <span class="fw-semibold">{{ $rp($h->harga) }}</span>
                </div>
            @empty
                <p class="text-gp-muted">Harga print belum diatur.</p>
            @endforelse
            <p class="gp-small text-gp-muted mt-3">Cetak bolak-balik dihitung per halaman yang dicetak.</p>
        </div>
        <div class="col-lg-6 gp-fadein">
            <div class="d-flex align-items-baseline justify-content-between">
                <h2 class="gp-h1 mb-3">Jilid</h2><span class="text-gp-muted gp-small">per buku</span>
            </div>
            @forelse ($hargaJilid as $h)
                <div class="gp-price-card">
                    <span>{{ $h->label() }} @if ($h->isHardcover()) <span class="gp-badge bg-light border ms-1">wajib QRIS</span> @endif</span>
                    <span class="fw-semibold">{{ $rp($h->harga) }}</span>
                </div>
            @empty
                <p class="text-gp-muted">Harga jilid belum diatur.</p>
            @endforelse
            <p class="gp-small text-gp-muted mt-3">Hardcover butuh waktu pengerjaan lebih lama, jadi pembayarannya wajib QRIS.</p>
        </div>
    </div>

    <div class="gp-panel mt-5 d-flex flex-wrap justify-content-between align-items-center gap-3" style="background:var(--gp-ink);color:#fff;border-color:var(--gp-ink)">
        <div>
            <h2 class="gp-h2 mb-1">Butuh ATK juga?</h2>
            <p class="mb-0" style="color:rgba(255,255,255,.7)">Tambahkan alat tulis ke pesanan print atau jilidmu.</p>
        </div>
        <a href="{{ Route::has('atk.katalog') ? route('atk.katalog') : '#' }}" class="btn-pill btn-pill-light">Lihat katalog ATK <i class="bi bi-arrow-right"></i></a>
    </div>
</section>
@endsection

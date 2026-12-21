{{-- GasPrint | Bagian Naila --}}@extends('layouts.publik')

@section('title', 'Kontak')

@section('content')
<section class="container py-5">
    <span class="gp-eyebrow">Kontak</span>
    <h1 class="gp-display mt-2 mb-5">Mampir <span class="gp-fade">ke toko.</span></h1>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="gp-panel h-100">
                <i class="bi bi-geo-alt fs-3"></i>
                <h2 class="gp-h3 mt-3">Alamat</h2>
                <p class="text-gp-muted mb-0">Nanasan, Malangjiwan, Colomadu, Karanganyar, Jawa Tengah 57177<br><a href="/#lokasi">Lihat lokasi pengambilan</a></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="gp-panel h-100">
                <i class="bi bi-clock fs-3"></i>
                <h2 class="gp-h3 mt-3">Jam buka</h2>
                <p class="text-gp-muted mb-0">Senin–Sabtu, 08.00–20.00<br>Minggu tutup</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="gp-panel h-100" style="background:var(--gp-ink);color:#fff;border-color:var(--gp-ink)">
                <i class="bi bi-whatsapp fs-3"></i>
                <h2 class="gp-h3 mt-3">Pertanyaan</h2>
                <p class="mb-0" style="color:rgba(255,255,255,.7)">Untuk pertanyaan di luar pesanan. Pesanan tetap dibuat lewat website.</p>
            </div>
        </div>
    </div>
</section>
@endsection

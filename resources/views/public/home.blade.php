@extends('layouts.publik')

@section('title', 'Print, Jilid & ATK Kampus')
@section('nav_transparan', '1')

@php
    $rp = fn ($n) => 'Rp '.number_format((int) $n, 0, ',', '.');
    $linkPesan = Route::has('pesanan.create') ? route('pesanan.create') : route('register');
@endphp

@section('content')

{{-- 1. HERO LANGIT --}}
<section class="gp-hero">
    <h1 class="gp-display px-3 gp-fadein">Cetak Tanpa Antre Chat</h1>
    <p class="lead mt-3 mb-4 px-3 gp-fadein"><strong>Print, jilid, dan ATK.</strong> Pesan online, harga langsung terlihat, ambil saat siap.</p>
    <div class="d-flex gap-2 justify-content-center gp-fadein">
        <a href="{{ $linkPesan }}" class="btn-pill">Pesan Sekarang <i class="bi bi-arrow-right"></i></a>
        <a href="{{ route('lacak') }}" class="btn-pill btn-pill-light">Lacak Pesanan</a>
    </div>

    <div class="gp-hero-art">
        {{-- Ilustrasi printer (SVG). Boleh diganti foto: <img src="{{ asset('images/hero.png') }}" alt=""> --}}
        <svg viewBox="0 0 760 380" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs>
                <linearGradient id="gpBody" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#d5deea"/></linearGradient>
                <linearGradient id="gpDark" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#30343b"/><stop offset="1" stop-color="#0b0b0c"/></linearGradient>
                <linearGradient id="gpPaper" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#eef2f7"/></linearGradient>
                <linearGradient id="gpGlow" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#3f86d6"/><stop offset=".6" stop-color="#f4a26b"/><stop offset="1" stop-color="#ff6a3d"/></linearGradient>
            </defs>
            <g transform="translate(262 18) rotate(-5)">
                <rect width="240" height="150" rx="6" fill="url(#gpPaper)" stroke="#dde4ee"/>
                <rect x="24" y="24" width="120" height="12" rx="6" fill="url(#gpGlow)"/>
                <rect x="24" y="50" width="190" height="7" rx="3.5" fill="#d7dde6"/>
                <rect x="24" y="66" width="170" height="7" rx="3.5" fill="#d7dde6"/>
                <rect x="24" y="82" width="185" height="7" rx="3.5" fill="#d7dde6"/>
            </g>
            <rect x="140" y="118" width="480" height="180" rx="30" fill="url(#gpBody)"/>
            <rect x="140" y="118" width="480" height="62" rx="30" fill="#ffffff"/>
            <rect x="220" y="158" width="320" height="12" rx="6" fill="url(#gpDark)"/>
            <rect x="176" y="214" width="220" height="7" rx="3.5" fill="url(#gpGlow)" opacity=".9"/>
            <rect x="500" y="200" width="86" height="48" rx="12" fill="url(#gpDark)"/>
            <circle cx="522" cy="224" r="7" fill="#ff6a3d"/>
            <rect x="538" y="218" width="34" height="5" rx="2.5" fill="#6b7280"/>
            <rect x="538" y="228" width="22" height="5" rx="2.5" fill="#6b7280"/>
            <rect x="190" y="276" width="380" height="30" rx="12" fill="url(#gpDark)"/>
            <g transform="translate(236 262)">
                <rect width="288" height="110" rx="5" fill="#ffffff" stroke="#e3e8ef"/>
                <rect x="22" y="20" width="96" height="10" rx="5" fill="#0b0b0c"/>
                <rect x="22" y="42" width="240" height="6" rx="3" fill="#dfe4ec"/>
                <rect x="22" y="56" width="214" height="6" rx="3" fill="#dfe4ec"/>
                <rect x="22" y="70" width="228" height="6" rx="3" fill="#dfe4ec"/>
            </g>
        </svg>
    </div>
    <div class="gp-cloud-floor"></div>
</section>

{{-- 2. WORDMARK RAKSASA --}}
<section class="gp-wordmark-section">
    <div class="gp-wordmark gp-fadein">GasPrint</div>
    <div class="gp-wordmark-sub gp-fadein">Print · Jilid · ATK</div>
</section>

{{-- 3. PARAGRAF YANG MUNCUL SAAT SCROLL --}}
<section class="container py-5 my-5">
    <div class="row g-4">
        <div class="col-lg-3"><span class="gp-eyebrow">Kenapa GasPrint</span></div>
        <div class="col-lg-9">
            <p class="gp-reveal mb-0">
                Deadline makin dekat dan file tugasmu tenggelam di chat percetakan. GasPrint mengubahnya jadi satu alur yang jelas:
                upload sekali, harga langsung terhitung, bayar dengan cara yang kamu mau, lalu ambil saat pesanan sudah siap.
            </p>
        </div>
    </div>
</section>

{{-- 4. CHEVRON --}}
<section class="container py-5 text-center">
    <h2 class="gp-h1 mb-5 gp-fadein">Bukan sekadar <span class="gp-fade">fotokopi kampus.</span></h2>
    <div class="gp-chevrons mb-4 gp-fadein">
        <div class="gp-chevron"><i class="bi bi-cloud-arrow-up"></i></div>
        <div class="gp-chevron"><i class="bi bi-calculator"></i></div>
        <div class="gp-chevron"><i class="bi bi-qr-code"></i></div>
        <div class="gp-chevron"><i class="bi bi-bag-check"></i></div>
    </div>
    <p class="mx-auto gp-fadein" style="max-width: 520px;">
        <strong>Upload. Hitung. Bayar. Ambil.</strong> Kamu tidak perlu menunggu admin membalas pesan.
        <span class="text-gp-muted">Status pesananmu bisa dicek kapan saja, bahkan tanpa login.</span>
    </p>
</section>

{{-- 5. SECTION GELAP: BARIS LAYANAN BESAR --}}
<section class="gp-dark py-5 mt-5">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-3"><span class="gp-eyebrow" style="color:rgba(255,255,255,.5)">Layanan</span></div>
            <div class="col-lg-9"><h2 class="gp-h1 mb-0">Bagaimana GasPrint <span class="gp-fade">membantumu.</span></h2></div>
        </div>

        <a href="{{ $linkPesan }}" class="gp-help-row" style="--gp-row-bg: linear-gradient(90deg, #1f3b73, #3f86d6 60%, transparent);">
            <span class="gp-help-num">1</span>
            <span class="gp-help-desc">Upload PDF atau DOCX, pilih ukuran kertas, hitam-putih atau berwarna, dan jumlah salinan.
                @if ($mulaiPrint) Mulai {{ $rp($mulaiPrint) }} per halaman. @endif</span>
            <span class="gp-help-word">Print</span>
            <span class="gp-help-arrow"><i class="bi bi-arrow-right"></i></span>
        </a>
        <a href="{{ $linkPesan }}" class="gp-help-row" style="--gp-row-bg: linear-gradient(90deg, #3f86d6, #f4a26b 60%, transparent);">
            <span class="gp-help-num">2</span>
            <span class="gp-help-desc">Lakban, spiral, atau hardcover untuk laporan dan skripsi. Bisa sekalian dengan print dalam satu pesanan.
                @if ($mulaiJilid) Mulai {{ $rp($mulaiJilid) }} per buku. @endif</span>
            <span class="gp-help-word">Jilid</span>
            <span class="gp-help-arrow"><i class="bi bi-arrow-right"></i></span>
        </a>
        <a href="{{ Route::has('atk.katalog') ? route('atk.katalog') : $linkPesan }}" class="gp-help-row" style="--gp-row-bg: linear-gradient(90deg, #f4a26b, #ff6a3d 60%, transparent);">
            <span class="gp-help-num">3</span>
            <span class="gp-help-desc">Pulpen, map, kertas, dan perlengkapan sidang. Tambahkan ke pesanan print atau beli terpisah.
                @if ($jumlahProduk) {{ $jumlahProduk }} produk tersedia. @endif</span>
            <span class="gp-help-word">ATK</span>
            <span class="gp-help-arrow"><i class="bi bi-arrow-right"></i></span>
        </a>
    </div>

    {{-- 6. KARTU TINGGI --}}
    <div class="container pb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <h2 class="gp-h1 mb-0">Lebih dari <span class="gp-fade">sekadar cetak.</span></h2>
            <a href="{{ route('cara-pesan') }}" class="btn-pill btn-pill-light">Lihat cara pesan <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            <div class="col-md-4 gp-fadein">
                <div class="gp-tall-card" style="--gp-card-bg: linear-gradient(165deg, #1f3b73 0%, #3f86d6 55%, #0b0b0c 100%);">
                    <h3>Lacak<br>Pesanan</h3>
                    <i class="bi bi-geo-alt gp-card-icon"></i>
                    <div>
                        <p class="gp-small mb-3" style="color:rgba(255,255,255,.8)">Cukup masukkan kode pesanan untuk melihat statusnya.</p>
                        <a href="{{ route('lacak') }}" class="btn-pill btn-pill-outline btn-pill-sm">Lacak <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 gp-fadein">
                <div class="gp-tall-card" style="--gp-card-bg: linear-gradient(165deg, #f4a26b 0%, #ff6a3d 45%, #2a1a12 100%);">
                    <h3>Bayar QRIS<br>atau di Tempat</h3>
                    <i class="bi bi-qr-code-scan gp-card-icon"></i>
                    <div>
                        <p class="gp-small mb-3" style="color:rgba(255,255,255,.85)">QRIS langsung masuk antrean. Bayar di tempat dikerjakan saat kamu datang.</p>
                        <a href="{{ route('cara-pesan') }}" class="btn-pill btn-pill-outline btn-pill-sm">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 gp-fadein">
                <div class="gp-tall-card" style="--gp-card-bg: linear-gradient(165deg, #2b2f36 0%, #1a1a1d 60%, #3f86d6 140%);">
                    <h3>Antrean<br>yang Rapi</h3>
                    <i class="bi bi-list-check gp-card-icon"></i>
                    <div>
                        <p class="gp-small mb-3" style="color:rgba(255,255,255,.8)">Pesananmu tidak terlewat. Staf mengerjakan sesuai urutan antrean di sistem.</p>
                        <a href="{{ route('layanan') }}" class="btn-pill btn-pill-outline btn-pill-sm">Lihat harga <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 7. HARGA JELAS --}}
<section class="container py-5 my-4">
    <div class="row g-5 align-items-center">
        <div class="col-lg-5">
            <h2 class="gp-h1">Harga jelas <span class="gp-fade">dari awal.</span></h2>
            <p class="text-gp-muted">Total biaya muncul saat kamu mengisi pesanan. Tidak perlu tanya harga lewat chat.</p>
            <a href="{{ route('layanan') }}" class="btn-pill mt-2">Daftar harga lengkap <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="col-lg-7">
            <div class="row g-3">
                <div class="col-sm-6"><div class="gp-stat"><div class="label">Print mulai</div><div class="angka">{{ $mulaiPrint ? $rp($mulaiPrint) : '-' }}</div><div class="label">per halaman</div></div></div>
                <div class="col-sm-6"><div class="gp-stat"><div class="label">Jilid mulai</div><div class="angka">{{ $mulaiJilid ? $rp($mulaiJilid) : '-' }}</div><div class="label">per buku</div></div></div>
                <div class="col-sm-6"><div class="gp-stat"><div class="label">Ukuran file maksimal</div><div class="angka">20 MB</div><div class="label">PDF, DOCX, JPG, PNG</div></div></div>
                <div class="col-sm-6"><div class="gp-stat" style="background:var(--gp-ink);color:#fff;border-color:var(--gp-ink)"><div class="label" style="color:rgba(255,255,255,.6)">Pembayaran</div><div class="angka">QRIS</div><div class="label" style="color:rgba(255,255,255,.6)">atau tunai di tempat</div></div></div>
            </div>
        </div>
    </div>
</section>

@endsection

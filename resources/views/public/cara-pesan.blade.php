{{-- GasPrint | Bagian Naila - panduan pemesanan --}}
@extends('layouts.publik')
@section('title', 'Cara Pesan')

@push('styles')
<link rel="stylesheet" href="{{ asset('gp/cara-pesan.css') }}?v=biru-kuning">
@endpush

@section('content')
<main class="cara">
    <section class="hero">
        <div class="wrap">
            <div>
                <div class="kicker">CARA PESAN</div>
                <h1>Lima langkah.<br>
                    <span>Selesai.</span>
                </h1>
                <div class="cta">
                    <a class="pill" href="{{ auth()->check() ? route('pesanan.create') : route('login', ['pesan' => 1]) }}">Buat pesanan <span>→</span>
                    </a>
                    <a class="prices" href="{{ route('layanan') }}">Daftar harga lengkap</a>
                </div>
            </div>
            <svg class="art" viewBox="0 0 530 370" fill="none" aria-hidden="true">
                <defs>
                    <linearGradient id="case" x2=".15" y2="1">
                        <stop stop-color="#294881"/>
                        <stop offset="1" stop-color="#101d49"/>
                    </linearGradient>
                    <linearGradient id="lid" x2=".2" y2="1">
                        <stop stop-color="#fffca7"/>
                        <stop offset="1" stop-color="#f7eb4f"/>
                    </linearGradient>
                    <linearGradient id="sheet" x2="0" y2="1">
                        <stop stop-color="#9eb8d4"/>
                        <stop offset=".3" stop-color="#fff"/>
                        <stop offset="1" stop-color="#e4f0fc"/>
                    </linearGradient>
                    <filter id="blur" x="-50%" width="200%" y="-100%" height="300%">
                        <feGaussianBlur stdDeviation="10"/>
                    </filter>
                    <path id="star" d="M0-21Q2-2 17 0Q2 2 0 21Q-2 2-17 0Q-2-2 0-21" fill="#fff"/>
                </defs>
                <ellipse cx="272" cy="298" rx="148" ry="15" fill="#284879" opacity=".35" filter="url(#blur)"/>
                <path d="M16 212C72 249 101 158 54 156S34 262 169 213M354 147Q470 144 463 64" stroke="#f9fdff" stroke-width="2.5" stroke-dasharray="7 8" stroke-linecap="round"/>
                <use href="#star" x="116" y="86"/>
                <use href="#star" transform="translate(88 112)scale(.48)"/>
                <use href="#star" transform="translate(408 296)scale(.65)"/>
                <g transform="rotate(-7 265 190)" stroke-linejoin="round">
                    <rect x="171" y="79" width="185" height="58" rx="10" fill="#101d49"/>
                    <path d="M182 116L167 29H321L344 116" fill="white"/>
                    <path d="M190 48H262M194 63H303M196 76H290" stroke="#b1d0ef" stroke-width="7" stroke-linecap="round"/>
                    <path d="M105 160L149 102Q154 95 170 95H356Q369 95 376 103L417 162V246Q417 264 395 264H126Q105 264 105 244Z" fill="#091438"/>
                    <rect x="105" y="145" width="301" height="111" rx="19" fill="url(#case)"/>
                    <path d="M103 157L145 99Q151 91 163 91H353Q367 91 372 98L414 155V166Q414 175 403 175H115Q103 175 103 163Z" fill="#d9aa2e"/>
                    <path d="M104 153L145 97Q150 89 164 89H352Q366 89 372 97L412 151Q419 163 401 164H117Q98 164 104 153" fill="url(#lid)"/>
                    <path d="M179 108H338" stroke="#101d49" stroke-width="10" stroke-linecap="round"/>
                    <rect x="140" y="212" width="232" height="39" rx="9" fill="#050f2c"/>
                    <path d="M156 231H357" stroke="#4a699d" stroke-width="5" stroke-linecap="round"/>
                    <text x="134" y="200" fill="white" font-family="Plus Jakarta Sans" font-size="16" font-weight="800" letter-spacing="-1">GasPrint</text>
                    <circle cx="346" cy="194" r="5" fill="#86b7ec"/>
                    <circle cx="365" cy="194" r="5" fill="#f7eb4f"/>
                    <path d="M173 234H342Q360 329 416 329L236 332Q188 332 173 234" fill="#759ac2"/>
                    <path d="M173 232H342Q360 323 416 323H236Q188 323 173 232" fill="url(#sheet)"/>
                    <path d="M205 255H290M211 269H319M220 282H321M231 295H294" stroke="#97bce2" stroke-width="6" stroke-linecap="round"/>
                </g>
                <g transform="translate(406 116) rotate(13)">
                    <circle r="46" cy="5" fill="#284979"/>
                    <circle r="46" fill="#f7eb4f" stroke="white" stroke-width="5"/>
                    <path d="M-20 0L-6 14 21-15" stroke="#101d49" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                <path d="M399 49l4-21m19 28 14-27m6 40 22-13" stroke="#f7eb4f" stroke-width="6" stroke-linecap="round"/>
            </svg>
        </div>
    </section>
    <ol class="steps wrap">
        <li>
            <div class="icon">
                <svg aria-hidden="true" viewBox="0 0 60 60" stroke="#101d49" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none">
                    <rect x="6" y="15" width="46" height="33" rx="5" fill="#fff"/>
                    <path d="M7 18L29 35 51 18" fill="#f7eb4f"/>
                    <circle cx="46" cy="42" r="12" fill="#91c4ef"/>
                    <path d="m41 42 4 4 7-8"/>
                </svg>
                <b>1</b>
            </div>
            <h2>Daftar akun</h2>
            <p>Gunakan email kampus atau pribadi. Klik tautan verifikasi yang kami kirim ke emailmu.</p>
        </li>
        <li>
            <div class="icon">
                <svg aria-hidden="true" viewBox="0 0 60 60" stroke="#101d49" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none">
                    <path d="M13 5H39L49 16V54H13Z" fill="white"/>
                    <path d="M39 5V16H49M21 22H39M21 29H33"/>
                    <path d="m27 49 2-9 21-21 7 7-21 21z" fill="#f7eb4f"/>
                    <path d="m29 40 7 7M46 23l7 7"/>
                </svg>
                <b>2</b>
            </div>
            <h2>Isi pesanan</h2>
            <p>Pilih print, jilid, atau ATK. Unggah file atau pilih opsi bawa dokumen fisik.</p>
        </li>
        <li>
            <div class="icon">
                <svg aria-hidden="true" viewBox="0 0 60 60" stroke="#101d49" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none">
                    <rect x="10" y="5" width="40" height="50" rx="6" fill="#94c7f1"/>
                    <rect x="16" y="11" width="28" height="11" rx="2" fill="white"/>
                    <path stroke-width="5" d="M19 30h1m9 0h1m9 0h1M19 38h1m9 0h1M19 46h1m9 0h1"/>
                    <rect x="36" y="35" width="8" height="14" rx="2" fill="#f7eb4f"/>
                </svg>
                <b>3</b>
            </div>
            <h2>Cek total</h2>
            <p>Periksa rincian dan total biaya yang muncul otomatis. Jika sudah sesuai, konfirmasi pesanan.</p>
        </li>
        <li>
            <div class="icon">
                <svg aria-hidden="true" viewBox="0 0 60 60" stroke="#101d49" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none">
                    <rect x="5" y="13" width="49" height="34" rx="5" fill="#f7eb4f"/>
                    <path fill="#101d49" d="M6 21H53V27H6Z"/>
                    <path d="M13 38h10"/>
                    <circle cx="46" cy="43" r="12" fill="white"/>
                    <path d="m41 43 4 4 7-8"/>
                </svg>
                <b>4</b>
            </div>
            <h2>Bayar</h2>
            <p>Unggah bukti QRIS atau bayar tunai di kasir. Pesanan diproses setelah kasir memverifikasi pembayaran.</p>
        </li>
        <li>
            <div class="icon">
                <svg aria-hidden="true" viewBox="0 0 60 60" stroke="#101d49" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none">
                    <path d="M10 19H49L54 54H5Z" fill="#f7eb4f"/>
                    <path d="M20 24V15a10 10 0 0 1 20 0V24"/>
                    <path d="m22 37 6 6 11-12" stroke-width="4"/>
                </svg>
                <b>5</b>
            </div>
            <h2>Ambil pesanan</h2>
            <p>Saat statusnya “Siap Diambil”, datang ke toko dan tunjukkan kode pesanan ke kasir.</p>
        </li>
    </ol>
    <section class="rules wrap">
        <article id="pembayaran">
            <img alt="" src="{{ asset('gp/i4.webp') }}">
            <h2>Aturan pembayaran</h2>
            <ul>
                <li>Jilid hardcover wajib dibayar lewat QRIS.</li>
                <li>Jika bukti QRIS ditolak kasir, unggah ulang bukti yang valid.</li>
                <li>Bayar tunai di kasir sebelum pesanan diproses.</li>
                <li>Pesanan otomatis batal jika belum dibayar hingga batas waktu.</li>
            </ul>
        </article>
        <article id="dokumen">
            <img alt="" src="{{ asset('gp/i3.webp') }}">
            <h2>Aturan pesanan</h2>
            <ul>
                <li>Maksimal 3 pesanan aktif per akun.</li>
                <li>Unggah file PDF, DOCX, JPG, atau PNG hingga 20 MB. Kami menyarankan PDF.</li>
                <li>Untuk DOCX, isi jumlah halaman. Staf akan memeriksanya kembali.</li>
                <li>Kamu bisa membatalkan pesanan sebelum lunas.</li>
            </ul>
        </article>
    </section>
</main>
@endsection

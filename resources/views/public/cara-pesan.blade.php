{{-- GasPrint | Bagian Naila --}}@extends('layouts.publik')

@section('title', 'Cara Pesan')

@section('content')
<section class="container py-5">
    <span class="gp-eyebrow">Cara pesan</span>
    <h1 class="gp-display mt-2 mb-5">Lima langkah. <span class="gp-fade">Selesai.</span></h1>

    @php
        $langkah = [
            ['Daftar & verifikasi email', 'Buat akun dengan email kampus atau pribadi, lalu klik link verifikasi yang dikirim ke email.'],
            ['Isi pesanan', 'Upload dokumen (PDF disarankan) atau pilih bawa dokumen fisik. Pilih print, jilid, dan tambahkan ATK bila perlu.'],
            ['Cek total & konfirmasi', 'Total biaya dihitung otomatis. Periksa ringkasan, lalu konfirmasi pesanan.'],
            ['Bayar', 'Unggah bukti QRIS atau bayar tunai saat datang ke kasir. Pesanan diproses setelah pembayaran diverifikasi.'],
            ['Ambil pesanan', 'Saat status menjadi “Siap Diambil”, datang ke toko dan tunjukkan kode pesanan ke kasir.'],
        ];
    @endphp

    @foreach ($langkah as $i => [$judul, $isi])
        <div class="row g-3 py-4 border-top gp-fadein">
            <div class="col-2 col-lg-1"><span class="gp-help-num" style="border-color:var(--gp-ink)">{{ $i + 1 }}</span></div>
            <div class="col-10 col-lg-5"><h2 class="gp-h2 mb-0">{{ $judul }}</h2></div>
            <div class="col-10 col-lg-6 offset-2 offset-lg-0"><p class="text-gp-muted mb-0">{{ $isi }}</p></div>
        </div>
    @endforeach

    <div class="row g-3 mt-4">
        <div class="col-md-6" id="pembayaran">
            <div class="gp-panel h-100">
                <h3 class="gp-h3">Aturan pembayaran</h3>
                <ul class="gp-small mb-0 vstack gap-1">
                    <li>Jilid hardcover wajib dibayar dengan QRIS.</li>
                    <li>Pembayaran tunai dilakukan di kasir sebelum pesanan diproses.</li>
                    <li>Bukti QRIS dicek kasir. Bila tidak valid, kamu diminta upload ulang.</li>
                    <li>Pesanan yang belum dibayar akan dibatalkan otomatis setelah batas waktu.</li>
                </ul>
            </div>
        </div>
        <div class="col-md-6" id="dokumen">
            <div class="gp-panel h-100">
                <h3 class="gp-h3">Aturan pesanan</h3>
                <ul class="gp-small mb-0 vstack gap-1">
                    <li>Maksimal 3 pesanan aktif per akun.</li>
                    <li>PDF, DOCX, JPG, atau PNG maksimal 20 MB. Jumlah halaman DOCX diisi sendiri, lalu dicek staf.</li>
                    <li>Pesanan hanya bisa dibatalkan sebelum lunas.</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-3 mt-4">
        <a class="btn-pill" href="/pesan">Buat pesanan <i class="bi bi-arrow-right"></i></a>
        <a class="btn-pill btn-pill-outline" href="/layanan">Daftar harga lengkap</a>
    </div>
</section>
@endsection

{{-- GasPrint | Bagian Naila --}}@extends('layouts.rekaman')
@section('title','Daftar harga lengkap')
@push('head')
<link rel="stylesheet" href="/gp/harga.css?v=2">
@endpush
@section('content')
<main class="wrap pricelist">
    <div class="price-intro">
        <div>
            <a href="/#harga" class="back-link"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a>
            <h1>Daftar <span>harga.</span></h1>
            <p>Pilih tarif untuk langsung membuat pesanan.</p>
        </div>
        @include('layouts.printer')
    </div>
    <div class="price-columns">
        @foreach(['print'=>['Print','halaman',$hargaPrint], 'jilid'=>['Jilid','buku',$hargaJilid]] as $slug=>[$name,$unit,$prices])
        <div class="price-column">
            <section id="{{ $slug }}" class="tariffs">
                <div class="price-heading" data-tilt>
                    <h2>{{ $name }}</h2>
                    <span>per {{ $unit }}</span>
                    <img alt="" src="/gp/i{{ $loop->iteration }}.webp">
                </div>
                <div class="price-body">
                    @forelse($prices->sortBy('harga') as $h)
                        <a class="gp-price-card" href="{{ auth()->user()?->isCustomer() ? '/pesan?layanan='.$slug.'&tarif='.$h->id : '/layanan/'.$slug.'/'.$h->id }}">
                            <span>{{ $h->label() }} @if($h->isHardcover())<small>Wajib QRIS</small>@endif</span>
                            <b>Rp {{ number_format($h->harga,0,',','.') }}</b>
                            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    @empty
                        <p class="unavailable">Layanan {{ $name }} sedang tidak tersedia.</p>
                    @endforelse
                </div>
            </section>
            @if($slug==='print')
                <p class="price-note"><i class="bi bi-info-circle"></i> Cetak bolak-balik dihitung per halaman yang dicetak.</p>
            @else
                <a class="atk-link" href="/atk" data-tilt>
                    <img src="/gp/i3.webp" alt="">
                    <div><h3>Butuh ATK juga?</h3><span>Lihat katalog ATK <i class="bi bi-arrow-right"></i></span></div>
                </a>
            @endif
        </div>
        @endforeach
    </div>
</main>
@endsection

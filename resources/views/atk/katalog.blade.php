@extends('layouts.publik')

@section('title', 'Katalog ATK')

@push('styles')
<link href="{{ asset('gp/katalog.css') }}" rel="stylesheet">
@endpush

@section('content')
{{-- GasPrint | Bagian Adnan: gambar contoh untuk produk tanpa foto admin. --}}
@php
    $posisiATK = [
        'pulpen gel hitam 0.5' => '0% 0%',
        'stopmap folio' => '33.3333% 0%',
        'pensil 2b' => '66.6667% 0%',
        'penghapus' => '100% 0%',
        'map plastik kancing' => '0% 100%',
        'stabilo' => '33.3333% 100%',
        'sticky notes' => '66.6667% 100%',
        'kertas hvs a4 (1 rim)' => '100% 100%',
    ];
@endphp

<main class="atk">
 <section class="atk-hero">
    <div class="wrap">
        <div>
            <div class="atk-label">KATALOG ATK</div>
            <h1>Siap sidang.<br><span>Siap ujian.</span></h1>
        </div>
        <img class="atk-art" src="{{ asset('gp/alat-tulis.svg') }}" alt="">
    </div>
 </section>
 <div class="wrap">
    <form class="tools" action="{{ route('atk.katalog') }}" method="GET" role="search">
        <div class="find">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input type="search" name="q" aria-label="Cari produk ATK" value="{{ request('q') }}" placeholder="Cari alat tulis...">
            <button>Cari</button>
        </div>
        <span class="count">{{ $produk->total() }} produk</span>
        <label class="sorting"><i class="bi bi-sliders" aria-hidden="true"></i>
            <select name="urut" aria-label="Urutkan produk" onchange="this.form.submit()">
                @foreach(['stok'=>'Stok terbanyak','murah'=>'Harga terendah','mahal'=>'Harga tertinggi','nama'=>'Nama A–Z'] as $key=>$label)
                    <option value="{{ $key }}" @selected(request('urut')===$key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
    </form>
    @if(request()->filled('q'))
        <p class="query">Hasil untuk “{{ request('q') }}” <a href="{{ route('atk.katalog') }}">Lihat semua ×</a></p>
    @endif
    <div class="catalog">
        @forelse ($produk as $p)
            @php
                $posisi = $posisiATK[strtolower(trim($p->nama))] ?? null;
            @endphp

                <div class="gp-product">
                    <div class="gp-product-img" data-tilt>
                        <span class="stock {{ $p->stok ? '' : 'out' }}">{{ $p->stok ? 'Stok '.$p->stok : 'Habis' }}</span>
                        @if($p->stok > 0)
                            <a class="product-link" href="{{ route('pesanan.create',['layanan'=>'atk','produk'=>$p->id]) }}" aria-label="Pesan {{ $p->nama }}"></a>
                        @endif
                        @if ($p->foto)
                            <img src="{{ route('atk.foto', $p) }}" alt="{{ $p->nama }}" loading="lazy">
                        @elseif ($posisi)
                            <i class="atk-contoh" role="img" aria-label="Ilustrasi {{ $p->nama }}"
                               style="background-position: {{ $posisi }}"></i>
                        @else
                            <i class="bi bi-box-seam" aria-hidden="true"></i>
                        @endif
                    </div>

                    <div class="info">
                        <h2>{{ $p->nama }}</h2>
                        <p>{{ \Illuminate\Support\Str::limit($p->deskripsi,60) }}</p>
                        <div class="buy">
                            <strong>Rp{{ number_format($p->harga,0,',','.') }}</strong>
                            @if($p->stok > 0)
                                <a href="{{ route('pesanan.create',['layanan'=>'atk','produk'=>$p->id]) }}" aria-label="Pesan {{ $p->nama }}">Pesan <i class="bi bi-arrow-right"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
        @empty
            <p class="no-item">Produk tidak ditemukan. Coba kata lain atau <a href="{{ route('atk.katalog') }}">lihat semua produk</a>.</p>
        @endforelse
    </div>
    {{ $produk->links() }}
    <section class="atk-banner">
        <div><h2>Beli ATK lewat pesanan.</h2><p>Gabungkan alat tulis, print, dan jilid dalam satu pesanan.</p></div>
        <a href="{{ route('pesanan.create',['layanan'=>'atk']) }}">Buat pesanan <i class="bi bi-arrow-right"></i></a>
    </section>
 </div>
</main>
@endsection

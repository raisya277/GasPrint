@extends('layouts.publik')

@section('title', 'Katalog ATK')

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
<style>
.gp-product-img .atk-contoh {
    width: 64%;
    aspect-ratio: 1;
    background: url("{{ asset('gp/katalog-atk.png') }}") no-repeat;
    background-size: 400% 200%;
    mix-blend-mode: multiply;
}
</style>
<section class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
        <div>
            <span class="gp-eyebrow">Katalog ATK</span>
            <h1 class="gp-display mt-2 mb-0">Siap sidang. <span class="gp-fade">Siap ujian.</span></h1>
        </div>
        <form method="GET" class="d-flex gap-2" style="min-width: 280px;">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari produk">
            <button class="btn-pill">Cari</button>
        </form>
    </div>

    <div class="row g-3">
        @forelse ($produk as $p)
            @php
                $posisi = $posisiATK[strtolower(trim($p->nama))] ?? null;
            @endphp
            <div class="col-6 col-md-4 col-lg-3 gp-fadein">
                <div class="gp-product">
                    <div class="gp-product-img" data-tilt>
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
                    <div class="p-3">
                        <div class="fw-semibold">{{ $p->nama }}</div>
                        <div class="gp-small text-gp-muted mb-2" style="min-height: 2.6em;">{{ \Illuminate\Support\Str::limit($p->deskripsi, 60) }}</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                            <span class="gp-small {{ $p->stok > 0 ? 'text-gp-muted' : 'text-danger' }}">{{ $p->stok > 0 ? 'Stok '.$p->stok : 'Habis' }}</span>
                        </div>
                        @if($p->stok > 0)
                        <a class="btn-pill btn-pill-sm mt-3" href="{{route('pesanan.create',['layanan'=>'atk','produk'=>$p->id])}}">Pesan <i class="bi bi-arrow-right"></i></a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="gp-panel text-center text-gp-muted">Produk tidak ditemukan.</div></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $produk->links() }}</div>

    <div class="gp-panel mt-5 d-flex flex-wrap justify-content-between align-items-center gap-3" style="background:var(--gp-ink);color:#fff;border-color:var(--gp-ink)">
        <div>
            <h2 class="gp-h2 mb-1">Beli ATK lewat pesanan.</h2>
            <p class="mb-0" style="color:rgba(255,255,255,.7)">Pilih produk di keranjang ATK saat membuat pesanan, bisa sekalian dengan print dan jilid.</p>
        </div>
        <a href="{{ Route::has('pesanan.create') ? route('pesanan.create',['layanan'=>'atk']) : route('login') }}" class="btn-pill btn-pill-light">Buat pesanan <i class="bi bi-arrow-right"></i></a>
    </div>
</section>
@endsection

{{-- GasPrint | Bagian Adnan --}}@extends('layouts.admin')

@section('title', $product->exists ? 'Edit produk' : 'Tambah produk')
@section('eyebrow', 'Produk ATK')

@section('content')
<div class="gp-panel" style="max-width: 760px;">
    <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.produk.update', $product) : route('admin.produk.store') }}" class="row g-3">
        @csrf
        @if ($product->exists) @method('PUT') @endif

        <div class="col-md-8">
            <label class="form-label" for="nama">Nama produk</label>
            <input id="nama" name="nama" value="{{ old('nama', $product->nama) }}" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="harga">Harga (Rp)</label>
            <input id="harga" type="number" min="0" name="harga" value="{{ old('harga', $product->harga) }}" class="form-control" required>
        </div>
        <div class="col-12">
            <label class="form-label" for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $product->deskripsi) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="stok">Stok</label>
            <input id="stok" type="number" min="0" name="stok" value="{{ old('stok', $product->stok) }}" class="form-control" required>
            <div class="form-text">Koreksi stok manual di sini.</div>
        </div>
        <div class="col-md-8">
            <label class="form-label" for="foto">Foto (maks. 2 MB)</label>
            <input id="foto" type="file" name="foto" accept="image/*" class="form-control">
            @if ($product->foto)
                <img src="{{ route('atk.foto', $product) }}" alt="" class="rounded-3 border mt-2" style="height:80px">
            @endif
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $product->is_active))>
                <label class="form-check-label" for="is_active">Tampilkan di katalog</label>
            </div>
        </div>
        <div class="col-12 d-flex gap-2">
            <button class="btn-pill">Simpan</button>
            <a href="{{ route('admin.produk.index') }}" class="btn-pill btn-pill-outline">Batal</a>
        </div>
    </form>
</div>
@endsection

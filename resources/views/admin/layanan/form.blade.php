{{-- GasPrint | Bagian Naila --}}@extends('layouts.admin')

@section('title', $harga->exists ? 'Edit harga' : 'Tambah harga')
@section('eyebrow', 'Layanan & Harga')

@section('content')
<div class="gp-panel" style="max-width: 720px;">
    <form method="POST" action="{{ $harga->exists ? route('admin.layanan.update', $harga) : route('admin.layanan.store') }}" class="row g-3">
        @csrf
        @if ($harga->exists) @method('PUT') @endif

        <div class="col-md-6">
            <label class="form-label" for="service_id">Layanan</label>
            <select id="service_id" name="service_id" class="form-select" required>
                @foreach ($services as $s)
                    <option value="{{ $s->id }}" data-slug="{{ $s->slug }}" @selected(old('service_id', $harga->service_id) == $s->id)>{{ $s->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="jenis">Jenis</label>
            <input id="jenis" name="jenis" value="{{ old('jenis', $harga->jenis) }}" class="form-control" required placeholder="Print: A4/F4/A3 · Jilid: Spiral/Hardcover">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="warna">Warna (khusus print)</label>
            <select id="warna" name="warna" class="form-select">
                <option value="">— Tidak ada —</option>
                @foreach (\App\Models\ServicePrice::WARNA as $kode => $label)
                    <option value="{{ $kode }}" @selected(old('warna', $harga->warna) === $kode)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="harga">Harga (Rp)</label>
            <input id="harga" type="number" min="0" name="harga" value="{{ old('harga', $harga->harga) }}" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="satuan">Satuan</label>
            <select id="satuan" name="satuan" class="form-select">
                <option value="halaman" @selected(old('satuan', $harga->satuan) === 'halaman')>per halaman</option>
                <option value="buku" @selected(old('satuan', $harga->satuan) === 'buku')>per buku</option>
            </select>
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $harga->is_active))>
                <label class="form-check-label" for="is_active">Aktif (tampil di form pesanan)</label>
            </div>
        </div>
        <div class="col-12 d-flex gap-2">
            <button class="btn-pill">Simpan</button>
            <a href="{{ route('admin.layanan.index') }}" class="btn-pill btn-pill-outline">Batal</a>
        </div>
    </form>
</div>
@endsection

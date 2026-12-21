{{-- GasPrint | Bagian Naila --}}@extends('layouts.admin')

@section('title', 'Layanan & Harga')
@section('eyebrow', 'Kelola')

@section('actions')
    <a href="{{ route('admin.layanan.create') }}" class="btn-pill"><i class="bi bi-plus-lg"></i>Tambah harga</a>
@endsection

@section('content')
<div class="row g-4">
    @foreach ($services as $service)
        <div class="col-lg-6">
            <div class="gp-panel h-100">
                <div class="d-flex justify-content-between align-items-baseline mb-2">
                    <h2 class="gp-h2 mb-0">{{ $service->nama }}</h2>
                    <span class="gp-small text-gp-muted">{{ $service->prices->count() }} pilihan</span>
                </div>
                <p class="gp-small text-gp-muted">{{ $service->deskripsi }}</p>
                <div class="table-responsive">
                <table class="gp-table">
                    <thead><tr><th>Pilihan</th><th>Harga</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($service->prices as $h)
                        <tr class="{{ $h->is_active ? '' : 'opacity-50' }}">
                            <td class="fw-semibold">{{ $h->label() }}</td>
                            <td>Rp {{ number_format($h->harga, 0, ',', '.') }}<span class="text-gp-muted">/{{ $h->satuan }}</span></td>
                            <td>{{ $h->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.layanan.edit', $h) }}" class="btn-pill btn-pill-sm btn-pill-outline">Edit</a>
                                <form method="POST" action="{{ route('admin.layanan.destroy', $h) }}" class="d-inline" onsubmit="return confirm(this.dataset.confirm)" data-confirm="Hapus harga {{ $h->label() }}?">
                                    @csrf @method('DELETE')
                                    <button class="btn-pill btn-pill-sm btn-pill-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-gp-muted text-center py-3">Belum ada harga.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

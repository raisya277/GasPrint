{{-- GasPrint | Bagian Adnan --}}@extends('layouts.admin')

@section('title', 'Produk ATK')
@section('eyebrow', 'Kelola')

@section('actions')
    <a href="{{ route('admin.produk.create') }}" class="btn-pill"><i class="bi bi-plus-lg"></i>Tambah produk</a>
@endsection

@section('content')
<div class="gp-panel">
    <form class="row g-2 mb-3" method="GET">
        <div class="col-md-6"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama produk"></div>
        <div class="col-md-3">
            <select name="stok" class="form-select">
                <option value="">Semua stok</option>
                <option value="menipis" @selected(request('stok') === 'menipis')>Stok menipis (≤ 5)</option>
            </select>
        </div>
        <div class="col-md-3"><button class="btn-pill btn-pill-outline w-100 justify-content-center">Filter</button></div>
    </form>

    <div class="table-responsive">
        <table class="gp-table">
            <thead><tr><th></th><th>Produk</th><th>Harga</th><th>Stok</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($produk as $p)
                <tr>
                    <td style="width:56px">
                        <div class="rounded-3 overflow-hidden" style="width:44px;height:44px;background:linear-gradient(140deg,#e8eef7,#f7e6d6)">
                            @if ($p->foto) <img src="{{ route('atk.foto', $p) }}" alt="" style="width:100%;height:100%;object-fit:cover"> @endif
                        </div>
                    </td>
                    <td class="fw-semibold">{{ $p->nama }}</td>
                    <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td class="{{ $p->stok <= 5 ? 'text-danger fw-semibold' : '' }}">{{ $p->stok }}</td>
                    <td>{{ $p->is_active ? 'Tampil' : 'Disembunyikan' }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.produk.edit', $p) }}" class="btn-pill btn-pill-sm btn-pill-outline">Edit</a>
                        <form method="POST" action="{{ route('admin.produk.destroy', $p) }}" class="d-inline" onsubmit="return confirm(this.dataset.confirm)" data-confirm="Hapus {{ $p->nama }}?">
                            @csrf @method('DELETE')
                            <button class="btn-pill btn-pill-sm btn-pill-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-gp-muted py-4">Belum ada produk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $produk->links() }}</div>
</div>
@endsection

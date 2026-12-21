{{-- GasPrint | Bagian Raisya --}}@extends('layouts.admin')

@section('title', 'Pengguna')
@section('eyebrow', 'Kelola akun')

@section('actions')
    <a href="{{ route('admin.users.create') }}" class="btn-pill"><i class="bi bi-plus-lg"></i>Tambah akun</a>
@endsection

@section('content')
<div class="gp-panel">
    <form class="row g-2 mb-3" method="GET">
        <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau email"></div>
        <div class="col-md-4">
            <select name="role" class="form-select">
                <option value="">Semua role</option>
                @foreach ($roles as $kode => $label)
                    <option value="{{ $kode }}" @selected(request('role') === $kode)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn-pill btn-pill-outline w-100 justify-content-center">Filter</button></div>
    </form>

    <div class="table-responsive">
        <table class="gp-table">
            <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Verifikasi</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($users as $u)
                <tr>
                    <td class="fw-semibold">{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td><span class="gp-badge bg-light border">{{ $u->labelRole() }}</span></td>
                    <td>{!! $u->email_verified_at ? '<i class="bi bi-check-circle-fill text-success"></i>' : '<span class="text-gp-muted">Belum</span>' !!}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.users.edit', $u) }}" class="btn-pill btn-pill-sm btn-pill-outline">Edit</a>
                        @if ($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm(this.dataset.confirm)" data-confirm="Hapus akun {{ $u->name }}?">
                                @csrf @method('DELETE')
                                <button class="btn-pill btn-pill-sm btn-pill-danger">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-gp-muted py-4">Tidak ada akun.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
</div>
@endsection

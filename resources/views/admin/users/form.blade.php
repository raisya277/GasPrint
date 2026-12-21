{{-- GasPrint | Bagian Raisya --}}@extends('layouts.admin')

@section('title', $user->exists ? 'Edit akun' : 'Tambah akun')
@section('eyebrow', 'Pengguna')

@section('content')
<div class="gp-panel" style="max-width: 760px;">
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="row g-3">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div class="col-md-6">
            <label class="form-label" for="name">Nama</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="role">Role</label>
            <select id="role" name="role" class="form-select" @disabled($user->id === auth()->id())>
                @foreach ($roles as $kode => $label)
                    <option value="{{ $kode }}" @selected(old('role', $user->role) === $kode)>{{ $label }}</option>
                @endforeach
            </select>
            @if ($user->id === auth()->id())
                <input type="hidden" name="role" value="admin">
                <div class="form-text">Role akunmu sendiri tidak bisa diubah.</div>
            @endif
        </div>
        <div class="col-md-6">
            <label class="form-label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="phone">No. WhatsApp</label>
            <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="password">Password {{ $user->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
            <input id="password" type="password" name="password" class="form-control" @required(! $user->exists) minlength="8">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="password_confirmation">Ulangi password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control">
        </div>
        <div class="col-12 d-flex gap-2">
            <button class="btn-pill">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="btn-pill btn-pill-outline">Batal</a>
        </div>
    </form>
</div>
@endsection

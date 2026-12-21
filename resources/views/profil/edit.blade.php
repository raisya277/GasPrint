{{-- GasPrint | Bagian Raisya --}}@extends($user->layout())

@section('title', 'Profil')
@section('eyebrow', 'Akun')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="gp-panel">
            <h2 class="gp-h3 mb-3">Data diri</h2>
            <form method="POST" action="{{ route('profil.update') }}" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-6">
                    <label class="form-label" for="name">Nama</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="phone">No. WhatsApp</label>
                    <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    @if (! $user->hasVerifiedEmail())
                        <div class="form-text text-danger">Email belum diverifikasi.
                            <a href="{{ route('verification.notice') }}">Verifikasi sekarang</a>
                        </div>
                    @else
                        <div class="form-text">Mengganti email akan meminta verifikasi ulang.</div>
                    @endif
                </div>
                <div class="col-12">
                    <span class="gp-badge bg-light border me-2">Role: {{ $user->labelRole() }}</span>
                    <button class="btn-pill">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="gp-panel">
            <h2 class="gp-h3 mb-3">Ganti password</h2>
            <form method="POST" action="{{ route('profil.password') }}" class="vstack gap-3">
                @csrf
                @method('PUT')
                <div>
                    <label class="form-label" for="password_lama">Password lama</label>
                    <input id="password_lama" type="password" name="password_lama" class="form-control" required>
                </div>
                <div>
                    <label class="form-label" for="password">Password baru</label>
                    <input id="password" type="password" name="password" class="form-control" required minlength="8">
                </div>
                <div>
                    <label class="form-label" for="password_confirmation">Ulangi password baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div><button class="btn-pill">Ganti password</button></div>
            </form>
        </div>
    </div>
</div>
@endsection

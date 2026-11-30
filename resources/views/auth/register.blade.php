@extends('layouts.publik')

@section('title', 'Daftar')

@section('content')
<section class="container py-5">
    <div class="row g-0 gp-panel p-0 overflow-hidden" style="min-height: 620px;">
        <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-between p-5" style="background: var(--gp-ink); color:#fff;">
            <div class="gp-eyebrow" style="color:rgba(255,255,255,.5)">Akun mahasiswa</div>
            <div>
                <p class="gp-h2 mb-3">Pesan dari mana saja. <span class="gp-fade">Ambil saat sudah siap.</span></p>
                <ul class="list-unstyled gp-small vstack gap-2 mb-0" style="color:rgba(255,255,255,.75)">
                    <li><i class="bi bi-check2 me-2"></i>Harga langsung terhitung</li>
                    <li><i class="bi bi-check2 me-2"></i>Status pesanan bisa dipantau</li>
                    <li><i class="bi bi-check2 me-2"></i>Bayar QRIS atau di tempat</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-7 p-4 p-md-5">
            <h1 class="gp-h1 mb-1">Buat akun <span class="gp-fade">GasPrint.</span></h1>
            <p class="text-gp-muted mb-4">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>

            @if ($errors->any())
                <div class="alert alert-danger rounded-4 border-0">
                    <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label" for="name">Nama lengkap</label>
                    <input id="name" name="name" value="{{ old('name') }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="phone">No. WhatsApp <span class="text-gp-muted">(opsional)</span></label>
                    <input id="phone" name="phone" value="{{ old('phone') }}" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    <div class="form-text">Link verifikasi akan dikirim ke email ini. Kamu baru bisa memesan setelah verifikasi.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" type="password" name="password" class="form-control" required minlength="8">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="password_confirmation">Ulangi password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="col-12">
                    <button class="btn-pill py-2 px-4">Daftar <i class="bi bi-arrow-right"></i></button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@extends('layouts.publik')

@section('title', 'Masuk')

@section('content')
<section class="container py-5">
    <div class="row g-0 gp-panel p-0 overflow-hidden" style="min-height: 560px;">
        <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-end p-5 text-white" style="background: var(--gp-sky);">
            <div class="gp-wordmark mb-2" style="font-size: 6rem;">GasPrint</div>
            <p class="gp-h3 mb-0" style="color:#3a2a20;">Print, jilid, dan ATK<br>tanpa antre chat.</p>
        </div>
        <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center">
            <h1 class="gp-h1 mb-1">Masuk <span class="gp-fade">ke akunmu.</span></h1>
            <p class="text-gp-muted mb-4">Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a></p>

            @if ($errors->any())
                <div class="alert alert-danger rounded-4 border-0">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="vstack gap-3">
                @csrf
                <div>
                    <label class="form-label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div>
                    <label class="form-label" for="password">Password</label>
                    <input id="password" type="password" name="password" class="form-control" required>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="ingat" value="1" id="ingat">
                    <label class="form-check-label gp-small" for="ingat">Ingat saya</label>
                </div>
                <button class="btn-pill justify-content-center py-2">Masuk <i class="bi bi-arrow-right"></i></button>
            </form>
        </div>
    </div>
</section>
@endsection

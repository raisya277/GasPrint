@extends('layouts.publik')

@section('title', 'Verifikasi Email')

@section('content')
<section class="container py-5" style="max-width: 720px;">
    <div class="gp-panel p-4 p-md-5 text-center">
        <div class="display-4 mb-3"><i class="bi bi-envelope-check"></i></div>
        <h1 class="gp-h1 mb-2">Cek email <span class="gp-fade">kamu.</span></h1>
        <p class="text-gp-muted mb-4">
            Kami sudah mengirim link verifikasi ke <strong>{{ auth()->user()->email }}</strong>.
            Klik link tersebut sebelum membuat pesanan. Cek juga folder spam.
        </p>

        @if (session('sukses'))
            <div class="alert alert-success rounded-4 border-0">{{ session('sukses') }}</div>
        @endif

        <div class="d-flex flex-wrap justify-content-center gap-2">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button class="btn-pill">Kirim ulang link</button>
            </form>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-pill btn-pill-outline">Keluar</button>
            </form>
        </div>
    </div>
</section>
@endsection

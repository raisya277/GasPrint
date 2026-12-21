{{-- GasPrint | Bagian Raisya --}}@extends('layouts.rekaman')
@section('title','Buat pesanan')
@push('head')
<link rel="stylesheet" href="/gp/akun.css">
@endpush
@section('content')
<main class="account">
<section class="welcome"><h1>Buat<br><span>pesanan.</span></h1>@include('layouts.printer')</section>
<section class="account-card">
<h2>Akun pelanggan</h2>
<p>Kamu sedang masuk sebagai {{ auth()->user()->labelRole() }}. Untuk membuat pesanan, masuk dengan akun pelanggan.</p>
<form method="post" action="/logout">@csrf
@foreach(['layanan','tarif','jumlah_halaman','print_salinan','jilid_jumlah'] as $key)
@if(request()->filled($key) && is_string(request($key)))<input type="hidden" name="{{ $key }}" value="{{ request($key) }}">@endif
@endforeach
<input type="hidden" name="customer" value="1"><button class="pill primary">Keluar dan masuk sebagai pelanggan</button></form>
<div class="switch"><a href="/dashboard">Kembali ke dashboard</a></div>
</section></main>
@endsection

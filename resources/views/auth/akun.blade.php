{{-- GasPrint | Bagian Raisya --}}@extends('layouts.rekaman')
@push('head')
<link rel="stylesheet" href="/gp/akun.css">
<script defer src="/gp/akun.js"></script>
@endpush
@section('content')
@php
$register = $mode === 'register';
$verify = $mode === 'verify';
@endphp
<main class="account">
<section class="welcome">
<h1>@if($register) Gabung<br><span>GasPrint.</span> @elseif($verify) Satu langkah<br><span>lagi.</span> @else Selamat<br><span>datang.</span> @endif</h1>
<p>{{ $register ? 'Buat akun untuk memesan print, jilid, dan ATK dalam satu tempat.' : ($verify ? 'Verifikasi email kamu untuk mulai memesan.' : 'Masuk untuk membuat pesanan dan melacak proses cetakmu.') }}</p>
@include('layouts.printer')
</section>
<section class="account-card">
@if($verify)
<i class="bi bi-envelope-check verify-icon"></i>
<h2>Verifikasi email</h2>
<p class="notice">Akun kamu terdaftar dengan email <b>{{ auth()->user()->email }}</b>.</p>
@if($previewUrl)
<p class="notice">Di pratinjau ini, gunakan tombol di bawah untuk simulasi verifikasi. Email tidak dikirim ke kotak masuk.</p>
<a class="pill primary" href="{{ $previewUrl }}">Verifikasi email <i class="bi bi-arrow-right"></i></a>
@else
<p class="notice">Buka tautan yang kami kirim ke email kamu. Cek folder spam jika belum terlihat.</p>
@endif
@if(session('sukses'))<p role="status">{{ session('sukses') }}</p>@endif
<div class="switch">
<form action="/email/verifikasi/kirim" method="post">@csrf<button>{{ $previewUrl ? 'Buat tautan baru' : 'Kirim ulang tautan' }}</button></form>
<form action="/logout" method="post">@csrf<button>Keluar</button></form>
</div>
@else
<h2>{{ $register?'Buat akun':'Masuk' }}</h2>
@isset($ringkasan)
<p class="notice" id="pilihan-pesanan"><b>{{ $ringkasan }}</b><br>Masuk sebagai pelanggan untuk melanjutkan pesanan.</p>
@endisset
<form class="credentials" method="post" action="{{ $register?'/register':'/login' }}">
@csrf
@if($register)
<label for="name">Nama lengkap</label>
<div class="field"><i class="bi bi-person"></i><input id="name" name="name" autocomplete="name" placeholder="Nama kamu" required maxlength="100" value="{{ old('name') }}"></div>
@error('name')<p role="alert">{{ $message }}</p>@enderror
@endif
<label for="email">Email</label>
<div class="field"><i class="bi bi-envelope"></i><input id="email" type="email" name="email" autocomplete="email" required maxlength="150" placeholder="nama@email.com" value="{{ old('email') }}"></div>
@error('email')<p role="alert">{{ $message }}</p>@enderror
@if($register)
<label for="phone">Nomor telepon <span>(opsional)</span></label>
<div class="field"><i class="bi bi-telephone"></i><input id="phone" name="phone" type="tel" maxlength="20" autocomplete="tel" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}"></div>
@error('phone')<p role="alert">{{ $message }}</p>@enderror
@endif
@foreach($register ? ['password'=>'Kata sandi','password_confirmation'=>'Konfirmasi kata sandi'] : ['password'=>'Kata sandi'] as $key=>$label)
<label for="{{$key}}">{{$label}}</label>
<div class="field"><i class="bi bi-lock"></i>
<input type="password" name="{{$key}}" id="{{$key}}" required @if($register) minlength="8" @endif autocomplete="{{ $register?'new-password':'current-password' }}" placeholder="{{ $loop->first?($register?'Minimal 8 karakter':'Masukkan kata sandi'):'Ulangi kata sandi' }}">
<button type="button" class="reveal" aria-label="Tampilkan {{ strtolower($label) }}" aria-controls="{{$key}}" aria-pressed="false"><i class="bi bi-eye"></i></button></div>
@endforeach
@error('password')<p role="alert">{{ $message }}</p>@enderror
@if(!$register)
<label class="remember"><input type="checkbox" name="ingat" id="ingat" value="1" @checked(old('ingat'))> Ingat saya</label>
@endif
<button class="pill primary" type="submit">{{ $register?'Daftar':'Masuk' }} <i class="bi bi-arrow-right"></i></button>
</form>
@if($mode === 'login' && app()->environment('local') && config('preview.enabled'))
<details class="demo-login">
<summary>Pilih akun demo</summary>
<div>
@foreach(['customer'=>'Pelanggan','kasir'=>'Kasir','percetakan'=>'Percetakan','admin'=>'Admin'] as $role=>$label)
<button type="button" data-demo="{{ $role }}">{{ $label }}</button>
@endforeach
</div>
</details>
@endif
<div class="switch">{{ $register?'Sudah punya akun?':'Belum punya akun?' }} <a href="{{ $register?'/login':'/register' }}">{{ $register?'Masuk':'Daftar gratis' }}</a></div>
@endif
</section>
</main>
@endsection

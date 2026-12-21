{{-- GasPrint | Bagian Naila --}}@extends('layouts.rekaman')
@section('title','Rincian tarif '.ucfirst($layanan))
@push('head')
<link rel="stylesheet" href="/gp/harga.css?v=2">
@endpush
@section('content')
@php($print = $layanan === 'print')
<main class="wrap pricelist quote">
    <div class="price-intro">
        <div>
            <a href="/layanan#{{ $layanan }}" class="back-link"><i class="bi bi-arrow-left"></i> Kembali ke daftar harga</a>
            <h1>Rincian <span>{{ $layanan }}.</span></h1>
        </div>
    </div>
    @if($harga)
    <form method="get" action="{{ auth()->check() ? '/pesan' : '/login' }}" class="tariffs" id="estimasi">
        @guest<input type="hidden" name="pesan" value="1">@endguest
        <input type="hidden" name="layanan" value="{{ $layanan }}">
        <input type="hidden" name="tarif" value="{{ $harga->id }}">
        <div class="price-heading" data-tilt>
            <h2>{{ $harga->label() }}</h2>
            <img alt="" src="/gp/i{{ $print ? 1 : 2 }}.webp">
        </div>
        <div class="quote-body">
            <p><b>{{ App\Services\HargaService::rupiah($harga->harga) }}</b> per {{ $print ? 'halaman' : 'buku' }}</p>
            <div class="quantities">
                @if($print)
                <label>Jumlah halaman<input type="number" required min="1" max="2000" value="1" name="jumlah_halaman"></label>
                <label>Salinan<input type="number" required min="1" max="100" value="1" name="print_salinan"></label>
                @else
                <label>Jumlah buku<input type="number" required min="1" max="50" value="1" name="jilid_jumlah"></label>
                @endif
            </div>
            @if($harga->isHardcover())<p>Jilid hardcover wajib dibayar dengan QRIS.</p>@endif
            <div class="quote-total">Estimasi biaya <output aria-live="polite">{{ App\Services\HargaService::rupiah($harga->harga) }}</output></div>
            <button class="pill" type="submit">{{ auth()->user()?->isCustomer() ? 'Lanjut buat pesanan' : 'Masuk untuk memesan' }} <i class="bi bi-arrow-right"></i></button>
        </div>
    </form>
    <script>
    const quote=document.querySelector('#estimasi');
    function estimate(){
        let total={{ (int)$harga->harga }};
        for(const field of quote.querySelectorAll('input[type=number]')){
            total*=field.validity.valid ? field.valueAsNumber : NaN;
        }
        quote.querySelector('output').textContent=Number.isFinite(total)?'Rp '+total.toLocaleString('id-ID'):'—';
    }
    quote.addEventListener('invalid',event=>{
        const field=event.target;
        field.setCustomValidity('Isi angka bulat dari '+field.min+' sampai '+field.max+'.');
    },true);
    quote.addEventListener('input',event=>{
        event.target.setCustomValidity('');
        estimate();
    });
    window.addEventListener('pageshow',estimate);
    </script>
    @else
    <p>Tarif ini sudah tidak tersedia. Pilih tarif lain di <a href="/layanan"><u>daftar harga</u></a>.</p>
    @endif
</main>
@endsection

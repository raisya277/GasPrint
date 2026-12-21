{{-- GasPrint | Bagian Naila --}}@extends('layouts.customer')
@section('title','Dashboard pelanggan')
@section('content')
@php
    $nama = Str::of(auth()->user()->name)->explode(' ')->first();
    $penuh = $aktif->count() >= $maksAktif;
@endphp
<section class="hello">
    <div>
        <h1>Halo, {{ $nama }}!<br><span>Mau cetak apa?</span></h1>
        <a href="{{ $penuh ? '#aktif' : route('pesanan.create') }}" class="btn-pill">{{ $penuh?'Lihat pesanan aktif':'Buat pesanan' }} <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="illustration" aria-hidden="true">
        <svg viewBox="0 0 460 260" class="orbit">
            <ellipse cx="230" cy="230" rx="136" ry="11" fill="#335d8e" opacity=".17"/>
            <path fill="#f7eb4f" d="M61 11q3 32 30 34-27 3-30 34-3-31-30-34 27-2 30-34m333 160q1 22 21 24-20 3-21 25-4-22-23-25 19-2 23-24"/>
            <path fill="white" d="M355 0q1 23 21 25-20 2-21 25-3-23-22-25 19-2 22-25M27 150q1 18 15 19-14 2-15 18-2-16-16-18 14-1 16-19"/>
            <path d="M380 81l27-27m-14 44 36-8" stroke="#101d49" stroke-linecap="round" stroke-width="6"/>
        </svg>
        @include('layouts.printer')
    </div>
</section>
@if($penuh)
<div class="alert rounded-4 bg-warning-subtle">Kamu sudah punya {{ $maksAktif }} pesanan aktif. Selesaikan atau batalkan salah satunya sebelum memesan lagi.</div>
@endif
<div class="shortcuts">
    @foreach([['print','printer','Print','Cetak dokumen'],['jilid','journal-bookmark','Jilid','Jilid tugas dan laporan'],['atk','pencil-square','ATK','Beli alat tulis']] as [$slug,$icon,$name,$desc])
    <a href="{{ $penuh ? '#aktif' : route('pesanan.create',['layanan'=>$slug]) }}">
        <i class="bi bi-{{ $icon }}"></i>
        <div>{{ $name }}<small>{{ $desc }}</small></div>
        <i class="bi bi-arrow-up-right"></i>
    </a>
    @endforeach
</div>
<div class="row g-4">
<section class="col-lg-8" id="aktif">
    <div class="gp-panel h-100">
        <div class="section-top">
            <h2>Pesanan aktif <span>{{ $aktif->count() }}/{{ $maksAktif }}</span></h2>
            <a href="/customer/riwayat">Riwayat <i class="bi bi-arrow-right"></i></a>
        </div>
        @forelse($aktif as $o)
        <a class="entry" href="{{ route('customer.pesanan.show',$o->kode) }}">
            <div><b>{{ $o->kode }}</b><small>{{ $o->items_count }} item · {{ $o->created_at->timezone('Asia/Jakarta')->format('d M, H:i') }}</small></div>
            <div class="text-end"><b>{{ App\Services\HargaService::rupiah($o->totalBerlaku()) }}</b><small class="status">{{ $o->status->label() }}</small></div>
            <i class="bi bi-chevron-right"></i>
        </a>
        @empty
        <div class="blank"><i class="bi bi-inbox"></i><b>Belum ada pesanan aktif</b><a href="/pesan">Mulai pesan <i class="bi bi-arrow-right"></i></a></div>
        @endforelse
        @if($jumlahSelesai)<a href="/customer/riwayat?status=selesai" class="history-link">{{ $jumlahSelesai }} pesanan selesai <i class="bi bi-arrow-right"></i></a>@endif
    </div>
</section>
<section class="col-lg-4" id="notifikasi" tabindex="-1">
    <div class="gp-panel h-100">
        <div class="section-top"><h2>Notifikasi</h2>
        @if($notifikasi->isNotEmpty())
            <form method="POST" action="{{ route('customer.notifikasi.baca') }}">@csrf<button>Tandai dibaca</button></form>
        @endif
        </div>
        @forelse ($notifikasi as $n)
            <a class="notification" href="{{ route('customer.pesanan.show',$n->data['kode']) }}">{{ $n->data['pesan'] }}<small>{{ $n->created_at->locale('id')->diffForHumans() }}</small></a>
        @empty
            <div class="blank"><i class="bi bi-bell"></i><b>Belum ada kabar baru</b><small>Status pesanan akan muncul di sini.</small></div>
        @endforelse
    </div>
</section>
</div>
@endsection
@push('scripts')
<script>
(()=>{
 let loading=false;
 async function update(){
  if(loading||document.hidden)return;
  loading=true;
  try{
   const response=await fetch('/customer',{cache:'no-store'});
   if(response.redirected||[401,403].includes(response.status)){location.replace('/dashboard');return}
   if(!response.ok)return;
   const next=new DOMParser().parseFromString(await response.text(),'text/html');
   for(const selector of ['#aktif','#notifikasi','a[aria-label="Notifikasi"]','.hello a']){
    const current=document.querySelector(selector), fresh=next.querySelector(selector);
    if(current&&fresh&&!current.contains(document.activeElement)&&current.outerHTML!==fresh.outerHTML)current.replaceWith(fresh);
   }
  }finally{loading=false}
 }
 setInterval(update,15000);
 window.addEventListener('focus',update);
})();
</script>
@endpush

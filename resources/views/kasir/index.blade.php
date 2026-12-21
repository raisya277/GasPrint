{{-- GasPrint | Bagian Adnan --}}@extends('layouts.kasir')
@section('title','Dashboard kasir')
@section('content')
<section class="cashhero">
<div><div class="gp-eyebrow">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</div>
<h1 class="gp-h1">Dashboard <span class="gp-fade">kasir.</span></h1></div>
<svg viewBox="0 0 340 166" aria-hidden="true" class="register">
<ellipse fill="#101d49" opacity=".13" cx="175" cy="151" rx="123" ry="10"/>
<g transform="rotate(-5 170 82)">
<path d="M77 94l26-63h139l23 63z" fill="#294877"/>
<rect x="62" y="94" width="214" height="50" rx="10" fill="#101D49"/>
<path d="M104 40h129q7 0 10 7l31 49q4 7-6 7H70q-12 0-5-9l31-48q2-6 8-6" fill="#F7EB4F"/>
<path d="M103 56h53m-60 13h53M88 82h53" stroke="#101D49" stroke-width="6" stroke-linecap="round"/>
<path d="M177 55h59m-49 22h48" stroke="#101D49" stroke-width="8" stroke-linecap="round"/>
<path d="M181 55l-5-46 7 4 7-5 9 5 7-5 8 5 9-5 7 47" fill="#fff"/>
<path d="M185 25h32m-31 8h25m-23 8h30" stroke="#82b0db" stroke-width="3"/>
<rect x="82" y="113" width="175" height="21" fill="#365a89" rx="5"/>
<rect x="143" y="119" width="53" height="7" fill="#fff" rx="3"/>
</g><path d="M53 25q2 20 20 22-18 2-20 22-2-20-20-22 18-2 20-22M298 90q1 17 16 18-15 1-16 18-2-17-16-18 14-1 16-18" fill="#fff"/>
<path d="M273 39l18-21m-11 33 27-7" stroke="#101D49" stroke-width="5" stroke-linecap="round"/>
</svg>
</section>
<div id="metrics">
@foreach(array_slice($groups,0,4) as $key=>[$label,$icon])
<a class="metric {{ $key===$tab?'selected':'' }}" href="/kasir?tab={{$key}}" data-tab="{{$key}}">
<i class="bi bi-{{$icon}}"></i><strong>{{ $totals[$key] }}</strong><span>{{ $label }}</span><i class="bi bi-arrow-up-right"></i></a>
@endforeach
</div>
<section class="gp-panel desk">
<div class="tools">
<form method="get" class="searchbox"><i class="bi bi-search"></i>
<input type="hidden" name="tab" value="semua">
<input type="search" maxlength="100" name="q" value="{{ $q }}" placeholder="Cari kode atau nama" aria-label="Cari kode atau nama">
<button class="btn-pill">Cari</button></form>
<div class="filters">
<select name="tab" class="form-select" aria-label="Filter pesanan" id="filter">
@foreach(['aktif','semua','masuk','qris','tunai','proses','ambil','riwayat'] as $key)
<option value="{{$key}}" @selected($tab===$key)>{{ $groups[$key][0] }}</option>
@endforeach
</select>
<button class="refresh" title="Perbarui pesanan" aria-label="Perbarui pesanan"><i class="bi bi-arrow-clockwise"></i></button>
</div>
</div>
<div id="queue" aria-live="polite">
<div class="section-top"><h2>{{ $groups[$tab][0] }} <span>{{ $orders->total() }}</span></h2>
@if($q!=='')<a href="/kasir">Hapus pencarian ×</a>@else<small id="lastCheck">Diperbarui {{now('Asia/Jakarta')->format('H:i:s')}} WIB</small>@endif
</div>
@forelse($orders as $o)
<a href="{{route('kasir.show',$o->kode)}}" class="order-row" data-code="{{$o->kode}}">
<div><b>{{ $o->kode }}</b><small>{{ $o->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M · H:i') }}</small></div>
<div><b>{{ $o->user?->name ?? 'Pelanggan' }}</b><small>{{ $o->items->pluck('tipe')->unique()->map(fn($t)=>$t==='atk'?'ATK':ucfirst($t))->join(' + ') }}</small></div>
<div><b>{{ App\Services\HargaService::rupiah($o->totalBerlaku()) }}</b><small>{{ strtoupper($o->metode_bayar ?? 'Belum dipilih') }}</small></div>
<div><span class="state {{ $o->status->value }}">{{ $o->status->label() }}</span></div>
<span class="open-order">{{ match($o->status->value){'menunggu_verifikasi'=>'Verifikasi','menunggu_kedatangan'=>'Terima tunai','siap_diambil'=>'Serahkan',default=>'Detail'} }} <i class="bi bi-arrow-right"></i></span>
</a>
@empty
<div class="blank"><i class="bi bi-{{ $groups[$tab][1] }}"></i><b>{{ $q!==''?'Pesanan tidak ditemukan':'Belum ada pesanan di sini' }}</b>
@if($tab!=='aktif'||$q!=='')<a href="/kasir">Lihat pesanan aktif →</a>@else<small>Pesanan baru muncul otomatis setiap 15 detik.</small>@endif</div>
@endforelse
@if($orders->hasPages())<div class="mt-3">{{ $orders->links() }}</div>@endif
</div>
</section>
@endsection

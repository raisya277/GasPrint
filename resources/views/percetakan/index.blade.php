@extends('layouts.staf')

@section('title', 'Antrean Percetakan')
@section('eyebrow', 'Kerjakan dari atas ke bawah')

@php
    $judulTab = ['baru' => 'Baru (lunas)', 'diproses' => 'Sedang dikerjakan', 'siap' => 'Siap diambil'];
    $q = fn ($ubah) => array_merge(request()->only(['tab', 'metode', 'layanan']), $ubah);
@endphp

@section('content')
<ul class="nav nav-pills gap-2 mb-3">
    @foreach ($judulTab as $kunci => $judul)
        <li class="nav-item">
            <a href="{{ route('percetakan.index', $q(['tab' => $kunci])) }}" class="btn-pill btn-pill-sm {{ $tab === $kunci ? '' : 'btn-pill-outline' }}">
                {{ $judul }} <span class="badge rounded-pill text-bg-light">{{ $hitung[$kunci] }}</span>
            </a>
        </li>
    @endforeach
</ul>

<form method="GET" class="d-flex flex-wrap gap-2 mb-4">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <select name="metode" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
        <option value="">Semua metode</option>
        <option value="tunai" @selected($metode === 'tunai')>Bayar di tempat (pelanggan menunggu)</option>
        <option value="qris" @selected($metode === 'qris')>QRIS</option>
    </select>
    <select name="layanan" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
        <option value="">Semua layanan</option>
        <option value="print" @selected($layanan === 'print')>Print</option>
        <option value="jilid" @selected($layanan === 'jilid')>Jilid</option>
        <option value="atk" @selected($layanan === 'atk')>ATK</option>
    </select>
</form>

<div class="vstack gap-3">
    @forelse ($orders as $o)
        <a href="{{ route('percetakan.show', $o->kode) }}" class="gp-panel text-decoration-none d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-semibold fs-5">{{ $o->kode }}</span>
                    @if ($o->metode_bayar === 'tunai')
                        <span class="gp-badge" style="background:var(--gp-accent);color:#fff">Pelanggan menunggu</span>
                    @endif
                    @if ($o->perlu_cek_harga)
                        <span class="gp-badge text-bg-warning">Cek harga</span>
                    @endif
                    @if ($o->dokumen_fisik)
                        <span class="gp-badge bg-light border">Dokumen fisik</span>
                    @endif
                </div>
                <div class="gp-small text-gp-muted mt-1">
                    @foreach ($o->items as $item)
                        <i class="bi {{ $item->ikon() }}"></i> {{ $item->deskripsi }}@if (! $loop->last) &nbsp;·&nbsp; @endif
                    @endforeach
                </div>
            </div>
            <div class="text-end gp-small text-gp-muted">
                {{ strtoupper($o->metode_bayar ?? '-') }}<br>{{ $o->updated_at->diffForHumans() }}
            </div>
        </a>
    @empty
        <div class="gp-panel text-center text-gp-muted py-5">Antrean kosong.</div>
    @endforelse
</div>
@endsection

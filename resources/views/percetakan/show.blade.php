@extends('layouts.staf')

@use('App\Enums\StatusPesanan')

@section('title', 'Pesanan '.$order->kode)
@section('eyebrow', 'Percetakan')

@section('actions')
    <a href="{{ route('percetakan.index') }}" class="btn-pill btn-pill-outline"><i class="bi bi-arrow-left"></i>Antrean</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-7 vstack gap-4">
        <div class="gp-panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="gp-h3 mb-0">Yang harus dikerjakan</h2>
                <span class="gp-badge text-bg-{{ $order->status->warna() }}">{{ $order->status->label() }}</span>
            </div>
            <table class="gp-table">
                <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td style="width:36px"><i class="bi {{ $item->ikon() }} fs-5"></i></td>
                        <td>
                            <div class="fw-semibold">{{ $item->deskripsi }}</div>
                            @if ($item->warna_cover) <div class="gp-small text-gp-muted">Cover: {{ $item->warna_cover }}</div> @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @if ($order->catatan)
                <div class="alert rounded-4 border-0 mt-3 mb-0" style="background:#f2f2ef; white-space:pre-line">{{ $order->catatan }}</div>
            @endif
        </div>

        <div class="gp-panel">
            <h2 class="gp-h3">Dokumen</h2>
            @forelse ($order->files as $f)
                <div class="d-flex justify-content-between align-items-center gap-3 py-2">
                    <div class="d-flex align-items-center gap-2"><i class="bi bi-file-earmark-arrow-down fs-4"></i>
                        <div><div class="fw-semibold text-break">{{ $f->nama_asli }}</div><div class="gp-small text-gp-muted">{{ $f->ukuranTerbaca() }}</div></div>
                    </div>
                    <a href="{{ route('percetakan.unduh', $f) }}" class="btn-pill btn-pill-sm">Unduh</a>
                </div>
            @empty
                <p class="gp-small text-gp-muted mb-0">{{ $order->dokumen_fisik ? 'Dokumen fisik dibawa pelanggan ke toko.' : 'Tidak ada dokumen (hanya ATK).' }}</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-5 vstack gap-4">
        <div class="gp-panel" style="background:var(--gp-ink);color:#fff;border-color:var(--gp-ink)">
            <h2 class="gp-h3">Ubah status</h2>
            @if ($order->status === StatusPesanan::Lunas)
                <form method="POST" action="{{ route('percetakan.status', $order->kode) }}">@csrf
                    <input type="hidden" name="status" value="diproses">
                    <button class="btn-pill btn-pill-light w-100 justify-content-center"><i class="bi bi-play-fill"></i>Mulai kerjakan</button>
                </form>
            @elseif ($order->status === StatusPesanan::Diproses)
                <form method="POST" action="{{ route('percetakan.status', $order->kode) }}">@csrf
                    <input type="hidden" name="status" value="siap_diambil">
                    <button class="btn-pill btn-pill-light w-100 justify-content-center"><i class="bi bi-check2-all"></i>Selesai, siap diambil</button>
                </form>
                <p class="gp-small mt-2 mb-0" style="color:rgba(255,255,255,.6)">Serahkan barang ke kasir. Pelanggan otomatis mendapat notifikasi.</p>
            @else
                <p class="gp-small mb-0" style="color:rgba(255,255,255,.7)">Tidak ada aksi untuk status {{ $order->status->label() }}.</p>
            @endif
        </div>

        <div class="gp-panel">
            <h2 class="gp-h3">Harga akhir</h2>
            <p class="gp-small text-gp-muted">Isi bila jumlah halaman asli berbeda atau dokumen fisik sudah diterima. Total awal: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>.</p>
            <form method="POST" action="{{ route('percetakan.harga', $order->kode) }}" class="vstack gap-2">
                @csrf
                <div class="input-group">
                    <span class="input-group-text rounded-start-4">Rp</span>
                    <input type="number" min="0" name="total_akhir" value="{{ old('total_akhir', $order->total_akhir ?? $order->total) }}" class="form-control" required>
                </div>
                <input name="alasan" class="form-control" placeholder="Alasan, mis. ternyata 52 halaman" maxlength="200">
                <button class="btn-pill btn-pill-outline justify-content-center">Simpan harga akhir</button>
            </form>
        </div>

        <div class="gp-panel">
            <h2 class="gp-h3">Pelanggan</h2>
            <p class="mb-0">{{ $order->user?->name }}<br><span class="gp-small text-gp-muted">{{ $order->user?->phone ?? $order->user?->email }}</span></p>
        </div>
    </div>
</div>
@endsection

@extends('layouts.customer')

@section('title', 'Riwayat pesanan')
@section('eyebrow', 'Semua pesanan')

@section('content')
<div class="gp-panel">
    <div class="table-responsive">
        <table class="gp-table">
            <thead><tr><th>Kode</th><th>Tanggal</th><th>Item</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($orders as $o)
                <tr>
                    <td class="fw-semibold">{{ $o->kode }}</td>
                    <td>{{ $o->created_at->translatedFormat('d M Y') }}</td>
                    <td>{{ $o->items_count }}</td>
                    <td>Rp {{ number_format($o->totalBerlaku(), 0, ',', '.') }}</td>
                    <td><span class="gp-badge text-bg-{{ $o->status->warna() }}">{{ $o->status->label() }}</span></td>
                    <td class="text-end"><a href="{{ route('customer.pesanan.show', $o->kode) }}" class="btn-pill btn-pill-sm btn-pill-outline">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-gp-muted py-4">Belum ada pesanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
</div>
@endsection

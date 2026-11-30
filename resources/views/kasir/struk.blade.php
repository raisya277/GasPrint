<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk {{ $order->kode }} · GasPrint</title>
    <style>
        body { font-family: "Courier New", monospace; font-size: 13px; width: 300px; margin: 20px auto; color: #000; }
        h1 { font-size: 20px; text-align: center; margin: 0; letter-spacing: -1px; }
        .tengah { text-align: center; }
        .baris { display: flex; justify-content: space-between; gap: 8px; }
        hr { border: 0; border-top: 1px dashed #000; margin: 8px 0; }
        .tebal { font-weight: bold; }
        button { margin-top: 16px; width: 100%; padding: 8px; }
        @media print { button { display: none; } body { margin: 0; } }
    </style>
</head>
<body onload="window.print()">
    <h1>GasPrint.</h1>
    <div class="tengah">Print · Jilid · ATK</div>
    <hr>
    <div class="baris"><span>Kode</span><span class="tebal">{{ $order->kode }}</span></div>
    <div class="baris"><span>Pelanggan</span><span>{{ $order->user?->name }}</span></div>
    <div class="baris"><span>Tanggal</span><span>{{ now()->format('d/m/Y H:i') }}</span></div>
    <div class="baris"><span>Kasir</span><span>{{ auth()->user()->name }}</span></div>
    <hr>
    @foreach ($order->items as $item)
        <div>{{ $item->deskripsi }}</div>
        <div class="baris"><span></span><span>{{ number_format($item->subtotal, 0, ',', '.') }}</span></div>
    @endforeach
    <hr>
    <div class="baris tebal"><span>TOTAL</span><span>Rp {{ number_format($order->totalBerlaku(), 0, ',', '.') }}</span></div>
    @foreach ($payments as $p)
        <div class="baris"><span>Bayar {{ strtoupper($p->metode) }}</span><span>{{ number_format($p->jumlah, 0, ',', '.') }}</span></div>
    @endforeach
    <hr>
    <div class="tengah">Terima kasih!<br>Simpan struk ini sebagai bukti.</div>
    <button onclick="window.print()">Cetak ulang</button>
</body>
</html>

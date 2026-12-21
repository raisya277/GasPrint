{{-- GasPrint | Bagian Adnan --}}<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Struk {{ $order->kode }} · GasPrint</title>
    <style>
        body { font-family: "Courier New", monospace; font-size: 13px; width: 300px; margin: 20px auto; color: #000; }
        h1 { font-size: 20px; text-align: center; margin: 0; letter-spacing: -1px; }
        .tengah { text-align: center; }
        .baris { display: flex; justify-content: space-between; gap: 8px; }
        hr { border: 0; border-top: 1px dashed #000; margin: 8px 0; }
        .tebal { font-weight: bold; }
        button { margin-top: 16px; width: 100%; padding: 8px; }
        @media print { button,a { display: none; } body { margin: 0; } }
    @media screen {html{background:linear-gradient(140deg,#82b0db,#d3ebff);min-height:100%}body{max-width:79%;background:white;padding:6% 4%;box-shadow:0 12px 36px #101d4920;color:#101d49;border-radius:18px}button{border:none;border-radius:30px;font-weight:bold;padding:13px;background:#f7eb4f;color:#101d49;cursor:pointer}a{color:inherit}}
    </style>
</head>
<body>
    <h1>GasPrint.</h1>
    <div class="tengah">Print · Jilid · ATK</div>
    <hr>
    <div class="baris"><span>Kode</span><span class="tebal">{{ $order->kode }}</span></div>
    <div class="baris"><span>Pelanggan</span><span>{{ $order->user?->name }}</span></div>
    <div class="baris"><span>Tanggal</span><span>{{ ($payments->last()?->diverifikasi_at ?? $order->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</span></div>
    <div class="baris"><span>Kasir</span><span>{{ $payments->last()?->verifikator?->name ?? 'GasPrint' }}</span></div>
    <hr>
    @foreach ($order->items as $item)
        <div>{{ $item->deskripsi }}</div>
        <div class="baris"><span></span><span>{{ number_format($item->subtotal, 0, ',', '.') }}</span></div>
    @endforeach
    <hr>
    <div class="baris tebal"><span>TOTAL</span><span>Rp {{ number_format($order->totalBerlaku(), 0, ',', '.') }}</span></div>
    @foreach ($payments as $p)
        <div class="baris"><span>{{ $p->metode==='refund'?'Kembali':'Bayar '.strtoupper($p->metode) }}</span><span>{{ number_format($p->metode==='refund'?-$p->jumlah:$p->jumlah, 0, ',', '.') }}</span></div>
        @if($p->catatan)<div>{{ $p->catatan }}</div>@endif
    @endforeach
    <hr>
    <div class="tengah">Terima kasih!<br>Simpan struk ini sebagai bukti.</div>
    <button onclick="window.print()">Cetak struk</button><p class="tengah"><a href="/kasir">Kembali ke dashboard</a></p>
</body>
</html>

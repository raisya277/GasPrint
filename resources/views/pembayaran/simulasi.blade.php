{{-- GasPrint | Bagian Adnan --}}
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>GasPrint · Simulasi QRIS</title>
<link rel="stylesheet" href="/gp/font.css">
<style>
*{box-sizing:border-box}
body{margin:0;display:grid;place-items:center;min-height:100svh;padding:18px;background:linear-gradient(165deg,#82B0DB,#b6d9f6 48%,#eff7ff);font:500 13px/1.5 'Plus Jakarta Sans',sans-serif;color:#101d49}
main{width:min(410px,100%);background:white;text-align:center;padding:28px;border-radius:22px;box-shadow:0 16px 44px #101d490d}
b{font-size:11px;letter-spacing:.14em;text-transform:uppercase}
h1{font-size:23px;letter-spacing:-.04em;margin:8px 0}
strong{font-size:clamp(23px,8vw,40px);letter-spacing:-.045em}
dl{text-align:left;margin:20px 0}dl div{display:flex;justify-content:space-between;border-top:1px solid #dbe6f2;padding:10px 0}dd{font-weight:800;margin:0}
#mark{margin:0 auto 14px;border-radius:50%;background:#f7eb4f;width:48px;font-size:30px;font-weight:800;line-height:48px}
button,a{display:block;font:inherit;font-weight:800;padding:14px;cursor:pointer;border:none;border-radius:40px;background:#101d49;color:white;width:100%;text-decoration:none;margin-top:10px}
button:hover,a:hover{background:#f7eb4f;color:#101d49}p{color:#516689}[hidden]{display:none}
</style>
</head>
<body>
<main id="sim" data-waktu="{{ $waktu }}" data-kode="{{ $kode }}" data-nominal="{{ $nominal }}">
<div id="mark">→</div><b>GasPrint · Simulasi QRIS</b>
<h1>Konfirmasi pembayaran</h1><strong>{{ $nominal }}</strong>
<dl>
<div><dt>Merchant</dt><dd>GasPrint</dd></div>
<div><dt>Kode pesanan</dt><dd>{{ $kode }}</dd></div>
<div><dt>Metode</dt><dd>QRIS Simulasi</dd></div>
</dl>
<p role="status">Hanya simulasi. Tidak ada uang yang ditransfer.</p>
<button id="confirm">Bayar sekarang (simulasi)</button>
<a hidden id="download">Unduh bukti pembayaran</a>
<button id="back" style="background:#e6f2ff;color:#101d49">Kembali</button>
</main>
<script src="/gp/simulasi-qr.js"></script>
</body></html>

{{-- GasPrint | Bagian Adnan --}}
@php
    $qrUrl = \App\Http\Controllers\SimulasiQrController::tautan($order);
@endphp
<div class="rounded-4 border py-2 px-1">
    <a id="qrLink" href="{{ $qrUrl }}" target="_blank" rel="noopener noreferrer"
       class="d-block mx-auto" style="max-width:204px" aria-label="Pindai atau buka simulasi QR"></a>
    <div class="gp-small text-gp-muted">Pindai QR · 30 menit</div>
    <a class="gp-small fw-bold" href="{{ $qrUrl }}" target="_blank" rel="noopener noreferrer">Simulasikan pembayaran</a>
    <div id="qrInfo" class="gp-small" role="status"></div>
</div>
@push('scripts')
<script src="/gp/qr-generator.js"></script>
<script src="/gp/simulasi-qr.js"></script>
@endpush

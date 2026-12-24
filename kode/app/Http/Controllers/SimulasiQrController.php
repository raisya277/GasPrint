<?php
// GasPrint | Bagian Adnan
namespace App\Http\Controllers;

use App\Enums\StatusPesanan;
use App\Models\Order;
use App\Models\Payment;
use App\Services\KedaluwarsaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;

class SimulasiQrController extends Controller
{
    // Bukti lama tidak berlaku lagi setelah penolakan atau perubahan nominal.
    private static function versi(Order $order): string
    {
        $last = Payment::where('order_id', $order->id)->max('id');
        return hash('sha256', implode('|', [
            $order->id, $order->kode, $order->user_id, $order->total,
            $order->updated_at->timestamp, $last,
        ]));
    }

    public static function tautan(Order $order): string
    {
        return URL::temporarySignedRoute('simulasi.qr', now()->addMinutes(30), [
            'order' => $order->kode, 'v' => substr(self::versi($order), 0, 16),
        ]);
    }

    public function __invoke(Request $request, Order $order)
    {
        abort_unless(app()->environment('local') && config('preview.enabled'), 404);
        $versi = self::versi($order);
        abort_unless($order->metode_bayar === 'qris'
            && in_array($order->status, [StatusPesanan::MenungguPembayaran, StatusPesanan::Ditolak], true)
            && $order->updated_at->gte(now()->subHours(KedaluwarsaService::BATAS_JAM_QRIS))
            && $request->query('v') === substr($versi, 0, 16), 410, 'Buka kembali pembayaran untuk QR terbaru.');

        // QR hanya menyimpan waktu simulasi. Pengiriman bukti tetap melalui akun pemilik.
        $key = 'gp-qr:'.$versi;
        $cache = Cache::store('file');
        if ($request->isMethod('post')) {
            $cache->add($key, now('Asia/Jakarta')->format('d/m/Y H:i:s').' WIB', now()->addMinutes(30));
        }
        $data = ['kode' => $order->kode, 'nominal' => 'Rp '.number_format($order->total, 0, ',', '.'), 'waktu' => $cache->get($key)];
        $headers = ['Cache-Control' => 'private, no-store', 'Referrer-Policy' => 'no-referrer'];
        return $request->expectsJson() || $request->isMethod('post')
            ? response()->json($data, 200, $headers)
            : response()->view('pembayaran.simulasi', $data, 200, $headers);
    }
}

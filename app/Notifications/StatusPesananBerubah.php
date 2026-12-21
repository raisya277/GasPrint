<?php
// GasPrint | Bagian Raisya


namespace App\Notifications;

use App\Enums\StatusPesanan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Notifikasi web (disimpan di tabel notifications).
 * Dikirim otomatis oleh OrderObserver setiap status pesanan berubah.
 * Ditampilkan di dashboard customer oleh Naila lewat $user->unreadNotifications.
 */
class StatusPesananBerubah extends Notification
{
    use Queueable;

    public function __construct(
        public string $kode,
        public StatusPesanan $status,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'kode' => $this->kode,
            'status' => $this->status->value,
            'label' => $this->status->label(),
            'pesan' => $this->pesan(),
        ];
    }

    private function pesan(): string
    {
        return match ($this->status) {
            StatusPesanan::MenungguPembayaran => "Pesanan {$this->kode} menunggu pembayaran.",
            StatusPesanan::MenungguVerifikasi => "Bukti bayar pesanan {$this->kode} sedang dicek kasir.",
            StatusPesanan::Ditolak => "Bukti bayar pesanan {$this->kode} ditolak. Silakan upload ulang.",
            StatusPesanan::MenungguKedatangan => "Pesanan {$this->kode} dikerjakan saat kamu datang dan membayar di kasir.",
            StatusPesanan::Lunas => "Pembayaran pesanan {$this->kode} diterima. Pesanan masuk antrean.",
            StatusPesanan::Diproses => "Pesanan {$this->kode} sedang dikerjakan.",
            StatusPesanan::SiapDiambil => "Pesanan {$this->kode} siap diambil. Tunjukkan kode ini ke kasir.",
            StatusPesanan::Selesai => "Pesanan {$this->kode} selesai. Terima kasih!",
            StatusPesanan::Dibatalkan => "Pesanan {$this->kode} dibatalkan.",
        };
    }
}

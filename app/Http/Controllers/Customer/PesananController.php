<?php
// GasPrint | Bagian Naila


namespace App\Http\Controllers\Customer;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ServicePrice;
use App\Services\HargaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Membuat, melihat, dan membatalkan pesanan. Pemilik: Naila.
 * Setelah pesanan dibuat, pelanggan diarahkan ke halaman pembayaran milik Adnan (route: pembayaran.show).
 */
class PesananController extends Controller
{
    public const MAKS_AKTIF = 3;

    public function create(Request $request): View
    {
        $produk = Schema::hasTable('products')
            ? DB::table('products')->where('is_active', true)->where('stok', '>', 0)->orderBy('nama')->get()
            : collect();

        return view('customer.pesanan.create', [
            'namaLayanan' => DB::table('services')->pluck('nama','slug'),
            'hargaPrint' => ServicePrice::untuk('print')->get(),
            'hargaJilid' => ServicePrice::untuk('jilid')->get(),
            'produk' => $produk,
            'jumlahAktif' => Order::where('user_id', $request->user()->id)->aktif()->count(),
            'maksAktif' => self::MAKS_AKTIF,
        ]);
    }

    public function store(Request $request, HargaService $harga): RedirectResponse
    {
        $user = $request->user();

        if (Order::where('user_id', $user->id)->aktif()->count() >= self::MAKS_AKTIF) {
            return back()->withInput()->with('gagal', 'Kamu sudah punya '.self::MAKS_AKTIF.' pesanan aktif. Selesaikan atau batalkan dulu salah satunya.');
        }

        $data = $request->validate([
            'sumber' => ['nullable', 'in:upload,fisik'],
            'file' => ['nullable', 'file', 'mimes:pdf,docx,jpg,jpeg,png', 'max:20480'],
            'jumlah_halaman' => ['nullable', 'integer', 'min:1', 'max:2000'],
            'print_harga_id' => ['nullable', 'integer'],
            'print_salinan' => ['nullable', 'integer', 'min:1', 'max:100'],
            'jilid_harga_id' => ['nullable', 'integer'],
            'jilid_jumlah' => ['nullable', 'integer', 'min:1', 'max:50'],
            'jilid_warna_cover' => ['nullable', 'string', 'max:30'],
            'atk' => ['nullable', 'array'],
            'atk.*' => ['nullable', 'integer', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'setuju' => ['accepted'],
        ], [
            'file.max' => 'Ukuran file maksimal 20 MB.',
            'file.mimes' => 'File harus PDF, DOCX, JPG, atau PNG.',
            'setuju.accepted' => 'Centang konfirmasi pesanan terlebih dahulu.',
        ]);

        $pakaiPrint = $request->boolean('pakai_print');
        $pakaiJilid = $request->boolean('pakai_jilid');
        $atk = collect($data['atk'] ?? [])->map(fn ($q) => (int) $q)->filter(fn ($q) => $q > 0);

        if (! $pakaiPrint && ! $pakaiJilid && $atk->isEmpty()) {
            throw ValidationException::withMessages(['layanan' => 'Pilih minimal satu: print, jilid, atau ATK.']);
        }

        $butuhDokumen = $pakaiPrint || $pakaiJilid;
        $fisik = $butuhDokumen && ($data['sumber'] ?? null) === 'fisik';
        $halaman = (int) ($data['jumlah_halaman'] ?? 0);

        if ($butuhDokumen) {
            if (empty($data['sumber'])) {
                throw ValidationException::withMessages(['sumber' => 'Pilih upload file atau bawa dokumen fisik.']);
            }
            if ($data['sumber'] === 'upload' && ! $request->hasFile('file')) {
                throw ValidationException::withMessages(['file' => 'Upload dokumen yang akan dicetak/dijilid.']);
            }
            if ($halaman < 1) {
                throw ValidationException::withMessages(['jumlah_halaman' => 'Isi jumlah halaman dokumen.']);
            }
        }

        $hargaPrint = $pakaiPrint ? ServicePrice::untuk('print')->whereKey($data['print_harga_id'] ?? 0)->first() : null;
        $hargaJilid = $pakaiJilid ? ServicePrice::untuk('jilid')->whereKey($data['jilid_harga_id'] ?? 0)->first() : null;

        if ($pakaiPrint && ! $hargaPrint) {
            throw ValidationException::withMessages(['print_harga_id' => 'Pilih ukuran dan warna print.']);
        }
        if ($pakaiJilid && ! $hargaJilid) {
            throw ValidationException::withMessages(['jilid_harga_id' => 'Pilih jenis jilid.']);
        }

        // Produk ATK hanya DIBACA dari tabel products milik Adnan.
        $produk = collect();
        if ($atk->isNotEmpty()) {
            if (! Schema::hasTable('products')) {
                throw ValidationException::withMessages(['atk' => 'Katalog ATK belum tersedia.']);
            }
            $produk = DB::table('products')->whereIn('id', $atk->keys())->where('is_active', true)->get()->keyBy('id');
            foreach ($atk as $id => $qty) {
                $p = $produk->get($id);
                if (! $p) {
                    throw ValidationException::withMessages(['atk' => 'Ada produk ATK yang sudah tidak tersedia.']);
                }
                if ($p->stok < $qty) {
                    throw ValidationException::withMessages(['atk' => "Stok {$p->nama} tinggal {$p->stok}."]);
                }
            }
        }

        $order = DB::transaction(function () use ($request, $user, $data, $harga, $pakaiPrint, $pakaiJilid, $hargaPrint, $hargaJilid, $atk, $produk, $fisik, $halaman) {
            $order = Order::create([
                'user_id' => $user->id,
                'status' => StatusPesanan::MenungguPembayaran,
                'dokumen_fisik' => $fisik,
                'perlu_cek_harga' => $fisik,
                'catatan' => $data['catatan'] ?? null,
            ]);
            $order->kode = Order::buatKode($order->id);

            $total = 0;

            if ($pakaiPrint) {
                $salinan = (int) ($data['print_salinan'] ?? 1);
                $duaSisi = $request->boolean('print_dua_sisi');
                $subtotal = $harga->print($hargaPrint, $halaman, $salinan);
                $order->items()->create([
                    'tipe' => 'print',
                    'service_price_id' => $hargaPrint->id,
                    'deskripsi' => 'Print '.$hargaPrint->label().' · '.$halaman.' hlm × '.$salinan.' salinan'.($duaSisi ? ' · bolak-balik' : ''),
                    'jumlah_halaman' => $halaman,
                    'jumlah' => $salinan,
                    'dua_sisi' => $duaSisi,
                    'harga_satuan' => $hargaPrint->harga,
                    'subtotal' => $subtotal,
                ]);
                $total += $subtotal;
            }

            if ($pakaiJilid) {
                $jumlah = (int) ($data['jilid_jumlah'] ?? 1);
                $cover = $data['jilid_warna_cover'] ?? null;
                $subtotal = $harga->jilid($hargaJilid, $jumlah);
                $order->items()->create([
                    'tipe' => 'jilid',
                    'service_price_id' => $hargaJilid->id,
                    'deskripsi' => 'Jilid '.$hargaJilid->label().' · '.$jumlah.' buku'.($cover ? ' · cover '.$cover : ''),
                    'jumlah_halaman' => $halaman,
                    'jumlah' => $jumlah,
                    'warna_cover' => $cover,
                    'harga_satuan' => $hargaJilid->harga,
                    'subtotal' => $subtotal,
                ]);
                $total += $subtotal;
            }

            foreach ($atk as $id => $qty) {
                $p = $produk->get($id);
                $subtotal = $harga->atk((int) $p->harga, $qty);
                $order->items()->create([
                    'tipe' => 'atk',
                    'product_id' => $p->id,
                    'deskripsi' => $p->nama.' × '.$qty,
                    'jumlah' => $qty,
                    'harga_satuan' => $p->harga,
                    'subtotal' => $subtotal,
                ]);
                $total += $subtotal;
            }

            if (! $fisik && $request->hasFile('file')) {
                $file = $request->file('file');
                $order->files()->create([
                    'nama_asli' => $file->getClientOriginalName(),
                    'path' => $file->store('pesanan/'.$order->kode, 'local'),
                    'ukuran' => $file->getSize(),
                    'mime' => $file->getClientMimeType(),
                ]);
            }

            $order->total = $total;
            $order->save();

            return $order;
        });

        $tujuan = Route::has('pembayaran.show')
            ? route('pembayaran.show', $order->kode)
            : route('customer.pesanan.show', $order->kode);

        return redirect($tujuan)->with('sukses', 'Pesanan '.$order->kode.' berhasil dibuat. Lanjutkan ke pembayaran.');
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load(['items', 'files']);

        return view('customer.pesanan.show', ['order' => $order]);
    }

    public function download(Request $request, Order $order, int $file)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        $document = $order->files()->findOrFail($file);
        $disk = \Illuminate\Support\Facades\Storage::disk('local');
        abort_unless($disk->exists($document->path), 404);

        return $disk->download($document->path, basename($document->nama_asli));
    }

    public function batal(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        DB::transaction(function () use ($order) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if (!$order->bisaDibatalkan()) {
                throw ValidationException::withMessages(['order'=>'Pesanan yang sudah dibayar tidak dapat dibatalkan.']);
            }
            \App\Models\Payment::where('order_id', $order->id)->where('status','menunggu')
                ->update(['status'=>'ditolak','catatan'=>'Pesanan dibatalkan pelanggan.']);
            $order->update(['status' => StatusPesanan::Dibatalkan]);
        });

        return redirect()->route('customer.dashboard')->with('sukses', 'Pesanan '.$order->kode.' dibatalkan.');
    }
}

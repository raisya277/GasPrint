@extends('layouts.customer')

@section('title')
    Buat pesanan <span class="gp-fade">baru.</span>
@endsection
@section('eyebrow', 'Pesanan · maksimal '.$maksAktif.' pesanan aktif ('.$jumlahAktif.' terpakai)')

@php
    $dataPrint = $hargaPrint->mapWithKeys(fn ($h) => [$h->id => ['harga' => $h->harga, 'label' => $h->label()]]);
    $dataJilid = $hargaJilid->mapWithKeys(fn ($h) => [$h->id => ['harga' => $h->harga, 'label' => $h->label(), 'hardcover' => $h->isHardcover()]]);
    $dataProduk = $produk->mapWithKeys(fn ($p) => [$p->id => ['nama' => $p->nama, 'harga' => (int) $p->harga, 'stok' => (int) $p->stok]]);
@endphp

@section('content')
<form method="POST" action="{{ route('pesanan.store') }}" enctype="multipart/form-data" id="formPesanan">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8 vstack gap-4">

            {{-- 1. DOKUMEN --}}
            <div class="gp-panel">
                <div class="d-flex align-items-center gap-3 mb-3"><span class="gp-help-num" style="border-color:var(--gp-ink)">1</span><h2 class="gp-h3 mb-0">Dokumen</h2></div>
                <p class="gp-small text-gp-muted">Wajib diisi bila memesan print atau jilid. Lewati bila hanya membeli ATK.</p>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="gp-option d-block h-100">
                            <input class="form-check-input me-2" type="radio" name="sumber" value="upload" @checked(old('sumber', 'upload') === 'upload')>
                            <strong>Upload file</strong><div class="gp-small text-gp-muted">PDF disarankan. DOCX/JPG/PNG juga bisa. Maks. 20 MB.</div>
                        </label>
                    </div>
                    <div class="col-md-6">
                        <label class="gp-option d-block h-100">
                            <input class="form-check-input me-2" type="radio" name="sumber" value="fisik" @checked(old('sumber') === 'fisik')>
                            <strong>Bawa dokumen fisik</strong><div class="gp-small text-gp-muted">Harga akhir ditentukan staf saat dokumen diterima.</div>
                        </label>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-8" id="kolomFile">
                        <label class="form-label" for="file">File dokumen</label>
                        <input id="file" type="file" name="file" class="form-control" accept=".pdf,.docx,.jpg,.jpeg,.png">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="jumlah_halaman">Jumlah halaman</label>
                        <input id="jumlah_halaman" type="number" name="jumlah_halaman" min="1" max="2000" value="{{ old('jumlah_halaman') }}" class="form-control" placeholder="mis. 45">
                    </div>
                </div>
                <div class="form-text">Jumlah halaman DOCX tidak bisa dihitung otomatis, jadi isi sendiri. Staf akan mengecek ulang.</div>
            </div>

            {{-- 2. PRINT --}}
            <div class="gp-panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-3"><span class="gp-help-num" style="border-color:var(--gp-ink)">2</span><h2 class="gp-h3 mb-0">Print</h2></div>
                    <div class="form-check form-switch fs-5 mb-0"><input class="form-check-input" type="checkbox" name="pakai_print" value="1" id="pakai_print" @checked(old('pakai_print'))></div>
                </div>
                <div class="row g-3" id="bagianPrint">
                    <div class="col-md-6">
                        <label class="form-label" for="print_harga_id">Ukuran & warna</label>
                        <select id="print_harga_id" name="print_harga_id" class="form-select">
                            @foreach ($hargaPrint as $h)
                                <option value="{{ $h->id }}" @selected(old('print_harga_id') == $h->id)>{{ $h->label() }} — Rp {{ number_format($h->harga, 0, ',', '.') }}/hlm</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="print_salinan">Salinan</label>
                        <input id="print_salinan" type="number" name="print_salinan" min="1" max="100" value="{{ old('print_salinan', 1) }}" class="form-control">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="print_dua_sisi" value="1" id="print_dua_sisi" @checked(old('print_dua_sisi'))>
                            <label class="form-check-label" for="print_dua_sisi">Bolak-balik</label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. JILID --}}
            <div class="gp-panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-3"><span class="gp-help-num" style="border-color:var(--gp-ink)">3</span><h2 class="gp-h3 mb-0">Jilid</h2></div>
                    <div class="form-check form-switch fs-5 mb-0"><input class="form-check-input" type="checkbox" name="pakai_jilid" value="1" id="pakai_jilid" @checked(old('pakai_jilid'))></div>
                </div>
                <div class="row g-3" id="bagianJilid">
                    <div class="col-md-5">
                        <label class="form-label" for="jilid_harga_id">Jenis jilid</label>
                        <select id="jilid_harga_id" name="jilid_harga_id" class="form-select">
                            @foreach ($hargaJilid as $h)
                                <option value="{{ $h->id }}" @selected(old('jilid_harga_id') == $h->id)>{{ $h->label() }} — Rp {{ number_format($h->harga, 0, ',', '.') }}/buku</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="jilid_jumlah">Jumlah buku</label>
                        <input id="jilid_jumlah" type="number" name="jilid_jumlah" min="1" max="50" value="{{ old('jilid_jumlah', 1) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="jilid_warna_cover">Warna cover</label>
                        <input id="jilid_warna_cover" name="jilid_warna_cover" list="pilihanCover" value="{{ old('jilid_warna_cover') }}" class="form-control" placeholder="mis. Biru tua">
                        <datalist id="pilihanCover"><option value="Bening"><option value="Biru tua"><option value="Hitam"><option value="Merah marun"><option value="Hijau"></datalist>
                    </div>
                    <div class="col-12 d-none" id="infoHardcover">
                        <div class="alert rounded-4 border-0 mb-0 gp-small" style="background:#fff4e5">Hardcover wajib dibayar dengan QRIS karena pengerjaannya lama.</div>
                    </div>
                </div>
            </div>

            {{-- 4. ATK --}}
            <div class="gp-panel">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex align-items-center gap-3"><span class="gp-help-num" style="border-color:var(--gp-ink)">4</span><h2 class="gp-h3 mb-0">Tambah ATK</h2></div>
                    <button type="button" class="btn-pill btn-pill-outline" data-bs-toggle="offcanvas" data-bs-target="#drawerAtk" @disabled($produk->isEmpty())>
                        <i class="bi bi-bag-plus"></i>Buka keranjang ATK <span class="badge rounded-pill text-bg-dark" id="jumlahAtk">0</span>
                    </button>
                </div>
                <div id="daftarAtkTerpilih" class="gp-small text-gp-muted mt-3">{{ $produk->isEmpty() ? 'Katalog ATK belum tersedia.' : 'Belum ada ATK dipilih.' }}</div>
            </div>

            <div class="gp-panel">
                <label class="form-label" for="catatan">Catatan untuk staf (opsional)</label>
                <textarea id="catatan" name="catatan" rows="2" maxlength="500" class="form-control" placeholder="mis. halaman 1–3 berwarna, sisanya hitam-putih">{{ old('catatan') }}</textarea>
            </div>
        </div>

        {{-- RINGKASAN --}}
        <div class="col-lg-4">
            <div class="gp-panel position-sticky" style="top: 96px; background:var(--gp-ink); color:#fff; border-color:var(--gp-ink)">
                <div class="gp-eyebrow" style="color:rgba(255,255,255,.5)">Ringkasan</div>
                <div id="ringkasan" class="vstack gap-2 my-3 gp-small"></div>
                <div class="d-flex justify-content-between align-items-end border-top pt-3" style="border-color:rgba(255,255,255,.2)!important">
                    <span id="labelTotal">Total</span>
                    <span class="gp-h2 mb-0" id="total">Rp 0</span>
                </div>
                <div class="gp-small mt-1 d-none" id="infoEstimasi" style="color:rgba(255,255,255,.6)">Estimasi. Harga akhir dokumen fisik ditentukan staf.</div>
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" name="setuju" value="1" id="setuju" required>
                    <label class="form-check-label gp-small" for="setuju">Rincian pesanan sudah benar.</label>
                </div>
                <button class="btn-pill btn-pill-light w-100 justify-content-center mt-3 py-2" id="tombolKirim">Konfirmasi & lanjut bayar <i class="bi bi-arrow-right"></i></button>
            </div>
        </div>
    </div>

    {{-- DRAWER ATK (offcanvas) --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="drawerAtk" style="width: min(420px, 100vw)">
        <div class="offcanvas-header">
            <h2 class="gp-h3 mb-0">Keranjang ATK</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body vstack gap-2">
            @foreach ($produk as $p)
                <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                    <div class="rounded-3 overflow-hidden flex-shrink-0" style="width:56px;height:56px;background:linear-gradient(140deg,#e8eef7,#f7e6d6)">
                        @if ($p->foto && Route::has('atk.foto'))
                            <img src="{{ route('atk.foto', $p->id) }}" alt="" style="width:100%;height:100%;object-fit:cover">
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold gp-small">{{ $p->nama }}</div>
                        <div class="gp-small text-gp-muted">Rp {{ number_format($p->harga, 0, ',', '.') }} · stok {{ $p->stok }}</div>
                    </div>
                    <input type="number" name="atk[{{ $p->id }}]" min="0" max="{{ min($p->stok, 100) }}" value="{{ old('atk.'.$p->id, 0) }}" class="form-control form-control-sm input-atk" style="width:72px" data-id="{{ $p->id }}">
                </div>
            @endforeach
        </div>
        <div class="p-3 border-top">
            <button type="button" class="btn-pill w-100 justify-content-center" data-bs-dismiss="offcanvas">Simpan pilihan</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
    // Data harga dari database. Rumus SAMA dengan App\Services\HargaService (server tetap menghitung ulang).
    var PRINT = @json($dataPrint);
    var JILID = @json($dataJilid);
    var PRODUK = @json($dataProduk);

    var form = document.getElementById('formPesanan');
    var rp = function (n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); };
    var nilai = function (id) { return parseInt(document.getElementById(id).value, 10) || 0; };
    var cek = function (id) { return document.getElementById(id).checked; };

    function hitung() {
        var sumber = (form.querySelector('input[name="sumber"]:checked') || {}).value;
        var halaman = nilai('jumlah_halaman');
        var baris = [];
        var total = 0;

        document.getElementById('kolomFile').classList.toggle('d-none', sumber === 'fisik');
        document.getElementById('bagianPrint').classList.toggle('opacity-50', !cek('pakai_print'));
        document.getElementById('bagianJilid').classList.toggle('opacity-50', !cek('pakai_jilid'));

        if (cek('pakai_print')) {
            var hp = PRINT[document.getElementById('print_harga_id').value];
            var salinan = Math.max(1, nilai('print_salinan'));
            if (hp) {
                var subP = hp.harga * Math.max(1, halaman) * salinan;
                total += subP;
                baris.push(['Print ' + hp.label + ' · ' + (halaman || '?') + ' hlm × ' + salinan, subP]);
            }
        }

        var hardcover = false;
        if (cek('pakai_jilid')) {
            var hj = JILID[document.getElementById('jilid_harga_id').value];
            var buku = Math.max(1, nilai('jilid_jumlah'));
            if (hj) {
                var subJ = hj.harga * buku;
                total += subJ;
                hardcover = !!hj.hardcover;
                baris.push(['Jilid ' + hj.label + ' × ' + buku, subJ]);
            }
        }
        document.getElementById('infoHardcover').classList.toggle('d-none', !hardcover);

        var jumlahAtk = 0;
        var teksAtk = [];
        document.querySelectorAll('.input-atk').forEach(function (inp) {
            var qty = parseInt(inp.value, 10) || 0;
            var p = PRODUK[inp.dataset.id];
            if (qty > 0 && p) {
                var subA = p.harga * qty;
                total += subA;
                jumlahAtk += qty;
                baris.push([p.nama + ' × ' + qty, subA]);
                teksAtk.push(p.nama + ' × ' + qty);
            }
        });
        document.getElementById('jumlahAtk').textContent = jumlahAtk;
        if (Object.keys(PRODUK).length) {
            document.getElementById('daftarAtkTerpilih').textContent = teksAtk.length ? teksAtk.join(', ') : 'Belum ada ATK dipilih.';
        }

        var fisik = sumber === 'fisik' && (cek('pakai_print') || cek('pakai_jilid'));
        document.getElementById('infoEstimasi').classList.toggle('d-none', !fisik);
        document.getElementById('labelTotal').textContent = fisik ? 'Total estimasi' : 'Total';

        var wadah = document.getElementById('ringkasan');
        wadah.innerHTML = '';
        if (!baris.length) {
            wadah.innerHTML = '<span style="color:rgba(255,255,255,.6)">Pilih print, jilid, atau ATK.</span>';
        }
        baris.forEach(function (b) {
            var el = document.createElement('div');
            el.className = 'd-flex justify-content-between gap-3';
            var kiri = document.createElement('span'); kiri.textContent = b[0];
            var kanan = document.createElement('span'); kanan.textContent = rp(b[1]); kanan.className = 'text-nowrap';
            el.appendChild(kiri); el.appendChild(kanan);
            wadah.appendChild(el);
        });
        document.getElementById('total').textContent = rp(total);
    }

    form.addEventListener('input', hitung);
    form.addEventListener('change', hitung);
    form.addEventListener('submit', function () {
        var tombol = document.getElementById('tombolKirim');
        tombol.disabled = true;
        tombol.textContent = 'Mengirim...';
    });
    hitung();
})();
</script>
@endpush

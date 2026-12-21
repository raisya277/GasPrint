{{-- GasPrint | Bagian Naila --}}@extends('layouts.customer')

@section('title')
    Buat pesanan <span class="gp-fade">baru.</span>
@endsection
@section('eyebrow', 'Pesanan · maksimal '.$maksAktif.' pesanan aktif ('.$jumlahAktif.' terpakai)')

@php
    $dataPrint = $hargaPrint->mapWithKeys(fn ($h) => [$h->id => ['harga' => $h->harga, 'label' => $h->label()]]);
    $dataJilid = $hargaJilid->mapWithKeys(fn ($h) => [$h->id => ['harga' => $h->harga, 'label' => $h->label(), 'hardcover' => $h->isHardcover()]]);
    $pilihanPrint = (request('layanan') === 'print' ? $hargaPrint->firstWhere('id',request()->integer('tarif'))?->id : null) ?? $hargaPrint->sortBy('harga')->first()?->id;
    $pilihanJilid = (request('layanan') === 'jilid' ? $hargaJilid->firstWhere('id',request()->integer('tarif'))?->id : null) ?? $hargaJilid->sortBy('harga')->first()?->id;
    $dataProduk = $produk->mapWithKeys(fn ($p) => [$p->id => ['nama' => $p->nama, 'harga' => (int) $p->harga, 'stok' => (int) $p->stok]]);
@endphp

@section('content')
@if($jumlahAktif >= $maksAktif)
<div class="gp-panel">
<h2 class="gp-h3">Kamu sudah punya {{ $maksAktif }} pesanan aktif.</h2>
<p>Selesaikan atau batalkan satu pesanan untuk membuat pesanan baru.</p>
<a class="btn-pill" href="/customer#aktif">Lihat pesanan aktif <i class="bi bi-arrow-right"></i></a>
</div>
@else
<form method="POST" action="{{ route('pesanan.store') }}" enctype="multipart/form-data" id="formPesanan">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8 vstack gap-4">

            <section class="gp-panel">
                <h2 class="gp-h3">Pilih layanan</h2>
                <p class="gp-small text-gp-muted">Kamu bisa memilih lebih dari satu layanan.</p>
                <div class="choices">
                @foreach(['print'=>['printer','Print'], 'jilid'=>['journal-bookmark','Jilid'], 'atk'=>['pencil-square','ATK']] as $key=>[$icon,$label])
                    @php($off = ($key==='print' && $hargaPrint->isEmpty()) || ($key==='jilid' && $hargaJilid->isEmpty()))
                    <label><i class="bi bi-{{ $icon }}"></i>{{ $namaLayanan[$key] ?? $label }}{{ $off?' (tutup)':'' }}
                        <input type="checkbox" class="form-check-input" name="pakai_{{ $key }}" id="pakai_{{ $key }}" value="1"
                        @disabled($off) @checked(!$off && (session()->hasOldInput() ? old('pakai_'.$key) : request('layanan','print')===$key))>
                    </label>
                @endforeach
                </div>
            </section>
            <fieldset id="dokumen" class="gp-panel">
                <h2 class="gp-h3 mb-3">Dokumen</h2>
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
                    <div class="col-12" id="kolomFile">
                        <label class="drop">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <strong id="fileName">Pilih file atau tarik ke sini</strong>
                            <small id="size">PDF, DOCX, JPG, PNG · Maksimal 20 MB</small>
                            <input id="file" type="file" name="file" aria-label="Pilih file dokumen" accept=".pdf,.docx,.jpg,.jpeg,.png">
                        </label>
                        <button type="button" id="removeFile" hidden class="btn btn-sm text-danger mt-1">Hapus file</button>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label" for="jumlah_halaman">Jumlah halaman</label>
                        <input id="jumlah_halaman" type="number" name="jumlah_halaman" min="1" max="2000" required value="{{ old('jumlah_halaman', min(2000, max(1, request()->integer('jumlah_halaman', 1)))) }}" class="form-control">
                    </div>
                    <div class="col-md-7 align-self-end gp-small text-gp-muted">Isi jumlah halaman sesuai dokumenmu. Staf akan memeriksanya kembali.</div>
                </div>
            </fieldset>
            <fieldset class="gp-panel" id="printPanel">
                <h2 class="gp-h3 mb-3">Pengaturan print</h2>
                <div class="row g-3" id="bagianPrint">
                    <div class="col-md-6">
                        <label class="form-label" for="print_harga_id">Ukuran & warna</label>
                        <select id="print_harga_id" name="print_harga_id" class="form-select">
                            @foreach ($hargaPrint as $h)
                                <option value="{{ $h->id }}" @selected(old('print_harga_id', $pilihanPrint) == $h->id)>{{ $h->label() }} — Rp {{ number_format($h->harga, 0, ',', '.') }}/hlm</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="print_salinan">Salinan</label>
                        <input required id="print_salinan" type="number" name="print_salinan" min="1" max="100" value="{{ old('print_salinan', min(100, max(1, request()->integer('print_salinan', 1)))) }}" class="form-control">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="print_dua_sisi" value="1" id="print_dua_sisi" @checked(old('print_dua_sisi'))>
                            <label class="form-check-label" for="print_dua_sisi">Bolak-balik</label>
                        </div>
                    </div>
                </div>
            </fieldset>
            <fieldset id="jilidPanel" class="gp-panel">
                <h2 class="gp-h3 mb-3">Pengaturan jilid</h2>
                <div class="row g-3" id="bagianJilid">
                    <div class="col-md-5">
                        <label class="form-label" for="jilid_harga_id">Jenis jilid</label>
                        <select id="jilid_harga_id" name="jilid_harga_id" class="form-select">
                            @foreach ($hargaJilid as $h)
                                <option value="{{ $h->id }}" @selected(old('jilid_harga_id', $pilihanJilid) == $h->id)>{{ $h->label() }} — Rp {{ number_format($h->harga, 0, ',', '.') }}/buku</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="jilid_jumlah">Jumlah buku</label>
                        <input required id="jilid_jumlah" type="number" name="jilid_jumlah" min="1" max="50" value="{{ old('jilid_jumlah', min(50, max(1, request()->integer('jilid_jumlah', 1)))) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="jilid_warna_cover">Warna cover</label>
                        <input maxlength="30" id="jilid_warna_cover" name="jilid_warna_cover" list="pilihanCover" value="{{ old('jilid_warna_cover') }}" class="form-control" placeholder="mis. Biru tua">
                        <datalist id="pilihanCover"><option value="Bening"><option value="Biru tua"><option value="Hitam"><option value="Merah marun"><option value="Hijau"></datalist>
                    </div>
                    <div class="col-12 d-none" id="infoHardcover">
                        <div class="alert rounded-4 border-0 mb-0 gp-small" style="background:#fff4e5">Hardcover wajib dibayar dengan QRIS karena pengerjaannya lama.</div>
                    </div>
                </div>
            </fieldset>
            <div class="gp-panel" id="atkPanel">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex align-items-center gap-3"><h2 class="gp-h3 mb-0">Alat tulis</h2></div>
                    <button type="button" class="btn-pill btn-pill-outline" data-bs-toggle="offcanvas" data-bs-target="#drawerAtk" @disabled($produk->isEmpty())>
                        <i class="bi bi-bag-plus"></i>Pilih ATK <span class="badge rounded-pill text-bg-dark" id="jumlahAtk">0</span>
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
                <div class="gp-eyebrow" style="color:rgba(255,255,255,.5)">Ringkasan pesanan</div>
                <div id="ringkasan" class="vstack gap-2 my-3 gp-small"></div>
                <div class="d-flex justify-content-between align-items-end border-top pt-3" style="border-color:rgba(255,255,255,.2)!important">
                    <span id="labelTotal">Total</span>
                    <span class="gp-h2 mb-0" aria-live="polite" id="total">Rp 0</span>
                </div>
                <div class="gp-small mt-1 d-none" id="infoEstimasi" style="color:rgba(255,255,255,.6)">Estimasi. Harga akhir dokumen fisik ditentukan staf.</div>
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" name="setuju" value="1" id="setuju" required>
                    <label class="form-check-label gp-small" for="setuju">Rincian pesanan sudah benar.</label>
                </div>
                <div id="orderError" role="alert" class="small text-warning mt-2"></div>
                <button class="btn-pill btn-pill-light w-100 justify-content-center mt-3 py-2" id="tombolKirim">Konfirmasi & lanjut bayar <i class="bi bi-arrow-right"></i></button>
            </div>
        </div>
    </div>

    {{-- DRAWER ATK (offcanvas) --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="drawerAtk" style="width: min(420px, 100vw)">
        <div class="offcanvas-header">
            <h2 class="gp-h3 mb-0">Keranjang ATK</h2>
            <button type="button" aria-label="Tutup" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body vstack gap-2">
            @foreach ($produk as $p)
                <div class="d-flex align-items-center gap-2 py-2 border-bottom">
                    @if ($p->foto)
                    <img src="{{ route('atk.foto', $p->id) }}" width="42" height="42" class="object-fit-cover rounded-3" alt="">
                    @endif
                    <div class="flex-grow-1">
                        <div class="fw-bold gp-small">{{ $p->nama }}</div>
                        <div class="gp-small text-gp-muted">Rp {{ number_format($p->harga, 0, ',', '.') }} · stok {{ $p->stok }}</div>
                    </div>
                    <div class="qty">
                        <button type="button" data-step="-1" aria-label="Kurangi {{ $p->nama }}">−</button>
                        <input aria-label="Jumlah {{ $p->nama }}" type="number" name="atk[{{ $p->id }}]" min="0" max="{{ min($p->stok, 100) }}" value="{{ old('atk.'.$p->id, request('produk')==$p->id ? 1:0) }}" class="input-atk" data-id="{{ $p->id }}">
                        <button type="button" data-step="1" aria-label="Tambah {{ $p->nama }}">+</button>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="p-3 border-top">
            <button type="button" class="btn-pill w-100 justify-content-center" data-bs-dismiss="offcanvas">Simpan pilihan</button>
        </div>
    </div>
</form>
@endif
@endsection

@push('scripts')
<script>
(function () {
    // Data harga dari database. Rumus SAMA dengan App\Services\HargaService (server tetap menghitung ulang).
    var PRINT = @json($dataPrint);
    var JILID = @json($dataJilid);
    var PRODUK = @json($dataProduk);

    var form = document.getElementById('formPesanan');
    if (!form) return;
    var rp = function (n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); };
    var nilai = function (id) { return parseInt(document.getElementById(id).value, 10) || 0; };
    var cek = function (id) { return document.getElementById(id).checked; };

    function hitung() {
        var sumber = (form.querySelector('input[name="sumber"]:checked') || {}).value;
        var halaman = nilai('jumlah_halaman');
        var baris = [];
        var total = 0;

        const useDoc = cek('pakai_print') || cek('pakai_jilid');
        function panel(id, enabled) {
            const el = document.getElementById(id);
            el.hidden = !enabled;
            el.disabled = !enabled;
        }
        panel('dokumen',useDoc);
        panel('printPanel',cek('pakai_print'));
        panel('jilidPanel',cek('pakai_jilid'));
        panel('atkPanel',cek('pakai_atk'));
        document.getElementById('kolomFile').hidden = sumber === 'fisik';
        file.disabled = !useDoc || sumber === 'fisik';
        file.required = !file.disabled;
        document.getElementById('orderError').textContent = '';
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
            inp.disabled = !cek('pakai_atk');
            if(inp.disabled) return;
            var qty = Math.max(0,Math.min(Number(inp.max),parseInt(inp.value,10)||0));
            if(inp.value !== '') inp.value = qty;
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

    const file = document.getElementById('file');
    const remove = document.getElementById('removeFile');
    function updateFile(){
        const chosen = file.files[0];
        document.getElementById('fileName').textContent = chosen?.name || 'Pilih file atau tarik ke sini';
        document.getElementById('size').textContent = chosen ? (chosen.size/1048576).toFixed(2)+' MB · Klik untuk mengganti' : 'PDF, DOCX, JPG, PNG · Maksimal 20 MB';
        remove.hidden = !chosen;
        const message = chosen && chosen.size>20971520 ? 'Ukuran file maksimal 20 MB.' :
            chosen && !/\.(pdf|docx|jpg|jpeg|png)$/i.test(chosen.name) ? 'Pilih file PDF, DOCX, JPG, atau PNG.' : '';
        file.setCustomValidity(message);
        if(message) file.reportValidity();
    }
    remove.onclick=()=>{file.value='';updateFile();hitung()};
    file.onchange=updateFile;
    document.querySelectorAll('[data-step]').forEach(btn=>{
        btn.onclick=()=>{
            const input=btn.parentElement.querySelector('input');
            input.value = Number(input.value)+Number(btn.dataset.step);
            hitung();
        };
    });
    form.addEventListener('input', hitung);
    form.addEventListener('change', hitung);
    form.addEventListener('submit', function (e) {
        if (document.getElementById('drawerAtk').classList.contains('show')) {
            e.preventDefault();
            bootstrap.Offcanvas.getInstance(document.getElementById('drawerAtk')).hide();
            return;
        }
        if(cek('pakai_atk') && !nilaiAtk()){
            e.preventDefault();
            document.getElementById('orderError').textContent = 'Tambahkan produk ke keranjang atau hapus pilihan ATK.';
            bootstrap.Offcanvas.getOrCreateInstance(document.getElementById('drawerAtk')).show();
            return;
        }
        if (!cek('pakai_print') && !cek('pakai_jilid') && !nilaiAtk()) {
            e.preventDefault();
            document.getElementById('orderError').textContent = 'Pilih print, jilid, atau tambahkan produk ATK terlebih dahulu.';
            return;
        }
        var tombol = document.getElementById('tombolKirim');
        tombol.disabled = true;
        tombol.textContent = 'Mengirim...';
    });
    function nilaiAtk(){return cek('pakai_atk') && [...document.querySelectorAll('.input-atk')].some(i=>Number(i.value)>0)}
    window.addEventListener('pageshow',()=>{
        updateFile();
        hitung();
        const button=document.getElementById('tombolKirim');
        if(button.disabled){
            button.disabled=false;
            button.textContent='Konfirmasi & lanjut bayar →';
        }
    });
    hitung();
})();
</script>
@endpush

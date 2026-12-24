{{-- GasPrint | Bagian Naila - form pesanan pelanggan dan keranjang ATK --}}
@push('styles')
<link rel="stylesheet" href="{{ asset('gp/keranjang-atk.css') }}">
@endpush
@extends('layouts.customer')

@section('title')
    Buat pesanan <span class="gp-fade">baru.</span>
@endsection
@section('eyebrow', 'Pesanan · maksimal '.$maksAktif.' pesanan aktif ('.$jumlahAktif.' terpakai)')

@php
    $dataPrint = $hargaPrint->mapWithKeys(fn ($h) => [$h->id => ['harga' => $h->harga, 'label' => $h->label()]]);
    $dataJilid = $hargaJilid->mapWithKeys(fn ($h) => [$h->id => ['harga' => $h->harga, 'label' => $h->label(), 'hardcover' => $h->isHardcover()]]);
    $pilihanPrint = (request('layanan') === 'print' ? $hargaPrint->firstWhere('id',request()->integer('tarif'))?->id : null) ?? $hargaPrint->sortBy('harga')->first()?->id;
    $pilihanJilid = (request('layanan') === 'jilid' ? $hargaJilid->firstWhere('id',request()->integer('tarif'))?->id : null) ?? $hargaJilid->sortBy('harga')->first()?->id;
    $posisiATK = [
        'pulpen gel hitam 0.5' => '0% 0%',
        'stopmap folio' => '33.3333% 0%',
        'pensil 2b' => '66.6667% 0%',
        'penghapus' => '100% 0%',
        'map plastik kancing' => '0% 100%',
        'stabilo' => '33.3333% 100%',
        'sticky notes' => '66.6667% 100%',
        'kertas hvs a4 (1 rim)' => '100% 100%',
    ];
    $urutanATK = array_flip(array_keys($posisiATK));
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
                    @php($off = ($key==='print' && $hargaPrint->isEmpty()) || ($key==='jilid' && $hargaJilid->isEmpty()) || ($key==='atk' && $produk->isEmpty()))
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
                <div class="atk-head">
                <h2 class="gp-h3 mb-0">Alat tulis</h2>
                <span id="jumlahAtk">
                </span>
                <label class="atk-search">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <circle cx="10" cy="10" r="7"/>
                <path d="m15 15 6 6"/>
                </svg>
                <input id="cariAtk" type="search" placeholder="Cari ATK..." aria-label="Cari alat tulis" aria-controls="rail" autocomplete="off">
                </label>
                <button type="button" id="prevATK" aria-label="Produk sebelumnya">←</button>
                <button type="button" id="nextATK" aria-label="Produk berikutnya">→</button>
                </div>
                <div id="atkEmpty" role="status" hidden>Produk tidak ditemukan. Coba kata lain atau <button type="button" id="resetAtk">lihat semua</button>.</div>
                <div id="rail" tabindex="0" aria-label="Pilihan alat tulis">
                @foreach ($produk->sortBy(fn($p) => $urutanATK[strtolower(trim($p->nama))] ?? 99) as $p)
                    @php($posisi = $posisiATK[strtolower(trim($p->nama))] ?? null)
                    <div class="rail-card">
                        <button type="button" class="photo" aria-label="Pilih {{ $p->nama }}">
                            @if ($p->foto)
                                <img src="{{ route('atk.foto', $p->id) }}" alt="" loading="lazy">
                            @elseif ($posisi)
                                <span style="background-position:{{ $posisi }}"></span>
                            @else
                                <i class="bi bi-pencil" aria-hidden="true"></i>
                            @endif
                        </button>
                        <div class="rail-info">
                            <span>{{ $p->nama }}</span>
                            <strong>Rp {{ number_format($p->harga, 0, ',', '.') }}</strong>
                            <small>Stok {{ $p->stok }}</small>
                            <div class="rail-qty">
                                <button type="button" data-step="-1" aria-label="Kurangi {{ $p->nama }}">−</button>
                                <input aria-label="Jumlah {{ $p->nama }}" type="number" name="atk[{{ $p->id }}]" min="0" max="{{ min($p->stok, 100) }}" value="{{ old('atk.'.$p->id, request('produk')==$p->id ? 1:0) }}" class="input-atk" data-id="{{ $p->id }}">
                                <button type="button" class="inc" data-step="1" aria-label="Tambah {{ $p->nama }}">+</button>
                            </div>
                        </div>
                    </div>
                @endforeach
                </div>
                <div id="daftarAtkTerpilih" class="gp-small text-gp-muted mt-3">{{ $produk->isEmpty() ? 'Katalog ATK belum tersedia.' : 'Geser untuk melihat produk lain. Ketuk gambar untuk menambah barang.' }}</div>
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
    const rail=document.getElementById('rail'),prev=document.getElementById('prevATK'),next=document.getElementById('nextATK');
    const search = document.getElementById('cariAtk');
    const empty = document.getElementById('atkEmpty');
    function bounds() {
        prev.disabled = rail.scrollLeft < 1;
        next.disabled = rail.scrollLeft + rail.clientWidth >= rail.scrollWidth - 1;
    }
    // Sembunyikan kartu saja agar jumlah produk tetap terkirim saat pencarian aktif.
    function filterAtk() {
        const words = search.value.toLowerCase().trim().split(/ +/);
        let count = 0;
        for (const card of rail.children) {
            const name = card.querySelector('.rail-info span').textContent.toLowerCase();
            card.hidden = !words.every(word => name.includes(word));
            if (!card.hidden) count++;
        }
        empty.hidden = count > 0;
        rail.hidden = count === 0;
        rail.scrollLeft = 0;
        bounds();
    }
    search.addEventListener('input', filterAtk);
    search.addEventListener('keydown', e => {
        if (e.key === 'Enter') e.preventDefault();
    });
    document.getElementById('resetAtk').onclick = () => {
        search.value = '';
        filterAtk();
        search.focus();
    };
    rail.onscroll = bounds;
    new ResizeObserver(bounds).observe(rail);
    [prev,next].forEach((btn,i)=>btn.onclick=()=>{
        const first=rail.querySelector('.rail-card:not([hidden])');
        if(!first) return;
        const step=first.offsetWidth+14;
        rail.scrollBy({left:(i?1:-1)*step*Math.max(1,Math.floor(rail.clientWidth/step)),behavior:'smooth'});
    });
    rail.querySelectorAll('.photo').forEach(b=>b.onclick=()=>b.parentNode.querySelector('.inc').click());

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
            const card=inp.closest('.rail-card');
            card.classList.toggle('on',qty>0);
            card.querySelector('[data-step="-1"]').disabled=qty===0;
            card.querySelector('.inc').disabled=card.querySelector('.photo').disabled=qty>=Number(inp.max);
            if (qty > 0 && p) {
                var subA = p.harga * qty;
                total += subA;
                jumlahAtk += qty;
                baris.push([p.nama + ' × ' + qty, subA]);
                teksAtk.push(p.nama + ' × ' + qty);
            }
        });
        document.getElementById('jumlahAtk').textContent = jumlahAtk+' item';
        if (Object.keys(PRODUK).length) {
            document.getElementById('daftarAtkTerpilih').textContent = teksAtk.length ? teksAtk.join(', ') : 'Geser untuk melihat produk lain. Ketuk gambar untuk menambah barang.';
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
        if(cek('pakai_atk') && !nilaiAtk()){
            e.preventDefault();
            document.getElementById('orderError').textContent = 'Tambahkan produk ke keranjang atau hapus pilihan ATK.';
            search.focus();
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
    const selected=rail.querySelector('.on');
    if(selected) rail.scrollLeft=selected.offsetLeft-rail.firstElementChild.offsetLeft;
})();
</script>
@endpush

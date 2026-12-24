// GasPrint | Bagian Adnan
(() => {
    const $ = selector => document.querySelector(selector);
    async function bukti({kode, nominal, waktu}) {
        await document.fonts.ready;
        const c = document.createElement('canvas');
        c.width = 840;
        c.height = 960;
        const x = c.getContext('2d');
        function rect(color, a, b, w, h) {
            x.fillStyle = color;
            x.fillRect(a, b, w, h);
        }
        function text(s, y, size, align = 'center') {
            x.fillStyle = '#101d49';
            x.font = '800 ' + size + 'px "Plus Jakarta Sans", sans-serif';
            x.textAlign = align;
            x.fillText(s, align === 'left' ? 54 : align === 'right' ? 786 : 420, y, 740);
        }
        rect('#fff', 0, 0, 840, 960);
        rect('#f7eb4f', 0, 0, 840, 112);
        text('SIMULASI • BUKAN BUKTI BAYAR ASLI', 70, 32);
        text('GasPrint.', 235, 60);
        text('Simulasi berhasil', 313, 36);
        text(nominal, 430, 80);
        [['Merchant','GasPrint'], ['Pesanan',kode], ['Metode','QRIS Simulasi'], ['Waktu',waktu]].forEach(([key,v],i) => {
            const y = 548 + i * 78;
            rect('#dbe6f2',54,y-52,732,2);
            text(key,y,27,'left');
            text(v,y,27,'right');
        });
        rect('#b6d9f6',0,844,840,116);
        text('DEMO  /  Tidak ada transfer uang',914,31);
        const png = await new Promise(resolve => c.toBlob(resolve));
        return new File([png], 'Simulasi-' + kode + '.png', {type:'image/png'});
    }
    const sim = $('#sim');
    if (sim) {
        const note = $('p'), btn = $('#confirm'), download = $('#download');
        async function selesai(data) {
            const file = await bukti(data);
            download.href = URL.createObjectURL(file);
            download.download = file.name;
            download.hidden = false;
            btn.hidden = true;
            $('#mark').textContent = '✓';
            $('h1').textContent = 'Simulasi berhasil';
            note.textContent = data.waktu + '. Kembali ke halaman pesanan dan tekan Kirim bukti bayar. Jika bukti belum muncul, unduh dan unggah manual.';
        }
        $('#back').onclick = () => {
            window.close();
            note.textContent = 'Kembali ke tab pembayaran GasPrint di perangkat asal.';
        };
        if (sim.dataset.waktu) selesai(sim.dataset);
        btn.onclick = async () => {
            btn.disabled = true;
            try {
                const r = await fetch(location.href, {method:'POST', headers:{
                    Accept:'application/json', 'X-CSRF-TOKEN':$('meta[name=csrf-token]').content
                }});
                if (!r.ok) throw Error();
                await selesai(await r.json());
            } catch {
                note.textContent = 'Gagal mengonfirmasi. Cek koneksi dan buka QR terbaru dari halaman pembayaran.';
                btn.disabled = false;
            }
        };
        return;
    }

    const link = $('#qrLink'), info = $('#qrInfo'), input = $('input[name=bukti]');
    const qr = qrcode(0, 'M');
    qr.addData(link.href);
    qr.make();
    link.innerHTML = qr.createSvgTag({scalable:true, cellSize:4, margin:16});
    link.firstElementChild.style.display = 'block';
    let busy = false, stop = false;
    async function cek() {
        if (busy || stop || document.hidden || input.files.length) return;
        busy = true;
        try {
            const r = await fetch(link.href, {headers:{Accept:'application/json'},cache:'no-store'});
            if ([403,404,410].includes(r.status)) {
                stop = true;
                info.textContent = 'QR tidak aktif. Muat ulang halaman.';
                return;
            }
            if (!r.ok) throw Error();
            const data = await r.json();
            info.textContent = '';
            if (!data.waktu) return;
            const transfer = new DataTransfer();
            transfer.items.add(await bukti(data));
            if (input.files.length) return;
            input.files = transfer.files;
            info.textContent = 'Bukti siap dikirim ke kasir.';
            stop = true;
        } catch {
            info.textContent = 'Jika bukti belum muncul, unggah PNG secara manual.';
        } finally {
            busy = false;
        }
    }
    document.addEventListener('visibilitychange', cek);
    setInterval(cek, 4000);
    cek();
})();

/* GasPrint | Bagian Adnan */
const $ = s => document.querySelector(s);
const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
if ($('#filter')) {
    $('#filter').onchange = e => {
        const url = new URL(location.href);
        url.searchParams.delete('page');
        url.searchParams.set('tab',e.target.value);
        location.assign(url);
    };
    $('.refresh').onclick = () => location.reload();
    async function refresh() {
        if (document.hidden) return;
        try {
            const response = await fetch(location.href,{cache:'no-store'});
            if(response.redirected){ location.reload(); return }
            if(!response.ok) throw Error();
            const page = new DOMParser().parseFromString(await response.text(),'text/html');
            for(const target of ['#metrics','#queue']){
                if (!$(target).contains(document.activeElement)) $(target).replaceChildren(...page.querySelector(target).childNodes);
            }
        } catch {
            if ($('#lastCheck')) $('#lastCheck').textContent = 'Gagal memperbarui. Tekan tombol muat ulang.';
        }
    }
    setInterval(refresh,15000);
    document.addEventListener('visibilitychange',refresh);
}
if ($('#cash')) {
    const input = $('#uang');
    input.oninput = () => {
        const diff = input.value ? Number(input.value)-Number(input.min) : 0;
        $('#changeLabel').textContent = diff < 0 ? 'Kekurangan' : 'Kembalian';
        $('#change').textContent = rupiah(Math.abs(diff));
        input.setCustomValidity(diff<0 ? 'Uang tunai belum cukup.' : '');
    };
    document.querySelectorAll('[data-amount]').forEach(btn => btn.onclick = () => {
        input.value = btn.dataset.amount;
        input.oninput();
    });
    input.oninput();
}
if ($('#review')) { $('#reason').oninput=()=>$('#reason').setCustomValidity(''); $('[value=terima]').onclick=()=>$('#reason').setCustomValidity(''); }
document.querySelectorAll('#review,#cash,#handover').forEach(form=>form.addEventListener('submit',event=>{
    const reject = event.submitter?.value==='tolak';
    if(reject && !$('#reason').value.trim()){
        event.preventDefault();
        $('#reason').setCustomValidity('Masukkan alasan penolakan.');
        $('#reason').reportValidity();
        return;
    }
    const question = form.id==='cash' ? 'Terima tunai '+rupiah($('#uang').value)+' dan berikan kembalian '+$('#change').textContent+'?' :
        form.id==='handover' ? 'Pesanan dan selisih pembayaran sudah diserahkan?' :
        reject ? 'Tolak bukti dan minta pelanggan mengunggah ulang?' : 'Dana masuk sudah cocok dengan tagihan QRIS?';
    if (!confirm(question)) event.preventDefault();
}));

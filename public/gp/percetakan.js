/* GasPrint | Bagian Adnan */
const filters = document.querySelector('#printFilters');
if(filters){
    filters.querySelectorAll('select').forEach(el=>el.onchange=()=>filters.requestSubmit());
    filters.querySelector('.refresh').onclick=()=>location.reload();
    async function refresh(){
        if(document.hidden) return;
        try{
            const response=await fetch(location.href,{cache:'no-store'});
            if(response.redirected){location.reload();return}
            if(!response.ok)throw Error();
            const page=new DOMParser().parseFromString(await response.text(),'text/html');
            for(const id of ['metrics','queue']){
                const node=document.getElementById(id);
                if(!node.contains(document.activeElement)) node.replaceChildren(...page.getElementById(id).childNodes);
            }
        }catch{
            const last=document.querySelector('#lastCheck');
            if(last)last.textContent='Gagal memperbarui. Coba muat ulang.';
        }
    }
    setInterval(refresh,15000);
    document.addEventListener('visibilitychange',refresh);
}
const price=document.querySelector('#finalPrice');
if(price){
    price.oninput=()=>{
        const diff=Number(price.value)-Number(price.dataset.original);
        document.querySelector('#delta').textContent=!price.validity.valid?'Periksa nominal.':diff===0?'Sesuai harga awal':(diff>0?'Tambahan ':'Pengembalian ')+'Rp '+Math.abs(diff).toLocaleString('id-ID');
    };
    price.oninput();
}
const work=document.querySelector('#work');
if(work) work.onsubmit=()=>work.elements.status.value!=='siap_diambil'||confirm('Pesanan sudah lengkap dan siap diserahkan ke kasir? Pelanggan akan mendapat notifikasi.');

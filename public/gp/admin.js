/* GasPrint | Bagian Raisya */
const $=s=>document.querySelector(s);
const esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const rp=n=>'Rp '+n.toLocaleString('id-ID');
const roles={admin:'Admin',customer:'Pelanggan',kasir:'Kasir',percetakan:'Percetakan'};
const methods={qris:'QRIS',tunai:'Tunai',refund:'Pengembalian'};
const pages={ringkasan:['Dashboard','admin','Ringkasan'],users:['Kelola','pengguna','Pengguna'],layanan:['Layanan','& harga','Layanan & harga'],produk:['Stok','ATK','Stok ATK'],laporan:['Laporan','penjualan','Laporan']};
const labels={users:'pengguna',kategori:'layanan',layanan:'tarif',produk:'produk'};
const nav=(key,name)=>`<a class="mini" href="#${key}">${name} <i aria-hidden="true" class="bi bi-arrow-up-right"></i></a>`;
const dateText=(d,opts={day:'numeric',month:'short',year:'numeric'})=>new Date(d+'T12:00:00Z').toLocaleDateString('id-ID',{...opts,timeZone:'UTC'});
const day=n=>new Date(Date.parse(data.today)-86400000*n).toISOString().slice(0,10);
const byDay=d=>data.sales.filter(t=>t.time.startsWith(d));
const sum=list=>list.reduce((n,t)=>n+t.jumlah,0);
const low=()=>data.produk.filter(p=>p.stok<=5&&p.is_active).sort((a,b)=>a.stok-b.stok);
const empty='<p class="sub py-4 text-center">Tidak ada data yang sesuai.</p>';
const options=(obj,selected)=>Object.entries(obj)
 .sort(([a],[b])=>Number(b==='')-Number(a===''))
 .map(([k,v])=>`<option value="${esc(k)}" ${k==selected?'selected':''}>${esc(v)}</option>`).join('');
const category=id=>data.kategori.find(c=>c.id==id);
let cats=Object.fromEntries(data.kategori.map(c=>[c.id,c.nama]));
const tag=(t,c='')=>`<span class="tag ${c}">${esc(t)}</span>`;
const statusTag=o=>o.is_active?tag('Aktif'):tag('Nonaktif','off');
let page,rows;
function saleRow(t){
 return `<div class="adminrow"><div><b>${esc(t.kode)} · ${esc(t.name)}</b><small>${dateText(t.time.slice(0,10))} · ${t.time.slice(11)} WIB</small></div>${tag(methods[t.metode]||t.metode,t.jumlah<0?'warn':'')}<b class="amount">${rp(t.jumlah)}</b></div>`
}
function overview(){
 const week=Array.from({length:7},(_,i)=>day(6-i)), totals=week.map(d=>sum(byDay(d))), peak=Math.max(1,...totals.map(Math.abs));
 const cards=[['laporan/'+day(0),'wallet2',rp(totals[6]),'Omzet hari ini'],['users','people',data.users.length,'Pengguna'],['layanan','tags',data.layanan.filter(h=>h.is_active&&category(h.service_id).is_active).length,'Tarif aktif'],['produk/low','box-seam',low().length,'Stok menipis']];
 $('#page').innerHTML=`<div id="metrics">${cards.map(([key,icon,n,title])=>`<a href="#${key}" class="metric"><i aria-hidden="true" class="bi bi-${icon}"></i><strong>${n}</strong><span>${title}</span><i aria-hidden="true" class="bi bi-arrow-up-right"></i></a>`).join('')}</div>
 <div class="split"><section class="gp-panel"><div class="barline"><h2>Penjualan 7 hari</h2>${nav('laporan','Laporan')}</div>
 <strong style="font-size:1.55rem">${rp(totals.reduce((a,b)=>a+b,0))}</strong>
 <div class="chart">${week.map((d,i)=>`<button onclick="location.hash='laporan/${d}'" title="${dateText(d)} · ${rp(totals[i])}"><span>${totals[i]===0?'0':Math.round(totals[i]/100)/10+'k'}</span><b style="height:${Math.abs(totals[i])/peak*73}%;${totals[i]<0?'background:#eb9090':''}"></b>${dateText(d,{weekday:'short'})}</button>`).join('')}</div></section>
 <section class="gp-panel"><div class="barline"><h2>Stok menipis</h2>${nav('produk/low','Lihat semua')}</div>
 ${low().slice(0,4).map(p=>`<div class="adminrow"><div><b>${esc(p.nama)}</b><small>${p.stok?'Sisa '+p.stok+' unit':'Stok habis'}</small></div><button class="mini" onclick="edit('produk',${p.id})">Isi stok <i aria-hidden="true" class="bi bi-plus-lg"></i></button></div>`).join('')||'<p class="sub">Semua produk aktif memiliki lebih dari 5 unit.</p>'}</section></div>
 <section class="gp-panel"><div class="barline"><h2>Transaksi terbaru</h2>${nav('laporan','Lihat laporan')}</div>${data.sales.slice(0,5).map(saleRow).join('')||empty}</section>`
}
function inventory(filter){
 const filters=page==='users'?{'':'Semua peran',...roles}:page==='produk'?{'':'Semua produk',low:'Stok ≤ 5',zero:'Habis',off:'Nonaktif'}:{'':'Semua layanan',...cats,off:'Tarif nonaktif'};
 $('#page').innerHTML=`${page==='layanan'?`<section class="gp-panel mb-4"><div class="barline"><h2>Pengaturan layanan</h2></div>${data.kategori.map(o=>`<div class="adminrow"><div><b>${esc(o.nama)}</b><small>${esc(o.deskripsi)}</small></div>${statusTag(o)}<button class="mini" onclick="edit('kategori',${o.id})">Atur</button></div>`).join('')}</section>`:''}
 <section class="gp-panel"><div class="tools"><label class="searchbox"><i aria-hidden="true" class="bi bi-search"></i><input type="search" id="search" placeholder="Cari ${labels[page]}" oninput="listing()"></label>
 <select class="form-select" id="filter" aria-label="Filter" onchange="listing()">${options(filters,filter)}</select>
 <button class="btn-pill" onclick="edit(page)"><i aria-hidden="true" class="bi bi-plus-lg"></i> Tambah ${labels[page]}</button></div><div id="items"></div></section>`;
 listing()
}
function listing(){
 const f=$('#filter').value,q=$('#search').value.trim().toLowerCase();
 $('#items').innerHTML=data[page].map(o=>{
 const user=page==='users',product=page==='produk';
 const title=user?o.name:product?o.nama:cats[o.service_id]+' · '+o.jenis+({bw:' · Hitam-putih',color:' · Berwarna'}[o.warna]||'');
 const info=user?[o.email,o.phone].filter(Boolean).join(' · '):product?rp(o.harga):rp(o.harga)+' / '+o.satuan;
 if(!(title+' '+info).toLowerCase().includes(q))return '';
 if(f&&!(user?f===o.role:f==='off'?!o.is_active:product?f==='low'?o.stok<=5&&o.is_active:o.stok===0:f==o.service_id))return '';
 return `<div class="adminrow"><div><b>${esc(title)}</b><small>${esc(info)}</small></div>${product?tag(o.stok+' unit',o.stok<=5?'warn':''):''}${user?tag(roles[o.role]):statusTag(o)}<div class="actions"><button class="mini" onclick="edit(page,${o.id})"><i aria-hidden="true" class="bi bi-pencil"></i> Edit</button>${user&&o.id===data.me?'':`<button class="mini delete" onclick="removeItem(${o.id})">Hapus</button>`}</div></div>`
 }).join('')||empty
}
function report(d){
 const valid=/^\d{4}-\d{2}-\d{2}$/.test(d)&&!isNaN(Date.parse(d));
 $('#page').innerHTML=`<section class="gp-panel"><form class="report-tools" onsubmit="event.preventDefault();calculate()">
 <label>Dari<input class="form-control" id="from" required type="date" value="${valid?d:data.today.slice(0,8)+'01'}"></label>
 <label>Sampai<input class="form-control" id="to" required type="date" value="${valid?d:data.today}"></label>
 <label>Metode<select class="form-select" id="method">${options({'':'Semua metode',...methods})}</select></label>
 <button class="btn-pill">Terapkan</button><button type="button" class="mini" onclick="report()">Bulan ini</button></form>
 <div id="results"></div></section>`;
 calculate()
}
function calculate(){
 const a=$('#from').value,b=$('#to').value,m=$('#method').value;
 if(a>b){notify('Tanggal akhir harus sama atau setelah tanggal awal.');return}
 rows=data.sales.filter(t=>t.time.slice(0,10)>=a&&t.time.slice(0,10)<=b&&(!m||t.metode===m));
 $('#results').innerHTML=`<div class="sumgrid">${Object.entries({'':'Omzet bersih',...methods}).map(([k,v])=>`<div>${v}<b>${rp(sum(rows.filter(t=>!k||t.metode===k)))}</b></div>`).join('')}</div>
 <div class="barline"><div><h2>${rows.length} transaksi</h2><small>${dateText(a)} – ${dateText(b)} · ${methods[m]||'Semua metode'} · WIB</small></div><div class="actions"><button class="mini" onclick="csv()"><i aria-hidden="true" class="bi bi-download"></i> Unduh CSV</button><button class="mini" onclick="window.print()"><i aria-hidden="true" class="bi bi-printer"></i> Cetak</button></div></div>${rows.map(saleRow).join('')||empty}`
}
function csv(){
 const table=[['Waktu WIB','Kode','Pelanggan','Metode','Jumlah (Rp)'],...rows.map(t=>[t.time,t.kode,t.name,methods[t.metode],t.jumlah]),['','','','Total',sum(rows)]];
 const content=table.map(r=>r.map(x=>typeof x==='number'?x:'"'+(/^[\s=+@-]/.test(x)?"'":'')+String(x).replaceAll('"','""')+'"').join(';')).join('\r\n');
 const link=document.createElement('a');link.href=URL.createObjectURL(new Blob(['\ufeff'+content],{type:'text/csv;charset=utf-8'}));link.download='GasPrint-penjualan.csv';link.click();setTimeout(()=>URL.revokeObjectURL(link.href),2000)
}
function edit(type,id){
 const o=data[type].find(o=>o.id===id)||{is_active:true,role:'kasir',stok:0};
 const field=(k,label,t='text',extra='required')=>`<label>${label}<input class="form-control" name="${k}" type="${t}" value="${esc(o[k])}" ${extra}></label>`;
 const select=(k,label,opts,attr='')=>`<label>${label}<select class="form-select" name="${k}" ${attr}>${options(opts,o[k])}</select></label>`;
 const active=select('is_active','Status',{1:'Aktif',0:'Nonaktif'});
 const price=field('harga','Harga (Rp)','number','min="0" required max="'+(type==='produk'?100000000:10000000)+'"');
 const pass='minlength="8" autocomplete="new-password" '+(id?'':'required');
 let html;
 if(type==='users'){
 html=field('name','Nama','text','required maxlength="100"')+field('email','Email','email','required maxlength="150"')+field('phone','Telepon','tel','maxlength="20"')+select('role','Peran',id===data.me?{admin:'Admin'}:roles)+field('password',id?'Kata sandi baru (opsional)':'Kata sandi · minimal 8 karakter','password',pass)+field('password_confirmation','Konfirmasi kata sandi','password',pass);
 }else if(type==='layanan'){
 html=select('service_id','Layanan',cats,'onchange="priceFields()"')+field('jenis','Ukuran kertas atau jenis jilid','text','required maxlength="50"')+select('warna','Warna',{bw:'Hitam-putih',color:'Berwarna'})+price+'<input type="hidden" name="satuan"><p class="sub" id="unit"></p>'+active
 }else{
 html=field('nama','Nama','text','required maxlength="'+(type==='produk'?120:50)+'"')+field('deskripsi','Deskripsi','text','maxlength="'+(type==='produk'?1000:255)+'"')+(type==='produk'?price+field('stok','Jumlah stok (unit)','number','min="0" max="100000" required')+(demo?'':field('foto','Foto produk (maksimal 2 MB)','file','accept="image/*"')):'')+active
 }
 const modal=$('#modal');
 modal.innerHTML=`<div class="barline"><h2>${id?'Edit':'Tambah'} ${labels[type]}</h2><button class="mini" aria-label="Tutup" onclick="$('#modal').close()">✕</button></div><form id="editor">${html}<div id="error" role="alert" class="text-danger mb-2"></div><div class="actions"><button class="btn-pill">Simpan</button><button class="mini" type="button" onclick="$('#modal').close()">Batal</button></div></form>`;
 if(type==='produk'&&id&&!demo)$('#editor').insertAdjacentHTML('beforeend','<input type="hidden" name="stok_awal" value="'+o.stok+'">');
 if(type==='layanan')priceFields();
 $('#editor').onsubmit=e=>{e.preventDefault();save(type,id,new FormData(e.target),id?'PUT':'POST')};
 modal.showModal()
}
function priceFields(){
 const fields=$('#editor').elements, print=category(fields.service_id.value).slug==='print';
 fields.warna.disabled=!print;fields.warna.parentNode.hidden=!print;
 fields.satuan.value=print?'halaman':'buku';$('#unit').textContent='Harga per '+fields.satuan.value
}
function removeItem(id){
 if(confirm('Hapus '+labels[page]+' ini? Data terkait transaksi akan dilindungi.'))save(page,id,new FormData(),'DELETE')
}
let busy=false;
async function save(type,id,form,verb){
 if(busy)return;
 busy=true;
 try{
 const o=Object.fromEntries(form);
 if(o.password!==o.password_confirmation)throw Error('Konfirmasi kata sandi tidak cocok.');
 if([o.name,o.nama,o.jenis].some(x=>x!==undefined&&!x.trim()))throw Error('Nama atau jenis wajib diisi.');
 if(demo){
 const list=data[type],i=list.findIndex(v=>v.id===id);
 if(verb==='DELETE')list.splice(i,1);
 else{
 if(type==='users'&&list.some(v=>v.id!==id&&v.email.toLowerCase()===o.email.toLowerCase()))throw Error('Email sudah dipakai.');
 delete o.password;delete o.password_confirmation;
 for(const k of ['harga','stok','service_id'])if(k in o)o[k]=Number(o[k]);
 if('is_active' in o)o.is_active=o.is_active==='1';
 o.id=id||Math.max(0,...list.map(v=>v.id))+1;
 if(id)list[i]=o;else list.unshift(o)
 }
 $('#modal').close();render();notify('Data demo diperbarui.');
 }else{
 form.set('_method',verb);
 const res=await fetch('/admin/'+type+(id?'/'+id:''),{method:'POST',headers:{Accept:'application/json','X-CSRF-TOKEN':$('meta[name=csrf-token]').content},body:form});
 if(!res.headers.get('content-type')?.includes('application/json'))throw Error('Periksa sesi login lalu muat ulang halaman.');
 const result=await res.json();
 if(!res.ok)throw Error(res.status>=500?'Data gagal disimpan. Coba lagi.':result.message);
 sessionStorage.setItem('adminNotice',result.message);location.reload()
 }
 }catch(e){if($('#modal').open)$('#error').textContent=e.message;else notify(e.message)}
 finally{busy=false}
}
let timer;
function notify(msg){
 clearTimeout(timer);$('#notice').textContent=msg;$('#notice').hidden=false;
 timer=setTimeout(()=>$('#notice').hidden=true,4000)
}
function render(){
 const [key,filter]=location.hash.slice(1).split('/');
 page=Object.hasOwn(pages,key)?key:'ringkasan';
 $('#links').innerHTML=Object.entries(pages).map(([k,v])=>`<a href="#${k}" class="${page===k?'active':''}">${v[2]}</a>`).join('');
 $('#date').textContent=(demo?'Demo offline · ':'')+dateText(data.today,{weekday:'long',day:'numeric',month:'long',year:'numeric'});
 $('#heading').innerHTML=pages[page][0]+' <span class="gp-fade">'+pages[page][1]+'.</span>';
 if(page==='ringkasan')overview();else if(page==='laporan')report(filter);else inventory(filter);
 scrollTo(0,0)
}
let version=0;
async function syncDashboard(navigate=false){
 if(demo){if(navigate)render();return}
 if(!navigate&&(document.hidden||busy||$('#modal').open||!['ringkasan','laporan'].includes(page)))return;
 const ticket=++version;
 try{
  const response=await fetch('/admin',{headers:{Accept:'application/json'},cache:'no-store'});
  if(ticket!==version)return;
  if([401,403].includes(response.status)){location.replace('/dashboard');return}
  if(!response.ok)throw Error();
  const latest=await response.json();
  if(ticket!==version||busy||$('#modal').open)return;
  const changed=JSON.stringify(data)!==JSON.stringify(latest);
  Object.assign(data,latest);
  cats=Object.fromEntries(data.kategori.map(c=>[c.id,c.nama]));
  if(navigate)render();
  else if(changed&&page==='ringkasan')overview();
  else if(changed&&page==='laporan'&&$('#from').value&&$('#to').value)calculate();
 }catch{
  if(navigate)render();
  notify('Data belum diperbarui. Periksa koneksi.');
 }
}
window.onhashchange=()=>syncDashboard(true);
if(!demo){
 setInterval(()=>syncDashboard(),15000);
 window.addEventListener('focus',()=>syncDashboard());
}
window.addEventListener('click',e=>{if($('.account')&&!e.target.closest('.account'))$('.account').open=false});
render();
if(!demo&&sessionStorage.getItem('adminNotice')){notify(sessionStorage.getItem('adminNotice'));sessionStorage.removeItem('adminNotice')}

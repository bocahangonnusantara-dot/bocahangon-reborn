@include('layanan.components.form-akta-style')
<div id="m2a">
<script>
(function(){
 const root=document.getElementById('m2a');
 let dirty=false;
 const mark=e=>{if(e.isTrusted)dirty=true;};
 root.addEventListener('input',mark,true);
 root.addEventListener('change',mark,true);
 root.addEventListener('click',e=>{
   if(!e.isTrusted)return;
   const b=e.target.closest('button');
   if(b&&!b.matches('[data-m2-action],#m3-save'))dirty=true;
 },true);
 window.addEventListener('beforeunload',e=>{
   if(dirty&&root.dataset.r1dSaved!=='1'){e.preventDefault();e.returnValue='';}
 });
})();
</script>

    <p class="m2-mode"><strong>Mode Master / Pengujian</strong> — data dummy disimpan sebagai draft pengujian dan bukan nomor akta resmi.</p>
    <div class="m2-stats"><div class="m2-stat">Bagian formulir<strong>11</strong></div><div class="m2-stat">Bagian tersedia<strong>11</strong></div><div class="m2-stat">Dalam pengembangan<strong>0</strong></div></div>
    <style id="enotarius-accordion-toolbar-polish">
#ap3 .toolbar, #m2a .m2-toolbar { display:flex !important; align-items:center; justify-content:flex-start !important; flex-wrap:wrap; gap:8px; width:100%; box-sizing:border-box; }
#ap3 .toolbar > strong, #m2a .m2-toolbar > strong { flex:1 1 auto; margin:0; }
#ap3 .toolbar > div { display:flex; flex-wrap:wrap; gap:8px; justify-content:flex-end; margin-left:auto; }
#ap3 .toolbar button, #m2a .m2-toolbar button { margin:0 !important; white-space:nowrap; flex:0 0 auto; }
#m2a .m2-toolbar > button[data-m2-action="open"] { margin-left:auto !important; }
@media(max-width:480px) { #ap3 .toolbar > strong, #m2a .m2-toolbar > strong { flex-basis:100%; } }
</style>
<div class="m2-toolbar"><strong>Formulir Akta</strong>
        <button type="button" data-m2-action="open">Buka Semua</button>
        <button type="button" data-m2-action="close">Tutup Semua</button>
    </div>
    @include('layanan.components.akta-shared.informasi-order')
    @include('layanan.components.akta-shared.kepala-akta')
    @include('layanan.components.akta-shared.identitas-pejabat')
    @include('layanan.components.akta-shared.penghadap')
    <details><summary><span class="m2-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 21h18 M5 21V3h14v18 M9 7h1 M14 7h1 M9 12h1 M14 12h1 M10 21v-5h4v5"/></svg></span><span class="m2-heading"><span>05. Nama dan Kedudukan Perseroan</span><small>Identitas dan jangka waktu perseroan</small></span><span class="m2-status">Tersedia</span></summary><div class="m2-grid"><label>Nama Perseroan<input id="m2b-pt" placeholder="PT ABC" required maxlength="200"></label><label>Provinsi<select id="m2b-pt-provinsi" required><option value="">Pilih provinsi</option></select></label><label>Kabupaten / Kota<select id="m2b-kedudukan" required disabled><option value="">Pilih kabupaten / kota</option></select></label><label>Jangka waktu<select id="m2b-duration"><option value="unlimited">Tidak terbatas</option><option value="limited">Terbatas</option></select></label><label id="m2b-years-label" hidden>Jumlah tahun<input id="m2b-years" type="number" min="1" step="1" disabled></label></div></details>
    <details><summary><span class="m2-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 7h18v14H3z M8 7V3h8v4 M3 13h18"/></svg></span><span class="m2-heading"><span>06. Maksud dan Tujuan serta Kegiatan Usaha</span><small>Klasifikasi kegiatan usaha KBLI 2025</small></span><span class="m2-status">Tersedia</span></summary>@include('layanan.components.akta-shared.kbli-picker')</details>
    <details><summary><span class="m2-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 5h18v15H3z M3 9h18 M15 14h3"/></svg></span><span class="m2-heading"><span>07. Permodalan Perseroan</span><small>Modal dasar dan modal disetor</small></span><span class="m2-status">Tersedia</span></summary><div class="m2b-body" id="m2c-capital"><div class="m2-grid"><label>Modal dasar (Rp)<input id="m2c-base" inputmode="numeric" placeholder="1.000.000.000"></label><label>Nilai nominal per saham (Rp)<input id="m2c-unit" inputmode="numeric" placeholder="1.000.000"></label><label>Jumlah saham modal dasar<input id="m2c-base-count" readonly></label><label>Modal ditempatkan dan disetor (%)<input id="m2c-percent" inputmode="decimal" value="25"></label><label>Modal ditempatkan dan disetor (Rp)<input id="m2c-paid" readonly></label><label>Jumlah saham disetor<input id="m2c-paid-count" readonly></label></div><p id="m2c-cap-msg" role="status"></p></div></details>
    <details><summary><span class="m2-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3v9h9 M21 15A9 9 0 1 1 9 3"/></svg></span><span class="m2-heading"><span>08. Susunan Pemegang Saham</span><small>Kepemilikan dan jumlah saham</small></span><span class="m2-status">Tersedia</span></summary><div class="m2b-body" id="m2c-holders"><p>Pilih pemegang saham dari Bagian 04. Pihak yang diwakili dapat disimpan sebagai draft.</p><div class="m2c-scroll"><table class="m2c-table"><thead><tr><th>Pemegang saham</th><th>Jumlah saham</th><th>Nilai saham (Rp)</th><th>Kepemilikan</th><th>Aksi</th></tr></thead><tbody id="m2c-rows"></tbody><tfoot><tr><th>Total</th><td id="m2c-total-count"></td><td id="m2c-total-value"></td><td id="m2c-total-percent"></td><td></td></tr></tfoot></table></div><button type="button" id="m2c-add">+ Tambah Pemegang Saham</button><p id="m2c-msg" role="status"></p></div></details>
    <details><summary><span class="m2-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3h5v5h-5z M14 8v5 M5 13h14 M5 13v4 M19 13v4 M2 17h6v5H2z M16 17h6v5h-6z"/></svg></span><span class="m2-heading"><span>09. Susunan Direksi dan Dewan Komisaris</span><small>Susunan pengurus perseroan</small></span><span class="m2-status">Tersedia</span></summary><div class="m2b-body" id="m2d-board"><p>Pilih penghadap atau masukkan identitas pengurus lain (data uji).</p><h3>A. Susunan Direksi</h3><div class="m2c-scroll"><table class="m2c-table"><thead><tr><th>No.</th><th>Nama / Identitas</th><th>Jabatan</th><th>Aksi</th></tr></thead><tbody id="m2d-direksi"></tbody></table></div><button type="button" id="m2d-add-direksi">+ Tambah Direksi</button><h3>B. Susunan Dewan Komisaris</h3><div class="m2c-scroll"><table class="m2c-table"><thead><tr><th>No.</th><th>Nama / Identitas</th><th>Jabatan</th><th>Aksi</th></tr></thead><tbody id="m2d-komisaris"></tbody></table></div><button type="button" id="m2d-add-komisaris">+ Tambah Komisaris</button><p id="m2d-msg" role="status"></p></div></details>
    @include('layanan.components.akta-shared.saksi')
    @include('layanan.components.akta-shared.penutup')
<div style="padding:20px;background:white;border:1px solid #dce5ef;border-radius:12px;margin-top:16px"><h3>Penyelesaian Formulir</h3><p>Data disimpan sebagai draft pengujian.</p><button type="button" id="m3-save" data-url="{{ route('layanan.akta-drafts.store') }}" data-csrf="{{ csrf_token() }}" style="background:#20334f;color:white;padding:12px 24px;border-radius:8px">Simpan &amp; Preview</button><p id="m3-msg" role="status"></p></div>
</div>
<script>
(function () {
    const root = document.getElementById('m2a');
    if (!root) return;
    root.querySelectorAll('[data-m2-action]').forEach(button => button.addEventListener('click', () => {
        root.querySelectorAll('details').forEach(section => { section.open = button.dataset.m2Action === 'open'; });
    }));
    const date = root.querySelector('#m2-tanggal');
    const day = root.querySelector('#m2-hari');
    const format = root.querySelector('#m2-format');
    function updateDay() {
        day.value = ''; format.textContent = '';
        if (!date.value || !/^\d{2}-\d{2}-\d{4}$/.test(date.value) || !date.validity.valid) return;
        const parts = date.value.split('-');
        const d = new Date(parts.slice().reverse().join('-') + 'T00:00:00Z');
        if (Number.isNaN(d.getTime())) return;
        day.value = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][d.getUTCDay()];
        format.textContent = '';
    }
    date.addEventListener('input', updateDay);
    date.addEventListener('change', updateDay);
    updateDay();
})();
</script>
<style>
#m2a .m2b-body{padding:20px}#m2a .m2b-card{border:1px solid #dce5ef;border-radius:10px;margin:12px 0;background:#f8fafc}#m2a .m2b-head{display:flex;align-items:center;justify-content:space-between;padding:12px 20px;border-bottom:1px solid #dce5ef}#m2a [hidden]{display:none!important}#m2a button:disabled{opacity:.45;cursor:not-allowed}#m2a textarea{width:100%;box-sizing:border-box;border:1px solid #b8c7d9;border-radius:8px;padding:11px;font:inherit}#m2a .m2b-wide{grid-column:1/-1}#m2a .m2-touched:invalid{border-color:#b77979} #m2a select:invalid:not(.m2-touched),#m2a input:invalid:not(.m2-touched){border-color:#b8c7d9} #m2b-kbli-dialog{width:min(1050px,92vw);max-height:88vh;padding:0;border:1px solid #cbd5e1;border-radius:14px;color:#20334f;background:white} #m2b-kbli-dialog::backdrop{background:#14243b99} #m2b-kbli-dialog[open]{display:flex;flex-direction:column} #m2b-kbli-dialog .m2b-modal-head,#m2b-kbli-dialog .m2b-modal-foot{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px;background:#edf2f7} #m2b-kbli-dialog .m2b-modal-body{overflow:auto;padding:20px;min-height:0} #m2b-kbli-dialog .m2b-category{display:block;width:100%;text-align:left;margin:8px 0;padding:14px} #m2b-kbli-dialog .m2b-kbli-item{border:1px solid #dce5ef;border-radius:8px;padding:12px;margin:8px 0} #m2b-kbli-dialog .m2b-kbli-item label{display:flex;align-items:center;gap:12px} #m2b-kbli-dialog input[type=checkbox]{width:auto;min-height:0} #m2b-kbli-dialog .m2b-kbli-item p{white-space:pre-wrap}
#m2a #m2b-kbli-dialog{position:fixed;inset:0;margin:auto;width:min(1120px,94vw);height:min(760px,88vh);max-height:88vh;box-shadow:0 24px 80px #14243b55;box-sizing:border-box}
#m2a #m2b-kbli-dialog .m2b-modal-head{background:#20334f;color:#fff;padding:16px 22px;flex-shrink:0}
#m2a #m2b-kbli-title{font-size:20px;font-weight:700;margin:0;color:#fff}
#m2a #m2b-kbli-dialog .m2b-modal-body{flex:1;min-height:0;background:#f4f7fb;padding:20px 24px;overscroll-behavior:contain}
#m2a #m2b-kbli-dialog .m2b-modal-foot{flex-shrink:0;background:#fff;border-top:1px solid #dce5ef;padding:14px 22px}
#m2a #m2b-add-kbli:not(:disabled){background:#20334f;color:white;border-color:#20334f}
#m2a #m2b-kbli-info{margin:14px 0 10px;font-weight:600;color:#52657d}
#m2a #m2b-back-kbli:not([hidden]){margin-top:10px}
#m2a #m2b-kbli-dialog .m2b-category{display:flex;align-items:center;gap:14px;background:#fff;border:1px solid #dce5ef;padding:10px 14px;min-height:56px;text-align:left;white-space:normal}
#m2a #m2b-kbli-dialog .m2b-category:hover{background:#eaf0fa;border-color:#8fa8ce}
#m2a .m2b-cat-code,#m2a .m2b-code-badge{display:inline-flex;align-items:center;justify-content:center;background:#eaf0fa;color:#365c91;border-radius:7px;padding:8px 12px;font-weight:700;flex-shrink:0}
#m2a .m2b-cat-name,#m2a .m2b-code-title{flex:1;min-width:0;text-align:left;overflow-wrap:anywhere}
#m2a .m2b-cat-arrow{margin-left:auto;color:#64748b;font-size:24px}
#m2a #m2b-kbli-dialog .m2b-kbli-item{background:#fff;padding:12px 14px;margin:8px 0;border-radius:10px}
#m2a #m2b-kbli-dialog .m2b-kbli-item label{display:flex;flex-direction:row;align-items:center;justify-content:flex-start;text-align:left;gap:12px;cursor:pointer}
#m2a #m2b-kbli-dialog .m2b-kbli-item input[type=checkbox]{appearance:auto;width:18px;height:18px;min-height:0;flex:0 0 18px;margin:0;accent-color:#365c91;padding:0}
#m2a #m2b-kbli-dialog .m2b-kbli-item details{margin:8px 0 0 30px;border:0;box-shadow:none;background:transparent;padding:0}
#m2a #m2b-kbli-dialog .m2b-kbli-item details summary{padding:7px 10px;min-height:0;font-size:13px;font-weight:500;color:#365c91;background:#f4f7fb;border-radius:6px;box-shadow:none}
#m2a #m2b-kbli-dialog .m2b-kbli-item details p{margin:6px 10px 12px;line-height:1.55}
@media(max-width:600px){#m2a #m2b-kbli-dialog .m2b-modal-body{padding:12px}#m2a #m2b-kbli-dialog .m2b-modal-head,#m2a #m2b-kbli-dialog .m2b-modal-foot{padding:10px}#m2a #m2b-kbli-dialog .m2b-kbli-item label{flex-wrap:wrap}#m2a .m2b-code-title{flex-basis:100%}}
 #m2a .m2r-table{overflow:auto;margin-top:12px} #m2a .m2r-table table{width:100%;border-collapse:collapse} #m2a .m2r-table th,#m2a .m2r-table td{padding:12px;border:1px solid #dce5ef;text-align:left;vertical-align:top;white-space:pre-wrap} #m2a .m2r-table th{background:#edf2f7}
</style>
<script>
(function(){
const root=document.getElementById('m2a'); if(!root)return;
const q=s=>root.querySelector(s), persons=q('#m2b-persons'), kblis=q('#m2b-kblis'); let serial=0;
const rows=()=>Array.from(persons.children), f=(r,k)=>r.querySelector('[data-field="'+k+'"]');
function refresh(){rows().forEach((r,i)=>{r.querySelector('[data-person-title]').textContent='Penghadap '+(i+1);r.querySelector('[data-remove]').disabled=rows().length<=2;const foreign=f(r,'warga').value==='Asing';f(r,'nik').disabled=foreign;f(r,'nik').required=!foreign;f(r,'paspor').disabled=!foreign;f(r,'paspor').required=foreign;r.querySelector('[data-passport]').hidden=!foreign;});}
function addPerson(){const r=q('#m2b-person-template').content.firstElementChild.cloneNode(true);do{serial++;}while(rows().some(x=>x.dataset.personId===String(serial)));r.dataset.personId=String(serial);persons.append(r);refresh();}
q('#m2b-add-person').addEventListener('click',addPerson);persons.addEventListener('click',e=>{const b=e.target.closest('[data-remove]');if(b&&rows().length>2){b.closest('article').remove();refresh();}});persons.addEventListener('change',refresh);persons.addEventListener('input',e=>{if(e.target.dataset.field==='nama')refresh();});addPerson();addPerson();
function duration(){const limited=q('#m2b-duration').value==='limited';q('#m2b-years-label').hidden=!limited;q('#m2b-years').disabled=!limited;q('#m2b-years').required=limited;}q('#m2b-duration').addEventListener('change',duration);duration();

})();
</script>
<script>
(function(){
const root=document.getElementById('m2a'); if(!root)return;
const q=s=>root.querySelector(s), persons=q('#m2b-persons');
const urls={provinces:@json(route('wilayah.provinces')),regencies:@json(route('wilayah.regencies',['provinceId'=>'__ID__'])),districts:@json(route('wilayah.districts',['regencyId'=>'__ID__'])),villages:@json(route('wilayah.villages',['districtId'=>'__ID__']))};
const cache=new Map();
async function load(url){if(!cache.has(url)){cache.set(url,fetch(url,{headers:{Accept:'application/json'}}).then(r=>{if(!r.ok)throw Error('HTTP '+r.status);return r.json()}).then(a=>{if(!Array.isArray(a))throw Error('Data tidak valid');return a}).catch(e=>{cache.delete(url);throw e}));}return cache.get(url)}
function chain(fields,shared){let generation=0;const keys=['provinces','regencies','districts','villages'];const ready=fields.map(()=>false);function sync(){fields.forEach((el,i)=>el.disabled=shared()||!ready[i]);}async function fill(i,parent){const token=++generation;for(let j=i;j<fields.length;j++){ready[j]=false;fields[j].replaceChildren(new Option('Pilih wilayah',''));}sync();try{const data=await load(i?urls[keys[i]].replace('__ID__',encodeURIComponent(parent)):urls.provinces);if(token!==generation)return;data.forEach(x=>fields[i].add(new Option(x.name,String(x.id))));ready[i]=true;sync();}catch(e){if(token===generation){fields[i].replaceChildren(new Option('Gagal memuat - klik untuk ulang',''));ready[i]=true;sync();fields[i].onclick=()=>{fields[i].onclick=null;fill(i,parent);};}}}fields.forEach((el,i)=>el.addEventListener('change',()=>{if(i+1<fields.length){if(el.value)fill(i+1,el.value);else{generation++;for(let j=i+1;j<fields.length;j++){ready[j]=false;fields[j].replaceChildren(new Option('Pilih wilayah',''));}sync();}}}));fill(0);return sync;}
const initialized=new WeakMap();function init(){Array.from(persons.children).forEach(r=>{if(!initialized.has(r)){const f=k=>r.querySelector('[data-field="'+k+'"]');initialized.set(r,chain(['provinsi','kabupaten','kecamatan','desa'].map(f),()=>false));}initialized.get(r)();});}new MutationObserver(init).observe(persons,{childList:true});persons.addEventListener('change',init);init();chain([q('#m2b-pt-provinsi'),q('#m2b-kedudukan')],()=>false);
function dateCheck(el){const m=/^(\d{2})-(\d{2})-(\d{4})$/.exec(el.value);let valid=!el.value;if(m){const iso=m[3]+'-'+m[2]+'-'+m[1], d=new Date(iso+'T00:00:00Z');valid=+m[3]>=1900&&!isNaN(d)&&d.toISOString().slice(0,10)===iso;}el.setCustomValidity(valid?'':'Gunakan tanggal valid dd-mm-yyyy');}root.addEventListener('input',e=>{if(e.target.matches('#m2-tanggal,[data-field="tanggal"]'))dateCheck(e.target);},true);root.addEventListener('focusout',e=>{if(e.target.matches('input,select,textarea'))e.target.classList.add('m2-touched');});
@include('layanan.components.akta-shared.kbli-engine-js')
})();
</script>
<style>#m2a .m2c-scroll{overflow-x:auto;margin:14px 0}#m2a .m2c-table{width:100%;border-collapse:collapse;min-width:700px}#m2a .m2c-table th,#m2a .m2c-table td{padding:12px;border:1px solid #dce5ef;text-align:left}#m2a .m2c-table th{background:#edf2f7}#m2a .m2c-table select{min-width:190px}#m2a .m2c-table input{min-width:110px}#m2a #m2c-msg{padding:12px;background:#fff4e5;border-radius:8px}#m2a #m2c-msg[data-valid=true]{background:#eaf5ee;color:#23623c}</style>
<script>
(function(){
const root=document.getElementById('m2a'), q=id=>root.querySelector('#'+id), body=q('m2c-rows'), persons=q('m2b-persons');
const fmt=n=>n.toLocaleString('id-ID'), parse=s=>/^\d+$/.test(s.replace(/\./g,''))?BigInt(s.replace(/\./g,'')):0n;
const base=q('m2c-base'), unit=q('m2c-unit'), percent=q('m2c-percent');
function money(input){input.addEventListener('input',()=>{const raw=input.value.replace(/\./g,'');if(/^\d{0,18}$/.test(raw)) {input.value=raw?fmt(BigInt(raw)):'';input.setCustomValidity('');}else input.setCustomValidity('Masukkan bilangan bulat maksimal 18 digit.');calc();});}
function pct(n,d){return d>0n?(fmt(n*10000n/d/100n)+','+String(n*10000n/d%100n).padStart(2,'0')).replace(/,00$/,'').replace(/(,\d)0$/,'$1')+'%':'—';}
function calc(){const m=parse(base.value),u=parse(unit.value),p=percent.value.trim().replace(',','.');const match=/^(\d{1,3})(?:\.(\d{1,2}))?$/.exec(p);const bp=match?BigInt(match[1])*100n+BigInt((match[2]||'').padEnd(2,'0')):0n;const ok=base.validity.valid&&unit.validity.valid&&m>0n&&u>0n&&m%u===0n&&bp>=2500n&&bp<=10000n&&m*bp%10000n===0n&&(m*bp/10000n)%u===0n;const paid=ok?m*bp/10000n:0n; q('m2c-base-count').value=m>0n&&u>0n&&m%u===0n?fmt(m/u):'';q('m2c-paid').value=ok?fmt(paid):'';q('m2c-paid-count').value=ok?fmt(paid/u):'';q('m2c-cap-msg').textContent=ok?'Permodalan sesuai.':'Isi modal dan nominal saham yang habis dibagi, serta persentase 25–100% yang menghasilkan saham bulat.';let total=0n, valid=ok, ids=new Set();for(const r of body.rows){const sel=r.cells[0].firstChild, inp=r.cells[1].firstChild, n=parse(inp.value);const source=r.querySelector('.m3e-source')?.value||'penghadap';const identityOk=!!sel.value&&!!sel.selectedOptions[0];if(!identityOk||!sel.value||ids.has(sel.value)||n<=0n||!inp.validity.valid)valid=false;ids.add(sel.value);total+=n;r.cells[2].textContent=fmt(n*u);r.cells[3].textContent=pct(n*u,paid);}q('m2c-total-count').textContent=fmt(total);q('m2c-total-value').textContent=fmt(total*u);q('m2c-total-percent').textContent=pct(total*u,paid);valid=valid&&body.rows.length>=2&&total*u===paid;q('m2c-msg').textContent=valid?'Susunan saham sesuai dengan modal disetor.':'Belum sesuai: pilih minimal dua pemegang saham berbeda dan cocokkan total saham dengan modal disetor.';q('m2c-msg').dataset.valid=String(valid);}
function refresh(){const caps=new Map((root.m3eReadCapacities?.()||[]).map(x=>[x.penghadap_id,x.kapasitas]));const reps=new Map((root.m3eReadRepresentations?.()||[]).map(x=>[x.penghadap_id,x.pihak]));for(const r of body.rows){const sel=r.cells[0].firstChild,old=sel.value;sel.replaceChildren(new Option('Pilih pemegang saham',''));Array.from(persons.children).forEach((x,i)=>{const id=x.dataset.personId,name=x.querySelector('[data-field="nama"]').value.trim(),c=caps.get(id)||[];if(name&&(!c.length||c.includes('self')))sel.add(new Option('Penghadap '+(i+1)+' — '+name+(c.length?' (diri sendiri)':' (draft lama / belum ditentukan)'),id));for(const p of reps.get(id)||[]){if(p.nama&&p.identitas&&c.includes(p.jenis))sel.add(new Option((p.jenis==='corporate'?'Badan hukum':'Perorangan')+' — '+p.nama+' (diwakili '+(name||'Penghadap '+(i+1))+')','rep:'+id+':'+p.id));}});sel.value=old;}calc();}
function add(){const r=body.insertRow(),sel=document.createElement('select'),inp=document.createElement('input'),btn=document.createElement('button');sel.setAttribute('aria-label','Pemegang saham');inp.setAttribute('aria-label','Jumlah saham');inp.inputMode='numeric';btn.type='button';btn.textContent='Hapus';r.insertCell().append(sel);r.insertCell().append(inp);r.insertCell();r.insertCell();r.insertCell().append(btn);sel.addEventListener('change',calc);money(inp);btn.addEventListener('click',()=>{r.remove();calc();});refresh();}
money(base);money(unit);percent.addEventListener('input',calc);q('m2c-add').addEventListener('click',add);persons.addEventListener('input',refresh);persons.addEventListener('change',refresh);new MutationObserver(refresh).observe(persons,{childList:true,subtree:true});add();add();
})();
</script>

<style>#m2d-board h3{margin:22px 0 8px;font-weight:700}#m2d-board .m2d-other{display:grid;gap:8px;margin-top:10px}#m2d-board .m2d-other[hidden]{display:none}#m2d-msg{margin-top:16px;padding:12px;border-radius:8px;background:#fff4e5}#m2d-msg[data-valid=true]{background:#eaf5ee;color:#23623c}</style>
<script>
(function(){
const root=document.getElementById('m2a'),q=id=>root.querySelector('#'+id),persons=q('m2b-persons'),board=q('m2d-board');
const roles={direksi:['Presiden Direktur','Wakil Presiden Direktur','Direktur Utama','Wakil Direktur Utama','Direktur Independen','Direktur','Wakil Direktur'],komisaris:['Presiden Komisaris','Wakil Presiden Komisaris','Komisaris Utama','Wakil Komisaris Utama','Komisaris Independen','Komisaris','Wakil Komisaris']};
const rows=k=>Array.from(q('m2d-'+k).rows),all=()=>Object.keys(roles).flatMap(rows);
const sources={penghadap:'Dari Penghadap',diwakili:'Perorangan yang Diwakili',database:'Database Klien Perorangan',manual:'Input Manual'};
const labels={sapaan:'Sapaan',nama:'Nama lengkap',gelar:'Gelar',warga:'Kewarganegaraan',lahir:'Tempat lahir',tanggal:'Tanggal lahir (dd-mm-yyyy)',pekerjaan:'Pekerjaan',nik:'NIK',paspor:'Paspor',jalan:'Alamat jalan',rt:'RT',rw:'RW',kode_pos:'Kode pos'};
const keys=['provinsi','kabupaten','kecamatan','desa'];
const urls=[@json(route('wilayah.provinces')),@json(route('wilayah.regencies',['provinceId'=>'__ID__'])),@json(route('wilayah.districts',['regencyId'=>'__ID__'])),@json(route('wilayah.villages',['districtId'=>'__ID__']))];
const base=@json(route('layanan.akta-referensi.klien.index')),detail=@json(route('layanan.akta-referensi.klien.show',['id'=>123456789]));
const el=(tag,text)=>{const e=document.createElement(tag);if(text!==undefined)e.textContent=text;return e;};
const btn=(text,fn)=>{const b=el('button',text);b.type='button';b.onclick=fn;return b;};
async function get(u){const r=await fetch(u,{headers:{Accept:'application/json'},cache:'no-store'});if(!r.ok)throw Error('HTTP '+r.status);return r.json();}
function options(kind){const out=[];for(const p of persons.children){const id=p.dataset.personId,n=p.querySelector('[data-field="nama"]').value; if(kind==='penghadap')out.push([id,n||'Penghadap '+id]);else for(const x of (root.m3eReadRepresentations?.()||[]).find(x=>x.penghadap_id===id)?.pihak||[])if(x.jenis==='individual'&&x.identitas&&x.nama)out.push(['rep:'+id+':'+x.id,x.nama+' (diwakili '+n+')']);}return out;}
function refresh(){for(const r of all()){const s=r.querySelector('.m2d-person'),v=s.value,kind=r.source.value;s.replaceChildren(new Option('Pilih pengurus',''));for(const [id,n] of options(kind))s.add(new Option(n,id));if(v&&!Array.from(s.options).some(o=>o.value===v))s.add(new Option('Referensi tidak tersedia',v));s.value=v;}validate();}
function validate(){const errors=[],seen=new Set();for(const k of Object.keys(roles)){const rr=rows(k),lead=k==='direksi'?'Direktur Utama':'Komisaris Utama';if(!rr.length)errors.push('Minimal satu '+k);if(rr.length>1&&rr.filter(r=>r.querySelector('.m2d-role').value===lead).length!==1)errors.push('Harus tepat satu '+lead);rr.forEach((r,i)=>{r.cells[0].textContent=i+1;const x=r.readBoard(),id=x.penghadap_id==='other'?(x.identitas_lain?.nik||x.identitas_lain?.paspor||''):x.penghadap_id;if(!id)errors.push('Lengkapi identitas pengurus.');if(id&&seen.has(id))errors.push('Pengurus duplikat.');if(id)seen.add(id);if(!x.jabatan)errors.push('Pilih jabatan.');});}const m=q('m2d-msg');m.dataset.valid=String(!errors.length);m.textContent=errors.join(' ')||'Susunan pengurus terisi (data uji).';}
function add(k){const r=q('m2d-'+k).insertRow();r.insertCell();const c=r.insertCell(),source=el('select'),s=el('select'),summary=el('p'),edit=btn('Detail Identitas',()=>editor(r)),search=btn('Pilih Klien Perorangan',()=>browse(r));r.source=source;r.identity=null;r.client=null;source.setAttribute('aria-label','Sumber identitas');for(const [id,n] of Object.entries(sources))source.add(new Option(n,id));s.className='m2d-person';c.append(source,s,search,edit,summary);const role=el('select');role.className='m2d-role';for(const x of roles[k])role.add(new Option(x,x));role.value=k==='direksi'?'Direktur':'Komisaris';r.insertCell().append(role);const remove=btn('Hapus',()=>{r.remove();validate();});remove.dataset.boardRemove='1';r.insertCell().append(remove);r.render=()=>{const local=['manual','database'].includes(source.value);s.hidden=local;edit.hidden=!local;search.hidden=source.value!=='database';summary.textContent=local?(r.identity?.nama||'Identitas belum diisi'):'';refresh();};source.onchange=()=>{if((r.identity||s.value)&&!confirm('Ganti sumber identitas pengurus?')){source.value=r.previous;return;}r.previous=source.value;r.identity=null;r.client=null;s.value='';r.render();};r.previous=source.value;r.readBoard=()=>({sumber_identitas:source.value,penghadap_id:['manual','database'].includes(source.value)?'other':s.value,jabatan:role.value,klien_id:r.client,identitas_lain:r.identity});r.restoreBoard=x=>{source.value=x.sumber_identitas||(x.penghadap_id==='other'?'manual':'penghadap');r.previous=source.value;r.identity=x.identitas_lain?structuredClone(x.identitas_lain):null;r.client=x.klien_id||null;r.render();if(x.penghadap_id!=='other'){if(x.penghadap_id&&!Array.from(s.options).some(o=>o.value===x.penghadap_id))s.add(new Option('Referensi tersimpan',x.penghadap_id));s.value=x.penghadap_id||'';}role.value=x.jabatan||'';validate();};r.render();}
function dialog(title){const d=el('dialog');d.className='m3e-rep-detail';const content=el('div'),msg=el('p');d.append(el('h3',title),msg,content,btn('Tutup',()=>d.close()));root.append(d);d.addEventListener('close',()=>d.remove(),{once:true});d.showModal();return {d,content,msg};}
async function browse(r){const {d,content,msg}=dialog('Pilih Klien Perorangan'),input=el('input'),list=el('div');input.placeholder='Cari nama atau NIK lengkap';let page=1,seq=0;async function load(p){const token=++seq;try{const u=new URL(base,location.href);u.searchParams.set('browse','1');u.searchParams.set('q',input.value);u.searchParams.set('page',p);const a=await get(u);if(!d.open||token!==seq)return;page=a.meta.page;list.replaceChildren();for(const x of a.data)list.append(btn(x.nama+' — '+(x.wilayah||''),async()=>{try{const data=(await get(detail.replace('123456789',encodeURIComponent(x.id)))).data;if(!d.open||String(data.klien_id)!==String(x.id))return;r.client=String(x.id);r.identity=data;r.render();d.close();editor(r);}catch(e){msg.textContent=e.message;}}));msg.textContent='Halaman '+page+' / '+a.meta.last_page;prev.disabled=page<=1;next.disabled=page>=a.meta.last_page;}catch(e){msg.textContent=e.message;}}const prev=btn('Sebelumnya',()=>load(page-1)),next=btn('Berikutnya',()=>load(page+1));content.append(input,btn('Cari',()=>load(1)),list,prev,next);load(1);}
async function editor(r){if(r.source.value==='database'&&!r.client){browse(r);return;}const {d,content,msg}=dialog('Identitas Pengurus'),data=r.identity||{},fields={},regions=[];content.className='m2-grid';function field(k,label,opts){const l=el('label',label),e=el(opts?'select':'input');if(opts)for(const x of opts)e.add(new Option(x||'Pilih',x));e.value=data[k]||({lahir:data.tempat_lahir,tanggal:data.tanggal_lahir,jalan:data.alamat}[k])||'';l.append(e);content.append(l);return e;}for(const [k,label] of Object.entries(labels))fields[k]=field(k,label,k==='sapaan'?['','Tuan','Nyonya','Nona']:k==='warga'?['','Indonesia','Asing']:null);fields.tanggal.placeholder='dd-mm-yyyy';for(const k of keys)regions.push(field(k,k,[]));let gen=0;const apply=btn('Terapkan Identitas',()=>{const x=Object.fromEntries(Object.entries(fields).map(([k,e])=>[k,e.value.trim()]));keys.forEach((k,i)=>x[k]={id:regions[i].value,nama:regions[i].selectedOptions[0]?.textContent||''});r.identity=x;r.render();d.close();});content.append(apply);async function fill(start,restore){const token=++gen;apply.disabled=true;for(let i=start;i<4;i++){regions[i].replaceChildren(new Option('Pilih wilayah',''));regions[i].disabled=true;}try{for(let i=start;i<4;i++){if(i&&!regions[i-1].value)break;const a=await get(urls[i].replace('__ID__',i?encodeURIComponent(regions[i-1].value):''));if(!d.open||token!==gen)return;for(const x of a)regions[i].add(new Option(x.name,String(x.id)));regions[i].disabled=false;if(!restore)break;const v=String(data[keys[i]]?.id||'');regions[i].value=v;if(v&&!regions[i].value)throw Error('Wilayah tersimpan tidak tersedia');}apply.disabled=false;}catch(e){msg.textContent=e.message;}}regions.forEach((e,i)=>e.onchange=()=>{if(i<3)fill(i+1,false);});await fill(0,true);}
for(const k of Object.keys(roles)){q('m2d-add-'+k).addEventListener('click',()=>add(k));add(k);}board.addEventListener('change',validate);persons.addEventListener('input',refresh);persons.addEventListener('change',refresh);new MutationObserver(refresh).observe(persons,{childList:true,subtree:true});root.m3BoardRefresh=refresh;
})();
</script>

<style>#m2e-msg{padding:12px;border-radius:8px;background:#fff4e5}#m2e-msg[data-valid=true]{background:#eaf5ee;color:#23623c}</style>
<script>
(function(){
const root=document.getElementById('m2e-witness'); if(!root)return;
const records={{ \Illuminate\Support\Js::from($witnessEmployees) }};
const cards=Array.from(root.querySelectorAll('[data-witness]'));
const selects=cards.map(c=>c.querySelector('.m2e-select'));
const required=['nama','tempat_lahir','tanggal_lahir','kewarganegaraan','pekerjaan','nik','provinsi','kabupaten','kecamatan','desa','jalan'];
selects.forEach(s=>records.forEach(r=>s.add(new Option(r.nama+' (ID '+r.id+')',r.id))));
function update(){const errors=[]; if(records.length<2)errors.push('Karyawan aktif kurang dari dua. Lengkapi Input Data Karyawan.');
 cards.forEach((c,i)=>{const s=selects[i],r=records.find(x=>x.id===s.value);const other=selects[1-i].value;
 Array.from(s.options).forEach(o=>o.disabled=!!o.value&&o.value===other&&o.value!==s.value);
 c.querySelectorAll('[data-witness-field]').forEach(el=>el.value=r?(r[el.dataset.witnessField]??''):'');
 if(!r){errors.push('Pilih saksi '+(i+1)+'.');return;}
 if(!c.querySelector('.m2e-sapaan').value)errors.push('Pilih sapaan saksi '+(i+1)+'.');
 if(required.some(k=>!String(r[k]??'').trim())||!/^\d{16}$/.test(r.nik??''))errors.push('Identitas saksi '+(i+1)+' belum lengkap atau NIK tidak valid. Perbaiki pada Input Data Karyawan.');
 });
 if(selects[0].value&&selects[0].value===selects[1].value)errors.push('Kedua saksi harus berbeda.');
 const msg=document.getElementById('m2e-msg');msg.dataset.valid=String(!errors.length);msg.textContent=errors.length?errors.join(' '):'Identitas dua saksi lengkap (data uji). Kelayakan hukum tetap perlu diperiksa.';
}
root.addEventListener('change',update);update();
})();
</script>


<script>
(function(){
const root=document.getElementById('m2a'), q=id=>document.getElementById(id), v=id=>q(id).value, rows=id=>Array.from(q(id).rows), fields=(r,a)=>Object.fromEntries(Array.from(r.querySelectorAll('['+a+']')).map(e=>[e.getAttribute(a),e.tagName==='SELECT'&&['provinsi','kabupaten','kecamatan','desa'].includes(e.getAttribute(a))?{id:e.value,nama:e.value?e.selectedOptions[0].textContent:''}:e.value]));
const button=q('m3-save'), msg=q('m3-msg'); let uuid=crypto.randomUUID();
const editing=new URLSearchParams(location.search).has('edit_draft');
if(editing)button.disabled=true;
function wilayah(id){const e=q(id);return {id:e.value,nama:e.value?e.selectedOptions[0].textContent:''};}
function board(id){return rows(id).map(r=>r.readBoard());}
button.addEventListener('click',async()=>{if(button.disabled||(editing&&root.dataset.editPhase!=='ready'))return;button.disabled=true;let saved=false;let status=0;const swal=window.eNotariusAktaSwal;try{
if(!swal||typeof swal.fire!=='function')throw Error('Notifikasi belum siap. Muat ulang halaman.');
const confirmation=await swal.fire({icon:'question',title:editing?'Simpan Perubahan?':'Simpan Draft?',text:editing?'Perubahan disimpan pada draft yang sama.':'Data disimpan sebagai draft pengujian.',showCancelButton:true,confirmButtonText:editing?'Ya, Simpan Perubahan':'Ya, Simpan',cancelButtonText:'Batal',reverseButtons:true});
if(!confirmation.isConfirmed){button.disabled=false;return;}
msg.textContent='Menyimpan...';swal.fire({title:'Menyimpan...',text:'Mohon tunggu.',allowOutsideClick:false,allowEscapeKey:false,showConfirmButton:false,didOpen:()=>swal.showLoading()});


const notaris=root.querySelectorAll(':scope > details')[2].querySelectorAll('input');

const data={informasi_order:{mode:'master'},kepala_akta:{judul:'PENDIRIAN PERSEROAN TERBATAS',nomor:v('m2-nomor'),tanggal:v('m2-tanggal'),hari:v('m2-hari'),pukul:v('m2-pukul'),zona:v('m2-zona')},notaris:{nama:notaris[0].value,kedudukan:notaris[1].value},penghadap:Array.from(q('m2b-persons').children).map(r=>({id:r.dataset.personId,klien_id:r.dataset.klienId||null,...fields(r,'data-field')})),perseroan:{nama:v('m2b-pt'),provinsi:wilayah('m2b-pt-provinsi'),kedudukan:wilayah('m2b-kedudukan'),jangka_waktu:v('m2b-duration'),tahun:v('m2b-years')},kbli:rows('m2b-kblis').filter(r=>r.cells.length===4).map(r=>({kode:r.cells[0].textContent})),permodalan:Object.fromEntries(['base','unit','base-count','percent','paid','paid-count'].map((k,i)=>[['modal_dasar','nominal_saham','jumlah_saham_dasar','persen_disetor','modal_disetor','jumlah_saham_disetor'][i],v('m2c-'+k)])),pemegang_saham:rows('m2c-rows').map(r=>({penghadap_id:r.cells[0].querySelector('select').value,jumlah_saham:r.cells[1].querySelector('input').value,nilai:r.cells[2].textContent,persentase:r.cells[3].textContent})),pengurus:{direksi:board('m2d-direksi'),komisaris:board('m2d-komisaris')},saksi:Array.from(root.querySelectorAll('[data-witness]')).map(r=>({karyawan_id:r.querySelector('.m2e-select').value,sapaan:r.querySelector('.m2e-sapaan').value})),penutup_akta:{tempat:v('m2e-place'),pembacaan:v('m2e-reading'),catatan_tanda_tangan:v('m2e-signing'),renvoi:v('m2e-renvoi')}};
const caps=new Map(root.m3eReadCapacities().map(x=>[x.penghadap_id,x.kapasitas]));
const reps=new Map(root.m3eReadRepresentations().map(x=>[x.penghadap_id,x.pihak]));
for(const person of data.penghadap){person.kapasitas=caps.get(person.id)||[];person.pihak_diwakili=reps.get(person.id)||[];}
const target=editing?button.dataset.url+'/'+encodeURIComponent(root.dataset.editUuid):button.dataset.url;
const response=await fetch(target,{method:editing?'PUT':'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':button.dataset.csrf},body:JSON.stringify(editing?{version:Number(root.dataset.editVersion),data_formulir:data}:{uuid,data_formulir:data})});status=response.status;const result=await response.json();if(response.status===409&&editing){root.dataset.editPhase='conflict';throw Error('Versi draft berubah. Muat ulang halaman sebelum menyimpan.');}if(!response.ok)throw Error(result.message||'Penyimpanan gagal');saved=true;root.dataset.r1dSaved="1";msg.textContent='Berhasil disimpan.';swal.close();await swal.fire({icon:'success',title:'Berhasil!',text:editing?'Perubahan data Minuta Akta berhasil disimpan.':'Draft Minuta Akta berhasil disimpan.',confirmButtonText:'OK',allowOutsideClick:false,allowEscapeKey:false});location.assign(result.preview_url);
}catch(e){const message=saved?'Data telah disimpan. Buka kembali Preview sebelum mencoba lagi.':(status===0&&e instanceof TypeError?'Koneksi bermasalah. Periksa Preview sebelum mencoba kembali.':e.message);msg.textContent=message;button.disabled=saved||(editing&&root.dataset.editPhase!=='ready');if(swal&&typeof swal.fire==='function'){swal.close();await swal.fire({icon:[409,422].includes(status)?'warning':'error',title:status===409?'Versi Draft Berubah':status===422?'Data Belum Valid':'Penyimpanan Bermasalah',text:message,confirmButtonText:'OK'});}}});
})();
</script>

<script>
(async function(){
const params=new URLSearchParams(location.search); if(!params.has('edit_draft'))return;
const root=document.getElementById('m2a'), q=id=>document.getElementById(id), button=q('m3-save'), msg=q('m3-msg');
button.disabled=true; root.inert=true; msg.textContent='Memuat draft...';
const id=params.get('edit_draft');
const set=(el,value)=>{const v=String(value??'');el.value=v;if(el.value!==v)throw Error('Pilihan tersimpan tidak tersedia');el.dispatchEvent(new Event('input',{bubbles:true}));el.dispatchEvent(new Event('change',{bubbles:true}));};
async function region(el,value){const v=String(value?.id??'');if(!v)return;for(let i=0;i<150;i++){if(!el.disabled&&Array.from(el.options).some(o=>o.value===v)){set(el,v);return;}await new Promise(r=>setTimeout(r,100));}throw Error('Wilayah tersimpan tidak tersedia atau gagal dimuat');}
try{
if(!/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i.test(id))throw Error('UUID tidak valid');
const url=@json(route('layanan.akta-drafts.edit',['uuid'=>'00000000-0000-0000-0000-000000000000']));
const res=await fetch(url.replace('00000000-0000-0000-0000-000000000000',id),{headers:{Accept:'application/json'},cache:'no-store'});if(!res.ok)throw Error('Draft tidak dapat diakses ('+res.status+')');const draft=await res.json(), d=draft.data_formulir;
if(draft.uuid!==id||!Array.isArray(d.penghadap)||d.penghadap.length<2||d.penghadap.length>100)throw Error('Struktur draft tidak didukung');
const ids=d.penghadap.map(p=>String(p.id));if(ids.some(x=>!/^\d+$/.test(x))||new Set(ids).size!==ids.length)throw Error('Referensi penghadap tidak valid');
for(const k of ['nomor','tanggal','pukul','zona'])set(q('m2-'+k),d.kepala_akta[k]);
const n=root.querySelectorAll(':scope > details')[2].querySelectorAll('input');if(String(d.notaris.nama??'').trim() || String(d.notaris.kedudukan??'').trim()){set(n[0],d.notaris.nama);set(n[1],d.notaris.kedudukan);q('m3-notary-note').textContent='Identitas berdasarkan snapshot draft tersimpan.';}
const persons=q('m2b-persons');while(persons.children.length<ids.length)q('m2b-add-person').click();
const cards=Array.from(persons.children);cards.forEach((r,i)=>{r.dataset.personId=ids[i];r.dataset.klienId=String(d.penghadap[i].klien_id??" ").trim();});
const keys=['provinsi','kabupaten','kecamatan','desa'];
for(let i=0;i<cards.length;i++){const p=d.penghadap[i], r=cards[i], f=k=>r.querySelector('[data-field="'+k+'"]');let a=p;const seen=new Set();while(a.alamat){if(seen.has(String(a.id)))throw Error('Referensi alamat berulang');seen.add(String(a.id));a=d.penghadap.find(x=>String(x.id)===String(a.alamat));if(!a)throw Error('Referensi alamat tidak ditemukan');}for(const k of ['sapaan','warga','nama','gelar','lahir','tanggal','pekerjaan','nik','paspor','sementara'])set(f(k),p[k]);for(const k of keys)await region(f(k),a[k]);for(const k of ['jalan','rt','rw'])set(f(k),a[k]);}
set(q('m2b-pt'),d.perseroan.nama);await region(q('m2b-pt-provinsi'),d.perseroan.provinsi);await region(q('m2b-kedudukan'),d.perseroan.kedudukan);set(q('m2b-duration'),d.perseroan.jangka_waktu);set(q('m2b-years'),d.perseroan.tahun);
// Restore remaining sections using the existing component handlers.
if(!Array.isArray(d.kbli)||!Array.isArray(d.pemegang_saham)||!Array.isArray(d.saksi)||d.saksi.length!==2)throw Error('Struktur bagian 06–11 tidak valid');
await root.m3RestoreKbli(d.kbli);
const moneyValue=x=>String(x??'').replace(/\./g,'');
const cap=d.permodalan;
set(q('m2c-base'),moneyValue(cap.modal_dasar));set(q('m2c-unit'),moneyValue(cap.nominal_saham));set(q('m2c-percent'),cap.persen_disetor);
function resize(body,add,count){if(!Number.isInteger(count)||count<0||count>1000)throw Error('Jumlah baris tidak didukung');while(body.rows.length>count)body.rows[body.rows.length-1].querySelector('button').click();while(body.rows.length<count)add.click();}
for(let i=0;i<cards.length;i++)root.m3eRestoreRepresentations(cards[i],d.penghadap[i]);
const holders=q('m2c-rows');resize(holders,q('m2c-add'),d.pemegang_saham.length);
d.pemegang_saham.forEach((x,i)=>{const r=holders.rows[i];set(r.cells[0].querySelector('select'),x.penghadap_id);set(r.cells[1].querySelector('input'),moneyValue(x.jumlah_saham));});
root.m3BoardRefresh();for(const k of ['direksi','komisaris']){const list=d.pengurus[k];if(!Array.isArray(list)||list.length>1000)throw Error('Susunan pengurus tidak valid');const body=q('m2d-'+k);while(body.rows.length>list.length)body.rows[body.rows.length-1].querySelector('[data-board-remove]').click();while(body.rows.length<list.length)q('m2d-add-'+k).click();list.forEach((x,i)=>body.rows[i].restoreBoard(x));}
const witnesses=Array.from(root.querySelectorAll('[data-witness]'));
// Set both selections before restoring snapshots, since the existing change handler refreshes both cards.
d.saksi.forEach((x,i)=>{const c=witnesses[i],sel=c.querySelector('.m2e-select'),id=String(x.karyawan_id??'');if(id&&!Array.from(sel.options).some(o=>o.value===id)){sel.add(new Option((x.nama||'Saksi tersimpan')+' (tidak tersedia di master aktif)',id));}set(sel,id);set(c.querySelector('.m2e-sapaan'),x.sapaan);});
d.saksi.forEach((x,i)=>witnesses[i].querySelectorAll('[data-witness-field]').forEach(el=>{el.value=String(x[el.dataset.witnessField]??'');}));
q('m2e-msg').textContent='Identitas saksi ditampilkan dari snapshot draft. Validasi master aktif dilakukan sebelum penyimpanan perubahan.';
for(const [id,key] of [['place','tempat'],['reading','pembacaan'],['signing','catatan_tanda_tangan'],['renvoi','renvoi']])set(q('m2e-'+id),d.penutup_akta[key]);
cards.forEach(r=>{const note=r.querySelector('[data-client-picker] span');if(note)note.textContent=r.dataset.klienId?'Referensi Klien tersimpan (dapat disesuaikan)':'Input manual';});root.dataset.editUuid=draft.uuid;root.dataset.editVersion=String(draft.version);root.dataset.editPhase='ready';button.textContent='Simpan Perubahan & Preview';button.disabled=false;
msg.textContent='Data draft dimuat. Perubahan akan disimpan ke draft yang sama.';
}catch(e){msg.textContent='Pemulihan dihentikan: '+e.message;}finally{root.inert=false;if(root.dataset.editPhase!=='ready')root.querySelectorAll('input,select,textarea,button:not([data-m2-action])').forEach(el=>el.disabled=true);}
})();
</script>
<script>
(function(){
const root=document.getElementById('m2a'), persons=document.getElementById('m2b-persons');
if(!root||!persons)return;
const base=@json(route('layanan.akta-referensi.klien.index'));
const detail=@json(route('layanan.akta-referensi.klien.show',['id'=>123456789]));
const modal=document.createElement('dialog');modal.style.cssText='position:fixed;inset:0;margin:auto;width:min(960px,94vw);max-height:85vh;border:0;border-radius:16px;padding:24px;color:#25344d;box-shadow:0 12px 60px #0005';
modal.innerHTML='<h2 style="background:#25344d;color:white;padding:18px;border-radius:10px;font-size:21px;font-weight:bold">Pilih Klien Perorangan</h2><form style="display:flex;gap:8px;margin:16px 0"><input aria-label="Cari Klien" placeholder="Cari nama, NIK lengkap atau kabupaten/kota" maxlength="200" style="flex:1;min-width:0;border:1px solid #cbd5e1;padding:10px;border-radius:8px"><button type="submit" style="background:#25344d;color:white;padding:10px 18px;border-radius:8px">Cari</button></form><p role="status"></p><div style="max-height:45vh;overflow:auto"></div><nav style="display:flex;gap:12px;align-items:center;margin-top:16px"><button type="button" data-prev>Sebelumnya</button><span></span><button type="button" data-next>Berikutnya</button></nav><button type="button" style="margin-top:16px;border:1px solid #cbd5e1;padding:8px 18px;border-radius:8px">Tutup</button>';

document.body.append(modal);const form=modal.querySelector('form'), input=form.querySelector('input'), status=modal.querySelector('p'), results=modal.querySelector('div'), close=modal.lastElementChild;let target=null, seq=0,busy=false;
const field=(r,k)=>r.querySelector('[data-field="'+k+'"]');
function set(el,v){el.value=String(v??'');el.dispatchEvent(new Event('input',{bubbles:true}));el.dispatchEvent(new Event('change',{bubbles:true}));}
async function get(url){const r=await fetch(url,{headers:{Accept:'application/json'},cache:'no-store'});if(!r.ok)throw Error('Permintaan gagal ('+r.status+')');return (await r.json()).data;}
function init(){for(const r of persons.children){if(r.querySelector('[data-client-picker]'))continue;const bar=document.createElement('div');bar.dataset.clientPicker='1';bar.style.cssText='display:flex;gap:12px;align-items:center;margin:12px 0;flex-wrap:wrap';const b=document.createElement('button');b.type='button';b.textContent='Pilih dari Database Klien';b.style.cssText='background:#25344d;color:white;padding:9px 14px;border-radius:8px';const note=document.createElement('span');note.textContent=r.dataset.klienId?'Referensi Klien tersimpan (dapat disesuaikan)':'Input manual';note.setAttribute('role','status');bar.append(b,note);r.querySelector('.m2b-head').after(bar);b.onclick=()=>{target=r;seq++;input.value='';results.replaceChildren();modal.showModal();input.focus();load(1);};}}
new MutationObserver(init).observe(persons,{childList:true});init();
close.onclick=()=>{if(!busy)modal.close();};modal.addEventListener('cancel',e=>{if(busy)e.preventDefault();});modal.addEventListener('close',()=>{seq++;target=null;});
let page=1,last=1,timer;const prev=modal.querySelector('[data-prev]'),next=modal.querySelector('[data-next]'),pageLabel=modal.querySelector('nav span');
async function load(p){if(busy||!modal.open)return;const token=++seq;results.replaceChildren();prev.disabled=next.disabled=true;status.textContent='Memuat daftar Klien...';try{const u=new URL(base,location.href);u.searchParams.set('browse','1');u.searchParams.set('page',p);u.searchParams.set('q',input.value.trim());const response=await fetch(u,{headers:{Accept:'application/json'},cache:'no-store'});if(!response.ok)throw Error('Permintaan gagal ('+response.status+')');const {data,meta}=await response.json();if(token!==seq||!modal.open)return;if(!Array.isArray(data)||!meta)throw Error('Respons tidak valid');page=meta.page;last=meta.last_page;if(page>last){load(last);return;}status.textContent=meta.total+' Klien ditemukan';pageLabel.textContent='Halaman '+page+' dari '+last;prev.disabled=page<=1;next.disabled=page>=last;const table=document.createElement('table');table.style.cssText='width:100%;border-collapse:collapse;text-align:left';const head=table.createTHead().insertRow();for(const title of ['Nama Klien','NIK akhir','Kabupaten/Kota','Aksi']){const th=document.createElement('th');th.textContent=title;th.style.cssText='padding:12px;background:#eef2f7';head.append(th);}const body=table.createTBody();for(const x of data){const row=body.insertRow();for(const value of [x.nama,x.nik_akhir?'•••• '+x.nik_akhir:'-',x.wilayah||'-']){const cell=row.insertCell();cell.textContent=value;cell.style.cssText='padding:12px;border-bottom:1px solid #e2e8f0';}const button=document.createElement('button');button.type='button';button.textContent='Pilih';button.style.cssText='background:#25344d;color:white;padding:8px 14px;border-radius:8px';button.onclick=()=>choose(x);row.insertCell().append(button);}results.append(table);if(!data.length)results.append(document.createTextNode('Tidak ada Klien yang sesuai.'));}catch(e){if(token===seq)status.textContent=e.message;}}
form.onsubmit=e=>{e.preventDefault();clearTimeout(timer);load(1);};input.addEventListener('input',()=>{clearTimeout(timer);seq++;results.replaceChildren();prev.disabled=next.disabled=true;timer=setTimeout(()=>load(1),400);});prev.onclick=()=>load(page-1);next.onclick=()=>load(page+1);modal.addEventListener('close',()=>clearTimeout(timer));
async function region(el,id){id=String(id??'');if(!id){set(el,'');return;}for(let i=0;i<150;i++){if(!el.disabled&&Array.from(el.options).some(o=>o.value===id)){set(el,id);return;}await new Promise(r=>setTimeout(r,100));}throw Error('Wilayah tidak tersedia: '+id);}
async function choose(x){if(busy||!target?.isConnected)return;const r=target;if(field(r,'nama').value&&!window.confirm('Ganti identitas penghadap dengan data Klien terpilih?'))return;busy=true;clearTimeout(timer);input.disabled=true;prev.disabled=next.disabled=true;seq++;form.querySelector('button').disabled=true;close.disabled=true;status.textContent='Memuat identitas...';const keys=['provinsi','kabupaten','kecamatan','desa'], scalar=['warga','nama','lahir','tanggal','pekerjaan','nik','jalan','rt','rw'];const before=Object.fromEntries([...keys,...scalar,'gelar','paspor'].map(k=>[k,field(r,k).value]));let changed=false;try{const d=await get(detail.replace('123456789',encodeURIComponent(x.id)));if(!d||String(d.klien_id)!==String(x.id)||!['Indonesia','Asing'].includes(d.warga))throw Error('Identitas tidak valid');changed=true;for(const k of keys)await region(field(r,k),d[k]?.id);for(const k of scalar)set(field(r,k),d[k]);set(field(r,'gelar'),'');set(field(r,'paspor'),'');r.dataset.klienId=String(d.klien_id);r.querySelector('[data-client-picker] span').textContent='Referensi Klien: '+d.nama+' (dapat disesuaikan)';modal.close();}catch(e){if(changed){try{for(const k of keys)await region(field(r,k),before[k]);for(const k of [...scalar,'gelar','paspor'])set(field(r,k),before[k]);}catch{status.textContent='Pemulihan wilayah gagal. Periksa ulang alamat sebelum menyimpan.';return;}}status.textContent=e.message;}finally{busy=false;input.disabled=false;prev.disabled=page<=1;next.disabled=page>=last;form.querySelector('button').disabled=false;close.disabled=false;}}
})();
</script>

<style id="m3e-polish-r1">
#m2a #m2c-rows td:first-child{position:relative;padding-top:64px;vertical-align:top}
#m2a #m2c-rows .m3e-source{position:absolute;top:12px;left:12px;width:calc(100% - 24px);margin:0}
#m2a #m2c-rows .m3e-holder-value[hidden]:not([data-external-value]){display:none!important}
#m2a #m2c-rows .m3e-holder-value[data-external-value]{display:block!important;pointer-events:none;background:#f1f5f9}
#m2a #m2c-rows .m3e-extra:not(:empty){margin-top:8px}
#m2a #m3e-client-dialog{position:fixed;inset:0;margin:auto!important;width:min(760px,92vw)!important;max-height:85vh;padding:0!important;overflow:auto;box-shadow:0 20px 60px #15243d40;box-sizing:border-box}
#m3e-client-dialog::backdrop{background:rgba(15,23,42,.48)}
#m2a #m3e-client-dialog .m3e-header{display:flex;align-items:center;justify-content:space-between;gap:12px;background:#202e4c;color:white;padding:16px 20px}
#m2a #m3e-client-dialog h3{margin:0;font-size:18px;color:white;font-weight:600}
#m2a #m3e-client-dialog .m3e-tools{display:flex;gap:10px;padding:16px 20px 8px;align-items:center}
#m2a #m3e-client-dialog .m3e-tools input{flex:1;min-width:0}
#m2a #m3e-client-dialog .m3e-status{padding:0 20px;color:#64748b;font-size:13px}
#m2a #m3e-client-dialog .m3e-results{padding:0 20px;max-height:45vh;overflow:auto}
#m2a #m3e-client-dialog .m3e-results>div{align-items:center}
#m2a #m3e-client-dialog .m3e-nav{display:flex;justify-content:space-between;gap:10px;padding:16px 20px}
#m2a #m3e-client-dialog button:not(:disabled){background:#25334f;color:white;border-color:#25334f}
#m2a #m3e-client-dialog .m3e-header button{border-color:#94a3b8}
</style>

<script>
(function(){
const body=document.getElementById('m2c-rows'), root=document.getElementById('m2a');
const modes=[['penghadap','Identitas Bagian 04']];
const dialog=document.createElement('dialog');dialog.style.cssText='width:min(760px,92vw);padding:24px;border:1px solid #ccd5df;border-radius:12px;background:white;color:#20334f';dialog.id='m3e-client-dialog';root.append(dialog);
const el=(tag,text)=>{const x=document.createElement(tag);if(text)x.textContent=text;return x;};const button=(text,fn)=>{const x=el('button',text);x.type='button';x.onclick=fn;return x;};
const title=el('h3','Pilih Klien'), search=el('input'), status=el('p'), results=el('div'), nav=el('div');search.placeholder='Cari nama klien';search.maxLength=200;let target=null,mode='',page=1,last=1,seq=0;
const prev=button('Sebelumnya',()=>load(page-1)),next=button('Berikutnya',()=>load(page+1));nav.append(prev,next);const header=el('div'),tools=el('div');header.className='m3e-header';tools.className='m3e-tools';header.append(title,button('Tutup',()=>dialog.close()));tools.append(search,button('Cari',()=>load(1)));status.className='m3e-status';results.className='m3e-results';nav.className='m3e-nav';dialog.append(header,tools,status,results,nav);dialog.addEventListener('close',()=>{seq++;target=null;});search.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();load(1);}});
async function load(p){const token=++seq;results.replaceChildren();prev.disabled=next.disabled=true;status.textContent='Memuat...';try{const url=new URL(mode==='corporate'?location.pathname:individualUrl,location.origin);if(mode==='corporate')url.searchParams.set('holder_corporate','1');else url.searchParams.set('browse','1');url.searchParams.set('q',search.value);url.searchParams.set('page',p);const res=await fetch(url,{headers:{Accept:'application/json'},cache:'no-store'});if(!res.ok)throw Error('HTTP '+res.status);const out=await res.json();if(token!==seq||!dialog.open)return;page=out.meta.page;last=out.meta.last_page;status.textContent=out.meta.total+' klien | Halaman '+page+' / '+last;prev.disabled=page<=1;next.disabled=page>=last;for(const x of out.data){const row=el('div');row.style.cssText='display:flex;justify-content:space-between;gap:12px;padding:10px;border-bottom:1px solid #ddd';row.append(el('span',[x.nama,x.jenis,x.wilayah].filter(Boolean).join(' | ')),button('Pilih',()=>{if(!target?.isConnected)return;choose(target,mode,String(x.id),x.nama);dialog.close();}));results.append(row);}}catch(e){if(token===seq)status.textContent='Gagal memuat klien: '+e.message;}}
function showHolder(r){const sel=r.cells[0].firstChild,source=r.querySelector('.m3e-source'),label=r.querySelector('.m3e-selected'),pick=r.querySelector('.m3e-pick');if(!label||!source)return;const name=sel.dataset.externalLabel?.trim()||'';label.hidden=source.value==='penghadap';label.textContent=name||'Identitas belum dipilih';label.dataset.selected=String(!!name);if(pick)pick.textContent=name?'Ganti Klien':'Pilih dari database';}
function choose(r,kind,id,name){const sel=r.cells[0].firstChild;if(sel.dataset.externalValue!=='external:'+kind+':'+id)legalState.delete(r);const value='external:'+kind+':'+id;sel.dataset.externalValue=value;sel.dataset.externalLabel=name;sel.replaceChildren(new Option(name,value));sel.value=value;showHolder(r);sel.dispatchEvent(new Event('change',{bubbles:true}));}

const legalState=new WeakMap();
const legalDialog=el('dialog');legalDialog.id='m3e-legal-dialog';root.append(legalDialog);
const legalHeader=el('div'),legalTitle=el('h3','Detail Identitas Badan Hukum'),legalBody=el('div'),legalFooter=el('div'),legalStatus=el('p');
legalHeader.className='legal-header';legalBody.className='legal-body';legalFooter.className='legal-footer';legalStatus.setAttribute('role','status');
legalHeader.append(legalTitle,button('Tutup',()=>legalDialog.close()));legalDialog.append(legalHeader,legalStatus,legalBody,legalFooter);
let legalSeq=0;legalDialog.addEventListener('close',()=>{legalSeq++;});
const regionUrls={provinsi:@json(route('wilayah.provinces')),kabupaten:@json(route('wilayah.regencies',['provinceId'=>'__ID__'])),kecamatan:@json(route('wilayah.districts',['regencyId'=>'__ID__'])),desa:@json(route('wilayah.villages',['districtId'=>'__ID__']))};
function field(parent,label,value='',max=255){const l=el('label',label),i=el('input');i.type='text';i.maxLength=max;i.value=value??'';l.append(i);parent.append(l);return i;}
function section(title){const s=el('section'),h=el('h4',title),g=el('div');g.className='m2-grid';s.append(h,g);legalBody.append(s);return g;}
async function openLegal(r){
 const source=r.querySelector('.m3e-source').value,sel=r.cells[0].firstChild,key=sel.dataset.externalValue;
 if(!key){alert('Pilih klien atau isi nama badan hukum terlebih dahulu.');return;}
 const token=++legalSeq;legalBody.replaceChildren();legalFooter.replaceChildren();legalStatus.textContent='Memuat identitas...';legalDialog.showModal();
 try{
 let d=legalState.get(r)?.key===key?structuredClone(legalState.get(r).data):null;
 if(!d&&source==='corporate'){const u=new URL(location.pathname,location.origin);u.searchParams.set('holder_legal_id',key.split(':').pop());const res=await fetch(u,{headers:{Accept:'application/json'},cache:'no-store'});if(!res.ok)throw Error('HTTP '+res.status);d=await res.json();}
 if(token!==legalSeq||!legalDialog.open)return;
 d=d||{nama:sel.dataset.externalLabel,jenis:'',dokumen_pendirian:[],akta_perubahan:[]};
 legalStatus.textContent='Mode uji: perubahan hanya berlaku pada formulir ini, belum disimpan ke draft atau master klien.';
 const g=section('A. Identitas dan alamat'), inputs={};
 for(const [k,t] of Object.entries({nama:'Nama badan hukum',jenis:'Jenis badan hukum',npwp:'NPWP',nib:'NIB',jalan:'Alamat jalan',rt:'RT',rw:'RW',kode_pos:'Kode pos'}))inputs[k]=field(g,t,d[k],k==='jalan'?500:255);
 const keys=Object.keys(regionUrls),regions=[];let generation=0;
 for(const k of keys){const l=el('label',({provinsi:'Provinsi',kabupaten:'Kabupaten / Kota',kecamatan:'Kecamatan',desa:'Desa / Kelurahan'})[k]),s=el('select');s.add(new Option('Pilih wilayah',''));s.disabled=true;l.append(s);g.append(l);regions.push(s);}
 async function fillRegions(start,restore){const n=++generation;for(let i=start;i<4;i++){regions[i].replaceChildren(new Option('Pilih wilayah',''));regions[i].disabled=true;}for(let i=start;i<4;i++){if(i&&!regions[i-1].value)break;const u=i?regionUrls[keys[i]].replace('__ID__',encodeURIComponent(regions[i-1].value)):regionUrls[keys[i]];const res=await fetch(u,{headers:{Accept:'application/json'}});if(!res.ok)throw Error('Wilayah HTTP '+res.status);const a=await res.json();if(n!==generation||token!==legalSeq)return;for(const x of a)regions[i].add(new Option(x.name,String(x.id)));regions[i].disabled=false;if(restore)regions[i].value=String(d[keys[i]]?.id||'');else break;}}
 const report=e=>{if(token===legalSeq)legalStatus.textContent='Gagal memuat wilayah: '+e.message;};regions.forEach((s,i)=>s.onchange=()=>{if(i<3)fillRegions(i+1,false).catch(report);});
 const docRows=[],changeRows=[];
 function records(title,items,fields,rows,doc){const g=section(title);g.style.display='block';const add=item=>{const box=el('div');box.className='legal-record';const grid=el('div');grid.className='m2-grid';const f={};if(doc){const l=el('label','Jenis dokumen'),s=el('select');for(const [v,t] of [['akta_pendirian','Akta Pendirian'],['sk_pendirian','SK Pengesahan']])s.add(new Option(t,v));s.value=item.jenis_dokumen||'akta_pendirian';l.append(s);grid.append(l);f.jenis_dokumen=s;}for(const [k,t] of Object.entries(fields))f[k]=field(grid,t,item[k]??'',500);const entry={item,f};rows.push(entry);box.append(grid,button('Hapus baris',()=>{rows.splice(rows.indexOf(entry),1);box.remove();}));g.insertBefore(box,addButton);};const addButton=button('+ Tambah dokumen',()=>add({}));g.append(addButton);for(const item of items)add(item);}
 records('B. Dokumen pendirian',d.dokumen_pendirian||[],{nomor:'Nomor',tanggal:'Tanggal (dd-mm-yyyy)',nama_notaris:'Nama Notaris',wilayah_kerja:'Wilayah kerja Notaris'},docRows,true);
 records('C. Riwayat perubahan',d.akta_perubahan||[],{nomor_akta:'Nomor akta',tanggal_akta:'Tanggal akta (dd-mm-yyyy)',nama_notaris:'Nama Notaris',sk_nomor:'Nomor SK',sk_tanggal:'Tanggal SK (dd-mm-yyyy)',sp_nomor:'Nomor surat penerimaan',sp_tanggal:'Tanggal surat (dd-mm-yyyy)'},changeRows,false);
 const apply=button('Terapkan ke formulir uji',()=>{if(!r.isConnected||r.querySelector('.m3e-source').value!==source||sel.dataset.externalValue!==key){legalDialog.close();return;}if(!inputs.nama.value.trim()){legalStatus.textContent='Nama badan hukum wajib diisi.';return;}for(const [k,i] of Object.entries(inputs))d[k]=i.value.trim();for(let i=0;i<4;i++)d[keys[i]]={id:regions[i].value,nama:regions[i].value?regions[i].selectedOptions[0].textContent:''};const collect=rows=>rows.map(({item,f})=>({...item,...Object.fromEntries(Object.entries(f).map(([k,i])=>[k,i.value.trim()]))}));d.dokumen_pendirian=collect(docRows);d.akta_perubahan=collect(changeRows);legalState.set(r,{key,data:d});choose(r,source,key.split(':').pop(),d.nama);const manual=r.querySelector('.m3e-extra input');if(manual)manual.value=d.nama;legalDialog.close();});apply.disabled=true;legalFooter.append(button('Batal',()=>legalDialog.close()),apply);await fillRegions(0,true);if(token===legalSeq)apply.disabled=false;
 }catch(e){if(token===legalSeq)legalStatus.textContent='Gagal memuat detail: '+e.message;}
}

function init(){for(const r of body.rows){if(r.dataset.holderUi)continue;r.dataset.holderUi='1';const cell=r.cells[0],sel=cell.firstChild,source=el('select'),extra=el('div');source.className='m3e-source';source.setAttribute('aria-label','Sumber identitas');for(const [v,t] of modes)source.add(new Option(t,v));sel.classList.add('m3e-holder-value');extra.className='m3e-extra';const label=el('div');label.className='m3e-selected';label.hidden=true;label.setAttribute('aria-live','polite');cell.append(source,label,extra);source.onchange=()=>{legalState.delete(r);delete sel.dataset.externalValue;delete sel.dataset.externalLabel;sel.value='';sel.hidden=source.value!=='penghadap';extra.replaceChildren();showHolder(r);if(source.value==='penghadap'){root.querySelector('#m2b-persons').dispatchEvent(new Event('input',{bubbles:true}));return;}sel.replaceChildren(new Option('Belum dipilih',''));sel.dispatchEvent(new Event('change',{bubbles:true}));if(source.value.startsWith('manual')){const name=el('input');name.placeholder='Nama lengkap / badan hukum';name.maxLength=255;name.oninput=()=>{legalState.delete(r);if(name.value.trim())choose(r,source.value,r.dataset.holderUiId,name.value.trim());else{delete sel.dataset.externalValue;delete sel.dataset.externalLabel;sel.replaceChildren(new Option('',''));showHolder(r);sel.dispatchEvent(new Event('change',{bubbles:true}));}};extra.append(name);}else {const pick=button('Pilih dari database',()=>{target=r;mode=source.value;title.textContent=mode==='corporate'?'Pilih Klien Badan Hukum':'Pilih Klien Perorangan';search.value='';dialog.showModal();load(1);});pick.classList.add('m3e-pick');extra.append(pick);}if(['corporate','manual_corporate'].includes(source.value))extra.append(button('Detail Identitas',()=>openLegal(r)));};r.dataset.holderUiId=String(++serial);}}
let serial=0;const individualUrl=@json(route('layanan.akta-referensi.klien.index'));init();new MutationObserver(init).observe(body,{childList:true});
})();
</script>

<style id="m3e-legal-style">#m3e-legal-dialog{position:fixed;inset:0;margin:auto;width:min(920px,94vw);max-height:88vh;overflow:auto;border:1px solid #cbd5e1;border-radius:12px;padding:0;background:white;color:#20334f}#m3e-legal-dialog::backdrop{background:#0f172a88}#m3e-legal-dialog .legal-header,#m3e-legal-dialog .legal-footer{display:flex;justify-content:space-between;gap:12px;padding:16px;background:#25334f;color:white}#m3e-legal-dialog .legal-header h3{color:white;margin:0}#m3e-legal-dialog .legal-body,#m3e-legal-dialog>p{padding:12px 20px}#m3e-legal-dialog section{margin-bottom:18px}#m3e-legal-dialog .legal-record{border:1px solid #cbd5e1;border-radius:8px;padding:12px;margin:8px 0}#m3e-legal-dialog .legal-footer{position:sticky;bottom:0}</style>

<style id="m3e-capacity-style">#m2a .m3e-capacity{margin:0 20px 20px;padding:16px;border:1px solid #dce5ef;border-radius:8px;background:white}#m2a .m3e-capacity label{display:flex;align-items:center;gap:10px;margin:10px 0}#m2a .m3e-capacity input[type=checkbox]{appearance:auto;width:18px;height:18px;min-height:0;padding:0;accent-color:#25334f}#m2a .m3e-capacity p{font-size:13px;color:#52657d}</style>
<script>
(function(){
const root=document.getElementById('m2a'), persons=document.getElementById('m2b-persons');
function read(r){return Array.from(r.querySelectorAll('[data-capacity]:checked')).map(x=>x.dataset.capacity);}
function update(r){const a=read(r);r.querySelector('[data-capacity-status]').textContent=a.length?'Kapasitas dipilih: '+a.length+' (mode uji).':'Belum ditentukan (mode uji).';}
persons.addEventListener('change',e=>{if(e.target.matches('[data-capacity]'))update(e.target.closest('article'));});
root.m3eReadCapacities=()=>Array.from(persons.children).map(r=>({penghadap_id:r.dataset.personId,kapasitas:read(r)}));
})();
</script>

<style id="m3e-r2-style">#m2a .m3e-selected:not([hidden]){display:block;order:2;padding:8px 10px;margin-top:6px;border-radius:6px;background:#fff4e5;color:#805719;font-weight:600;overflow-wrap:anywhere}#m2a .m3e-selected[data-selected=true]{background:#eaf5ee;color:#23623c}#m2a .m3e-extra{order:3}#m2a .m3e-capacity label{display:flex!important;flex-direction:row!important;justify-content:flex-start!important;text-align:left!important;align-items:center!important}#m2a .m3e-capacity input[type=checkbox]{width:18px!important;flex:0 0 18px!important;margin:0!important}</style>

<style>#m2a .m3e-rep section{margin-top:14px}#m2a .m3e-rep-row{border:1px solid #cbd5e1;border-radius:8px;padding:12px;margin:10px 0}#m2a .m3e-rep-row label{display:block!important}#m2a .m3e-rep [hidden]{display:none!important}</style>
<script>
(function(){
const root=document.getElementById('m2a'), persons=document.getElementById('m2b-persons');
const individualUrl=@json(route('layanan.akta-referensi.klien.index'));
let serial=0;
function el(tag,text){const e=document.createElement(tag);if(text)e.textContent=text;return e;}
function btn(text,fn){const b=el('button',text);b.type='button';b.onclick=fn;return b;}
function field(box,title,tag='input'){const l=el('label',title),i=el(tag);l.append(i);box.append(l);return i;}
function add(group,kind){const row=el('div');row.className='m3e-rep-row';row.dataset.repId=String(++serial);row.dataset.kind=kind;
const grid=el('div');grid.className='m2-grid';const source=field(grid,'Sumber identitas','select');source.add(new Option('Input manual','manual'));source.add(new Option('Database klien','database'));
const name=field(grid,'Nama pihak yang diwakili');name.maxLength=255;const role=field(grid,'Jabatan / kapasitas perwakilan');role.maxLength=255;const basis=field(grid,'Dasar kewenangan bertindak','textarea');basis.maxLength=4000;basis.rows=3;
let identity=null;
const summary=el('div');summary.className='m3e-rep-summary';summary.hidden=true;
function renderCorporate(){summary.replaceChildren();summary.hidden=!identity;detailButton.textContent=identity?'Edit Identitas':'Detail Identitas';if(!identity)return;const show=(title,obj,fields)=>{summary.append(el('strong',title));const g=el('div');g.className='m2-grid';for(const [k,t] of Object.entries(fields)){const l=el('label',t),v=el('div',String(obj[k]?.nama??obj[k]??'')||'-');v.className='m3e-rep-value';l.append(v);g.append(l);}summary.append(g);};show('A. Identitas badan hukum',identity,{jenis:'Jenis badan hukum',nama:'Nama badan hukum'});show('B. Alamat badan hukum',identity,{provinsi:'Provinsi',kabupaten:'Kabupaten / Kota',kecamatan:'Kecamatan',desa:'Desa / Kelurahan',jalan:'Alamat jalan',rt:'RT',rw:'RW',kode_pos:'Kode pos'});(identity.dokumen_pendirian||[]).forEach(d=>{if(d.jenis_dokumen==='sk_pendirian')show('D. SK Pengesahan — Kemenkum',d,{nomor:'Nomor SK',tanggal:'Tanggal SK'});else show('C. Akta Pendirian',d,{nomor:'Nomor akta',tanggal:'Tanggal akta',nama_notaris:'Nama Notaris',provinsi:'Provinsi Notaris',wilayah_kerja:'Kedudukan Notaris'});});(identity.akta_perubahan||[]).forEach((d,i)=>{show('E. Akta Perubahan '+(i+1),d,{nomor_akta:'Nomor akta',tanggal_akta:'Tanggal akta',nama_notaris:'Nama Notaris',provinsi:'Provinsi Notaris',kabupaten:'Kedudukan Notaris'});show('SK Persetujuan — Kemenkum',d,{sk_nomor:'Nomor SK',sk_tanggal:'Tanggal SK'});show('Surat Penerimaan — Kemenkum',d,{sp_nomor:'Nomor surat',sp_tanggal:'Tanggal surat'});});}
async function openCorporate(){
 const selected=source.value,id=row.dataset.clientId||'';if(selected==='database'&&!id){status.textContent='Pilih klien terlebih dahulu.';return;}
 const dlg=el('dialog');dlg.className='m3e-rep-detail';const msg=el('p','Memuat identitas...'),body=el('div'),footer=el('div');footer.className='m3e-rep-footer';dlg.append(el('h3','Detail Identitas dan Legalitas Badan Hukum'),msg,body,footer);root.append(dlg);dlg.addEventListener('close',()=>dlg.remove(),{once:true});footer.append(btn('Batal',()=>dlg.close()));dlg.showModal();
 try{let d=identity?structuredClone(identity):{nama:name.value,dokumen_pendirian:[],akta_perubahan:[]};if(!identity&&selected==='database'){const u=new URL(location.pathname,location.origin);u.searchParams.set('holder_legal_id',id);const res=await fetch(u,{headers:{Accept:'application/json'},cache:'no-store'});if(!res.ok)throw Error('HTTP '+res.status);d=await res.json();if(String(d.klien_badan_hukum_id)!==id)throw Error('Referensi tidak sesuai');}if(!dlg.open)return;
 const urls=[@json(route('wilayah.provinces')),@json(route('wilayah.regencies',['provinceId'=>'__ID__'])),@json(route('wilayah.districts',['regencyId'=>'__ID__'])),@json(route('wilayah.villages',['districtId'=>'__ID__']))],keys=['provinsi','kabupaten','kecamatan','desa'];
 const pending=new Set(),errors=new Set();let apply;function state(){if(apply)apply.disabled=pending.size>0||errors.size>0;}
 function section(parent,title){parent.append(el('h4',title));const g=el('div');g.className='m2-grid';parent.append(g);return g;}
 function inputs(g,obj,defs){const out={};for(const [k,t] of Object.entries(defs)){const f=field(g,t);f.value=obj[k]??'';f.maxLength=k==='jalan'?500:255;if(k==='tanggal'||k.endsWith('_tanggal')||k==='tanggal_akta'){f.dataset.repBirth='1';f.placeholder='dd-mm-yyyy';f.maxLength=10;}out[k]=f;}return out;}
 function regions(g,obj,count=4,notary=false){const fs=keys.slice(0,count).map((k,i)=>field(g,(notary?['Provinsi kedudukan Notaris','Kabupaten / Kota kedudukan Notaris']:['Provinsi','Kabupaten / Kota','Kecamatan','Desa / Kelurahan'])[i],'select'));let gen=0;const marker={};async function fill(start,restore){const token=++gen;pending.add(marker);errors.delete(marker);state();for(let i=start;i<count;i++){fs[i].replaceChildren(new Option('Pilih wilayah',''));fs[i].disabled=true;}try{for(let i=start;i<count;i++){if(i&&!fs[i-1].value)break;const res=await fetch(urls[i].replace('__ID__',i?encodeURIComponent(fs[i-1].value):''),{headers:{Accept:'application/json'}});if(!res.ok)throw Error('Wilayah HTTP '+res.status);const a=await res.json();if(token!==gen||!dlg.open)return;for(const x of a)fs[i].add(new Option(x.name,String(x.id)));fs[i].disabled=false;if(!restore)break;const v=String(obj[keys[i]]?.id||'');fs[i].value=v;if(v&&!fs[i].value)throw Error('Wilayah tersimpan tidak tersedia');}}catch(e){if(token===gen){errors.add(marker);msg.textContent=e.message;}}finally{if(token===gen){pending.delete(marker);state();}}}fs.forEach((f,i)=>f.onchange=()=>{if(i+1<count)fill(i+1,false);});fill(0,true);return {read:()=>Object.fromEntries(fs.map((f,i)=>[keys[i],{id:f.value,nama:f.value?f.selectedOptions[0].textContent:''}])),dispose:()=>{gen++;pending.delete(marker);errors.delete(marker);state();}};}
 const ag=section(body,'A. Identitas badan hukum'), jenis=field(ag,'Jenis badan hukum','select');
 for(const v of ['','PT','CV','Firma','Koperasi','Yayasan','Perkumpulan','Lainnya'])jenis.add(new Option(v||'Pilih jenis',v));
 if(d.jenis&&!Array.from(jenis.options).some(o=>o.value===d.jenis))jenis.add(new Option(d.jenis,d.jenis));jenis.value=d.jenis||'';
 const a={jenis,...inputs(ag,d,{nama:'Nama badan hukum'})};const address=section(body,'B. Alamat badan hukum'),rg=regions(address,d),b=inputs(address,d,{jalan:'Alamat jalan',rt:'RT',rw:'RW',kode_pos:'Kode pos'});
 function records(title,items,kind){const host=el('div');body.append(el('h4',title),host);const rows=[];
 function add(item){const box=el('div');box.className='m3e-rep-row';const g=section(box,kind==='sk'?'SK Pengesahan — Kemenkum':kind==='change'?'Akta Perubahan dan Notaris':'Akta Pendirian dan Notaris');
 const f=inputs(g,item,kind==='change'?{nomor_akta:'Nomor akta',tanggal_akta:'Tanggal akta',nama_notaris:'Nama Notaris'}:kind==='sk'?{nomor:'Nomor SK pengesahan',tanggal:'Tanggal SK pengesahan'}:{nomor:'Nomor akta',tanggal:'Tanggal akta',nama_notaris:'Nama Notaris'});
 const r=kind==='sk'?null:regions(g,item,2,true);const legacy=typeof item.wilayah_kerja==='string'?item.wilayah_kerja:item.wilayah_kerja?.nama||'';if(r&&legacy&&!item.kabupaten?.id)box.append(el('p','Kedudukan lama: '+legacy));
 if(kind==='change'){Object.assign(f,inputs(section(box,'SK Persetujuan Perubahan — Kemenkum'),item,{sk_nomor:'Nomor SK',sk_tanggal:'Tanggal SK'}),inputs(section(box,'Surat Penerimaan Pemberitahuan Perubahan — Kemenkum'),item,{sp_nomor:'Nomor surat',sp_tanggal:'Tanggal surat'}));}
 const entry={read:()=>{const w=r?r.read():{};if(r&&w.provinsi.id&&!w.kabupaten.id)throw Error('Pilih Kabupaten / Kota kedudukan Notaris.');return {...item,...collect(f),...(r&&w.kabupaten.id?w:{}),...(kind==='change'?{}:{jenis_dokumen:kind==='sk'?'sk_pendirian':'akta_pendirian'}),...(kind==='akta'?{wilayah_kerja:w.kabupaten.nama||legacy}:{} )};}};rows.push(entry);box.append(btn('Hapus baris',()=>{r?.dispose();rows.splice(rows.indexOf(entry),1);box.remove();}));host.append(box);}
 for(const item of items)add(item);if(!items.length&&kind!=='change')add({});body.append(btn('+ Tambah '+(kind==='sk'?'SK pengesahan':kind==='change'?'akta perubahan':'akta pendirian'),()=>add({})));return rows;}
 function collect(f){const out={};for(const [k,v] of Object.entries(f)){const value=v.value.trim();if(value&&(k==='tanggal'||k.endsWith('_tanggal')||k==='tanggal_akta')){const m=/^(\d{2})-(\d{2})-(\d{4})$/.exec(value),dt=m?new Date(Date.UTC(+m[3],+m[2]-1,+m[1])):null;if(!m||+m[3]<1900||dt.getUTCDate()!==+m[1]||dt.getUTCMonth()!==+m[2]-1||dt.getUTCFullYear()!==+m[3]||value.split('-').reverse().join('-')>new Date().toLocaleDateString('sv-SE'))throw Error('Tanggal dokumen tidak valid: '+value);}out[k]=value;}return out;}
 const existing=d.dokumen_pendirian||[];const docs=records('C. Akta Pendirian',existing.filter(x=>x.jenis_dokumen!=='sk_pendirian'),'akta'),skDocs=records('D. SK Pengesahan',existing.filter(x=>x.jenis_dokumen==='sk_pendirian'),'sk'),changes=records('E. Riwayat Perubahan',d.akta_perubahan||[],'change');
 apply=btn('Terapkan Identitas',()=>{try{if(!row.isConnected||source.value!==selected||(row.dataset.clientId||'')!==id){dlg.close();return;}if(!a.nama.value.trim())throw Error('Nama badan hukum wajib diisi.');identity={...d,...collect(a),...collect(b),...rg.read(),dokumen_pendirian:[...docs,...skDocs].map(x=>x.read()),akta_perubahan:changes.map(x=>x.read())};name.value=identity.nama;renderIdentity();status.textContent='Identitas dan legalitas diterapkan (mode uji).';dlg.close();}catch(e){msg.textContent=e.message;}});footer.append(apply);state();msg.textContent='Mode uji: tidak mengubah master klien.';
 }catch(e){msg.textContent='Gagal memuat identitas: '+e.message;}
}
function renderIdentity(){if(kind==='corporate'){renderCorporate();return;}summary.replaceChildren();summary.hidden=!identity;if(!identity){detailButton.textContent='Detail Identitas';return;}detailButton.textContent='Edit Identitas';for(const [title,items] of [['A. Identitas pribadi',[['Sapaan','sapaan'],['Nama lengkap','nama'],['Gelar','gelar'],['Kewarganegaraan','warga'],['Tempat lahir','lahir'],['Tanggal lahir','tanggal'],['Pekerjaan','pekerjaan'],[identity.warga==='Asing'?'Nomor paspor':'NIK',identity.warga==='Asing'?'paspor':'nik']]],['B. Alamat tempat tinggal',[['Provinsi','provinsi'],['Kabupaten / Kota','kabupaten'],['Kecamatan','kecamatan'],['Desa / Kelurahan','desa'],['Alamat jalan','jalan'],['RT','rt'],['RW','rw'],['Kode pos','kode_pos']]]]){summary.append(el('strong',title));const g=el('div');g.className='m2-grid';for(const [label,k] of items){const l=el('label',label),v=el('div',String(identity[k]?.nama??identity[k]??'')||'—');v.className='m3e-rep-value';l.append(v);g.append(l);}summary.append(g);}}

const detailButton=btn('Detail Identitas',()=>openIdentity());
async function openIdentity(){
 if(kind==='corporate')return openCorporate();
 const selected=source.value, id=row.dataset.clientId||'', original=name.value;
 if(selected==='database'&&!id){status.textContent='Pilih klien terlebih dahulu.';return;}
 const dlg=el('dialog');dlg.className='m3e-rep-detail';const h=el('h3','Detail Identitas Perorangan'), msg=el('p','Memuat identitas...'), content=el('div'), footer=el('div');content.className='m2-grid';footer.className='m3e-rep-footer';dlg.append(h,msg,content,footer);root.append(dlg);dlg.addEventListener('close',()=>dlg.remove(),{once:true});footer.append(btn('Batal',()=>dlg.close()));dlg.showModal();
 try{let d=identity?structuredClone(identity):{nama:original};if(!identity&&selected==='database'){const u=@json(route('layanan.akta-referensi.klien.show',['id'=>123456789]));const res=await fetch(u.replace('123456789',encodeURIComponent(id)),{headers:{Accept:'application/json'},cache:'no-store'});if(!res.ok)throw Error('HTTP '+res.status);d=(await res.json()).data;if(!d||String(d.klien_id)!==id)throw Error('Referensi tidak sesuai');}if(!dlg.open)return;
 const fields={};for(const [k,label] of Object.entries({sapaan:'Sapaan',nama:'Nama lengkap',gelar:'Gelar (opsional)',warga:'Kewarganegaraan',lahir:'Tempat lahir',tanggal:'Tanggal lahir (dd-mm-yyyy)',pekerjaan:'Pekerjaan',nik:'NIK',paspor:'Nomor paspor',jalan:'Alamat jalan',rt:'RT',rw:'RW',kode_pos:'Kode pos'})){const opts=k==='sapaan'?['','Tuan','Nyonya','Nona']:k==='warga'?['','Indonesia','Asing']:null;const f=field(content,label,opts?'select':'input');if(opts)for(const v of opts)f.add(new Option(v||'Pilih',v));else f.maxLength=k==='jalan'?500:255;f.value=d[k]||'';fields[k]=f;}
 fields.tanggal.dataset.repBirth='1';fields.tanggal.placeholder='dd-mm-yyyy';fields.tanggal.maxLength=10;
 fields.nik.maxLength=16;fields.nik.inputMode='numeric';fields.nik.pattern='[0-9]{16}';fields.nik.addEventListener('input',()=>{fields.nik.value=fields.nik.value.replace(/[^0-9]/g,'').slice(0,16);});fields.nik.value=fields.nik.value.replace(/[^0-9]/g,'').slice(0,16);
 function citizenship(){const foreign=fields.warga.value==='Asing';fields.nik.parentElement.hidden=foreign;fields.paspor.parentElement.hidden=!foreign;}fields.warga.addEventListener('change',citizenship);citizenship();
 const urls=[@json(route('wilayah.provinces')),@json(route('wilayah.regencies',['provinceId'=>'__ID__'])),@json(route('wilayah.districts',['regencyId'=>'__ID__'])),@json(route('wilayah.villages',['districtId'=>'__ID__']))], keys=['provinsi','kabupaten','kecamatan','desa'];const regions=keys.map((k,i)=>field(content,['Provinsi','Kabupaten / Kota','Kecamatan','Desa / Kelurahan'][i],'select'));for(const k of ['jalan','rt','rw','kode_pos'])content.append(fields[k].parentElement);let generation=0;const apply=btn('Terapkan Identitas',()=>{if(!row.isConnected||source.value!==selected||(row.dataset.clientId||'')!==id){dlg.close();return;}if(fields.warga.value==='Indonesia'&&!/^\d{16}$/.test(fields.nik.value)){msg.textContent='NIK wajib tepat 16 digit.';return;}if(fields.warga.value==='Asing'&&!fields.paspor.value.trim()){msg.textContent='Nomor paspor wajib diisi.';return;}if(!fields.nama.value.trim()){msg.textContent='Nama wajib diisi.';return;}const date=fields.tanggal.value.trim();if(date){const m=/^(\d{2})-(\d{2})-(\d{4})$/.exec(date);const dt=m?new Date(Date.UTC(+m[3],+m[2]-1,+m[1])):null;if(!m||dt.getUTCDate()!==+m[1]||dt.getUTCMonth()!==+m[2]-1||dt.getUTCFullYear()!==+m[3]||+m[3]<1900||date.split('-').reverse().join('-')>new Date().toLocaleDateString('sv-SE')){msg.textContent='Tanggal lahir tidak valid.';return;}}identity=Object.fromEntries(Object.entries(fields).map(([k,f])=>[k,f.value.trim()]));keys.forEach((k,i)=>identity[k]={id:regions[i].value,nama:regions[i].value?regions[i].selectedOptions[0].textContent:''});if(identity.warga==='Asing')identity.nik='';else identity.paspor='';name.value=identity.nama;renderIdentity();status.textContent='Detail identitas diterapkan (mode uji)';dlg.close();});footer.append(apply);
 async function fill(start,restore){const n=++generation;apply.disabled=true;for(let i=start;i<4;i++){regions[i].replaceChildren(new Option('Pilih wilayah',''));regions[i].disabled=true;}try{for(let i=start;i<4;i++){if(i&&!regions[i-1].value)break;const res=await fetch(urls[i].replace('__ID__',i?encodeURIComponent(regions[i-1].value):''),{headers:{Accept:'application/json'}});if(!res.ok)throw Error('Wilayah HTTP '+res.status);const list=await res.json();if(n!==generation||!dlg.open)return;for(const x of list)regions[i].add(new Option(x.name,String(x.id)));regions[i].disabled=false;if(restore){const v=String(d[keys[i]]?.id||'');regions[i].value=v;if(v&&!regions[i].value)throw Error('Wilayah referensi tidak tersedia');}else break;}if(n===generation){apply.disabled=false;msg.textContent='Mode uji: tidak mengubah master klien.';}}catch(e){if(n===generation)msg.textContent=e.message;}}
 regions.forEach((f,i)=>f.onchange=()=>{if(i<3)fill(i+1,false);});await fill(0,true);
 }catch(e){msg.textContent='Gagal memuat identitas: '+e.message;}
}
const search=field(grid,'Cari nama klien');const results=el('div'),status=el('p');let page=1,last=1,seq=0;const prev=btn('Sebelumnya',()=>load(page-1)),next=btn('Berikutnya',()=>load(page+1));
async function load(p){const token=++seq;results.replaceChildren();status.textContent='Memuat...';prev.disabled=next.disabled=true;try{const u=new URL(kind==='corporate'?location.pathname:individualUrl,location.origin);u.searchParams.set(kind==='corporate'?'holder_corporate':'browse','1');u.searchParams.set('q',search.value.trim());u.searchParams.set('page',String(p));const res=await fetch(u,{headers:{Accept:'application/json'},cache:'no-store'});if(!res.ok)throw Error('HTTP '+res.status);const out=await res.json();if(token!==seq||!row.isConnected||source.value!=='database')return;if(!Array.isArray(out.data)||!out.meta)throw Error('Respons tidak valid');page=out.meta.page;last=out.meta.last_page;status.textContent=out.meta.total+' klien | Halaman '+page+' / '+last;prev.disabled=page<=1;next.disabled=page>=last;for(const x of out.data){const b=btn([x.nama,x.jenis,x.wilayah].filter(Boolean).join(' | '),()=>{row.dataset.clientId=String(x.id);name.value=x.nama;identity=null;renderIdentity();results.replaceChildren();status.textContent='Klien terpilih';prev.disabled=next.disabled=true;});results.append(b);}}catch(e){if(token===seq)status.textContent='Gagal memuat: '+e.message;}}
const searchBox=el('div');searchBox.append(search.parentElement,btn('Cari',()=>load(1)),status,results,prev,next);searchBox.hidden=true;source.onchange=()=>{seq++;delete row.dataset.clientId;identity=null;renderIdentity();name.value='';name.readOnly=true;searchBox.hidden=source.value!=='database';results.replaceChildren();status.textContent='';if(source.value==='database')load(1);};
name.readOnly=true;row.append(detailButton,summary);row.append(grid,searchBox,btn('Hapus pihak',()=>row.remove()));group.append(row);row.restoreRepresentation=x=>{source.value=x.sumber;row.dataset.repId=String(x.id);serial=Math.max(serial,Number(x.id));if(x.klien_id)row.dataset.clientId=String(x.klien_id);name.value=x.nama||"";role.value=x.jabatan||"";basis.value=x.dasar_kewenangan||"";identity=x.identitas?structuredClone(x.identitas):null;searchBox.hidden=source.value!=="database";renderIdentity();};row.readRepresentation=()=>({id:row.dataset.repId,jenis:kind,sumber:source.value,klien_id:row.dataset.clientId||null,nama:name.value.trim(),identitas:identity?{...identity,nama:name.value.trim()}:null,jabatan:role.value.trim(),dasar_kewenangan:basis.value.trim()});}
function init(){for(const person of persons.children){if(person.querySelector('.m3e-rep'))continue;const cap=person.querySelector('.m3e-capacity');if(!cap)continue;const panel=el('div');panel.className='m3e-rep';for(const [kind,title] of [['individual','Orang perseorangan yang diwakili'],['corporate','Badan hukum yang diwakili']]){const section=el('section');section.dataset.repKind=kind;section.hidden=true;const group=el('div');section.append(el('strong',title),group,btn('+ Tambah pihak yang diwakili',()=>add(group,kind)));panel.append(section);}cap.append(panel);sync(person);}}
function sync(person){for(const section of person.querySelectorAll('[data-rep-kind]')){const check=person.querySelector('[data-capacity="'+section.dataset.repKind+'"]');section.hidden=!check.checked;}}
persons.addEventListener('change',e=>{if(e.target.matches('[data-capacity]'))sync(e.target.closest('article'));});new MutationObserver(init).observe(persons,{childList:true});init();
root.m3eRestoreRepresentations=(card,p)=>{init();for(const c of card.querySelectorAll("[data-capacity]")){c.checked=(p.kapasitas||[]).includes(c.dataset.capacity);c.dispatchEvent(new Event("change",{bubbles:true}));}for(const x of p.pihak_diwakili||[]){const section=card.querySelector(`[data-rep-kind="${x.jenis}"]`);if(!section||section.hidden)throw Error("Kapasitas perwakilan tidak sesuai");const group=section.querySelector("div");add(group,x.jenis);group.lastElementChild.restoreRepresentation(x);}card.dispatchEvent(new Event("change",{bubbles:true}));};
root.m3eReadRepresentations=()=>Array.from(persons.children).map(p=>({penghadap_id:p.dataset.personId,pihak:Array.from(p.querySelectorAll('.m3e-rep-row')).filter(r=>!r.closest('section').hidden).map(r=>r.readRepresentation())}));
})();
</script>

<style>.m3e-rep-detail{position:fixed;inset:0;margin:auto;width:min(900px,94vw);max-height:88vh;overflow:auto;background:white;color:#25334f;border:1px solid #cbd5e1;border-radius:12px;padding:20px}.m3e-rep-detail::backdrop{background:#0f172a88}.m3e-rep-detail h3{background:#25334f;color:white;padding:16px}.m3e-rep-footer{display:flex;justify-content:flex-end;gap:12px;padding:16px}.m3e-rep-detail label{display:block}.m3e-rep-detail input,.m3e-rep-detail select{width:100%;border:1px solid #cbd5e1;padding:10px;border-radius:6px}</style>

<style>.m3e-rep-detail [hidden]{display:none!important}.m3e-rep-summary{margin:12px 0}.m3e-rep-summary strong{display:block;margin:12px 0}.m3e-rep-value{background:#f1f5f9;border:1px solid #cbd5e1;border-radius:6px;padding:10px;overflow-wrap:anywhere}.m3e-rep-detail .flatpickr-calendar{z-index:10000}</style>

<style id="m3e-rep-calendar-r2">
.m3e-rep-detail{box-sizing:border-box;max-width:94vw;overflow-x:hidden!important}
.m3e-rep-detail .m2-grid{min-width:0;grid-template-columns:repeat(3,minmax(0,1fr))}
.m3e-rep-detail .m2-grid>*{min-width:0}
.m3e-rep-detail input,.m3e-rep-detail select{box-sizing:border-box;min-width:0;max-width:100%}
.m3e-rep-detail .flatpickr-wrapper{display:block;position:relative;width:100%;min-width:0}
.m3e-rep-detail .flatpickr-calendar.static{top:100%;left:auto;right:0;z-index:10000;max-width:calc(94vw - 48px)}
.m3e-rep-detail .m3e-rep-calendar-open{display:block;margin-top:6px;padding:6px 10px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#25334f;font-size:12px}
@media(max-width:700px){.m3e-rep-detail .m2-grid{grid-template-columns:minmax(0,1fr)}}
</style>

<style id="m3e-rep-calendar-r3">
.m3e-rep-detail .flatpickr-current-month{display:flex;align-items:center;gap:4px;box-sizing:border-box;padding:4px 0!important;font-size:14px!important}
.m3e-rep-detail .flatpickr-current-month .numInputWrapper{display:none!important}
.m3e-rep-detail .flatpickr-current-month .flatpickr-monthDropdown-months{width:58%!important;min-width:0!important;padding:2px!important;font-size:14px!important;border:0!important}
.m3e-rep-detail .flatpickr-current-month .m3e-rep-year{width:42%!important;min-width:0!important;padding:2px!important;font-size:14px!important;border:1px solid #cbd5e1!important;background:white!important;color:#25334f!important}
</style>
<script>
(function(){
 const root=document.getElementById('m2a');
 if(!root || root.dataset.m702Exclusive==='1')return;
 root.dataset.m702Exclusive='1';
 const sections=()=>Array.from(root.querySelectorAll('details')).filter(d=>!d.parentElement.closest('details') || !root.contains(d.parentElement.closest('details')));
 root.addEventListener('click',function(e){
  const summary=e.target.closest('summary');
  if(!summary || !root.contains(summary) || e.target.closest('button,a,input,select,textarea,label'))return;
  const section=summary.parentElement;
  const list=sections();
  if(!list.includes(section))return;
  e.preventDefault();
  const opening=!section.open;
  list.forEach(d=>{d.open=opening && d===section;});
 });
})();
</script>

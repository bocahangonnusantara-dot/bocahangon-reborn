<div id="m7-master-form" class="m7-global-standard" data-m7-draft-contract="{{ json_encode(app(\App\Services\Akta\UniversalAktaFormEngine::class)->draftContract((int)$descriptor['layanan_id']), JSON_THROW_ON_ERROR) }}">
    <p class="m7-mode"><strong>Mode Master / Pengujian</strong> — {{ $descriptor['jenis_pejabat'] === 'ppat' ? 'PPAT' : 'Notaris' }}. Simpan draft tersedia; Generate Word belum aktif.</p>
    <div class="m7-stats" aria-label="Ringkasan formulir">
        <div class="m7-stat">Bagian formulir<strong>{{ count($descriptor['sections']) }}</strong></div>
        <div class="m7-stat">Komponen bersama<strong>{{ count(array_filter($descriptor['sections'], fn ($s) => $s['shared'])) }}</strong></div>
        <div class="m7-stat">Komponen khusus<strong>{{ count(array_filter($descriptor['sections'], fn ($s) => !$s['shared'])) }}</strong></div>
    </div>
    <div class="m7-global-toolbar"><strong>Formulir Akta</strong><button type="button" data-m7-toggle="open">Buka Semua</button><button type="button" data-m7-toggle="close">Tutup Semua</button></div>
    @php
        $m7SectionIcons = [
            'informasi_order'=>'M5 3h14v18H5z M8 8h8 M8 12h8',
            'kepala_akta'=>'M5 3h14v18H5z M8 8h8 M8 12h8 M8 16h5',
            'identitas_pejabat'=>'M12 3a4 4 0 1 0 0 8a4 4 0 1 0 0-8 M4 21v-3a8 8 0 0 1 16 0v3',
            'penghadap'=>'M12 3a4 4 0 1 0 0 8a4 4 0 1 0 0-8 M4 21v-3a8 8 0 0 1 16 0v3',
            'identitas_entitas'=>'M3 21h18 M5 21V3h14v18 M9 7h1 M14 7h1 M9 12h1 M14 12h1 M10 21v-5h4v5',
            'kegiatan_usaha'=>'M3 7h18v14H3z M8 7V3h8v4 M3 13h18',
            'permodalan'=>'M3 5h18v15H3z M3 9h18 M15 14h3',
            'pemegang_saham'=>'M12 3v9h9 M21 15A9 9 0 1 1 9 3',
            'direksi_komisaris'=>'M12 3h5v5h-5z M14 8v5 M5 13h14 M5 13v4 M19 13v4 M2 17h6v5H2z M16 17h6v5h-6z',
        ];
        $m7SectionDescriptions = [
            'informasi_order'=>'Informasi layanan dan mode pengujian', 'kepala_akta'=>'Nomor, tanggal, hari dan pukul',
            'identitas_pejabat'=>'Identitas pejabat', 'penghadap'=>'Identitas dan kapasitas penghadap',
            'identitas_entitas'=>'Identitas dan kedudukan entitas', 'kegiatan_usaha'=>'Klasifikasi kegiatan usaha KBLI 2025',
            'permodalan'=>'Modal dasar dan modal disetor', 'pemegang_saham'=>'Kepemilikan dan jumlah saham',
            'direksi_komisaris'=>'Susunan pengurus perseroan', 'saksi'=>'Identitas saksi', 'penutup'=>'Keterangan penutup akta',
        ];
    @endphp
    @foreach($descriptor['sections'] as $section)
        <details class="m7-section" data-m7-section-key="{{ $section['key'] }}">
            <summary class="m7-section-summary">
                <span class="m7-section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="{{ $m7SectionIcons[$section['key']] ?? 'M5 3h14v18H5z M8 8h8 M8 12h8 M8 16h5' }}"/></svg></span>
                <span class="m7-section-heading"><span>{{ str_pad((string)$section['number'], 2, '0', STR_PAD_LEFT) }}. {{ $section['label'] }}</span><small>{{ $m7SectionDescriptions[$section['key']] ?? ($section['shared'] ? 'Komponen bersama' : 'Komponen khusus layanan') }}</small></span>
                <span class="m7-section-status">Pengujian</span>
            </summary>
            @switch($section['key'])
                @case('informasi_order')
                    <p class="m2-note">Tidak memerlukan Order pada mode pengujian.</p>
                    <p class="m2-note">Layanan: {{ $title }} · ID {{ $descriptor['layanan_id'] }}</p>
                    @break
                @case('kepala_akta')
                    @include('layanan.components.akta-shared.master-head-fields')
                    @break
                @case('identitas_pejabat')
                    @include('layanan.components.akta-shared.master-officer-fields')
                    @break
                @case('penghadap')
                    @include('layanan.components.akta-shared.master-penghadap-fields')
                    @break
                @case('saksi')
                    @include('layanan.components.akta-shared.master-saksi-fields')
                    @break
                @case('penutup')
                    @include('layanan.components.akta-shared.master-penutup-fields')
                    @break
                @case('identitas_entitas')
                @case('kegiatan_usaha')
                @case('permodalan')
                @case('pemegang_saham')
                @case('direksi_komisaris')
                @case('tujuan_kegiatan')
                @case('kekayaan_penyertaan')
                @case('pendiri_anggota_sekutu')
                @case('organ_entitas')
                @case('susunan_saham')
                    @include('layanan.components.akta-shared.master-business-fields')
                    @break
                @case('akta_sebelumnya')
                @case('dasar_keputusan')
                @case('materi_perubahan')
                @case('hasil_rapat')
                @case('pembubaran')
                @case('penggabungan')
                @case('transaksi_saham')
                    @include('layanan.components.akta-shared.master-change-fields')
                    @break
                @case('substansi_akta')
                    @include('layanan.components.akta-shared.master-agreement-fields')
                    @break
                @case('objek_tanah')
                @case('dasar_hak')
                @case('jual_beli')
                @case('hibah')
                @case('pembagian_hak')
                @case('hak_tanggungan')
                @case('kuasa_hak_tanggungan')
                @case('tukar_menukar')
                @case('inbreng')
                @case('pemberian_hak')
                @case('data_keluarga')
                @case('akad_syariah')
                @case('objek_akad')
                @case('ketentuan_akad')
                @case('substansi_kuasa_pernyataan')
                    @include('layanan.components.akta-shared.master-land-other-fields')
                    @break
                @default
                    <p>{{ $section['shared'] ? 'Komponen bersama' : 'Komponen khusus layanan' }} — menunggu integrasi pengisian.</p>
            @endswitch
        </details>
    @endforeach
    <div style="margin:16px 0;padding:16px;background:white;border:1px solid #dce5ef;border-radius:10px">
        <button type="button" data-m7-save style="background:#183b56;color:white;padding:10px 18px;border-radius:8px">Simpan &amp; Preview</button>
        <p data-m7-save-status role="status" aria-live="polite"></p>
    </div>
</div>
<style>
#m7-master-form.m7-global-standard{max-width:1100px;margin:0 auto;color:#20334f;font-size:14px}
#m7-master-form .m7-mode{background:#fff;border:1px solid #dce5ef;border-left:4px solid #426a9b;border-radius:10px;padding:14px 18px;margin:0 0 16px;line-height:1.6}
#m7-master-form .m7-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:16px 0}
#m7-master-form .m7-stat{background:#fff;border:1px solid #dce5ef;border-radius:12px;padding:16px;display:flex;flex-direction:column;gap:6px;color:#52657e}
#m7-master-form .m7-stat strong{font-size:26px;color:#193553}
@media(max-width:600px){#m7-master-form .m7-stats{grid-template-columns:1fr}}
#m7-master-form > .m7-global-toolbar{display:flex;gap:8px;flex-wrap:wrap;align-items:center;justify-content:flex-end;margin:24px 0 12px}
#m7-master-form > .m7-global-toolbar>strong{margin-right:auto;font-size:17px}
#m7-master-form > .m7-section{background:#fff;border:1px solid #dce5ef;border-radius:12px;margin:10px 0;box-shadow:0 2px 5px #172c4610}
#m7-master-form > .m7-section[open]{border-color:#91a9c8}
#m7-master-form > .m7-section > summary{list-style:none;cursor:pointer;display:flex;align-items:center;gap:14px;padding:16px;font-weight:600;min-height:72px;box-sizing:border-box}
#m7-master-form > .m7-section > summary::-webkit-details-marker{display:none}
#m7-master-form > .m7-section > summary:after{content:'';width:9px;height:9px;border-right:2px solid #536d8c;border-bottom:2px solid #536d8c;transform:rotate(45deg);margin-left:auto;flex:none}
#m7-master-form > .m7-section[open]>summary:after{transform:rotate(225deg)}
#m7-master-form > .m7-section[open]>summary{background:#f5f8fc;border-bottom:1px solid #dce5ef}
#m7-master-form > .m7-section .m7-section-icon{width:42px;height:42px;display:grid;place-items:center;border-radius:10px;background:#eaf0fa;color:#365c91;flex:none}
#m7-master-form > .m7-section .m7-section-icon svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
#m7-master-form > .m7-section .m7-section-heading{display:flex;flex-direction:column;gap:4px;flex:1;min-width:0}
#m7-master-form > .m7-section .m7-section-heading small{font-size:12px;font-weight:400;color:#61738b}
#m7-master-form > .m7-section .m7-section-status{font-size:11px;font-weight:500;color:#52657e;background:#edf2f7;border-radius:20px;padding:5px 9px}
#m7-master-form > .m7-global-toolbar > button{border:1px solid #b8c7d9;border-radius:8px;padding:10px 15px;cursor:pointer;background:#fff;color:#29496e;font:inherit;font-weight:600}
#m7-master-form > .m7-global-toolbar > button[data-m7-toggle=open]{background:#24486f;color:#fff;border-color:#24486f}
#m7-master-form > .m7-global-toolbar{padding:0;justify-content:flex-start;box-sizing:border-box}
#m7-master-form > .m7-global-toolbar > strong{flex:1 1 auto}
#m7-master-form > .m7-section{padding:0 16px 16px}#m7-master-form > .m7-section:not([open]){padding-bottom:0}#m7-master-form > .m7-section > summary{margin:0 -16px}
#m7-master-form > .m7-section > summary:focus-visible,#m7-master-form > .m7-global-toolbar > button:focus-visible{outline:3px solid #7ca6db;outline-offset:-3px}
@media(max-width:600px){#m7-master-form > .m7-section .m7-section-status{display:none}#m7-master-form > .m7-section > summary{gap:10px;padding:12px}#m7-master-form > .m7-global-toolbar > strong{flex-basis:100%}}
#m7-master-form .m7-fields{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;padding:16px 0}
#m7-master-form .m7-fields label{display:flex;flex-direction:column;gap:6px;font-weight:500}
#m7-master-form .m7-fields input,#m7-master-form .m7-fields select{width:100%;box-sizing:border-box;padding:10px;border:1px solid #cbd5e1;border-radius:8px;background:white;color:#0f172a}
#m7-master-form .m7-fields input[readonly]{background:#f1f5f9}
</style>
<script>
(function(){const root=document.getElementById('m7-master-form');if(!root)return;const date=root.querySelector('#m7-date'),day=root.querySelector('#m7-day'),msg=root.querySelector('#m7-date-msg');if(!date||!day||!msg)return;
function update(){day.value='';msg.textContent='';date.setCustomValidity('');if(!date.value)return;const m=/^(\d{2})-(\d{2})-(\d{4})$/.exec(date.value);let d=m?new Date(m[3]+'-'+m[2]+'-'+m[1]+'T00:00:00Z'):null;if(!d||!Number.isFinite(d.getTime())||d.getUTCDate()!==Number(m[1])||d.getUTCMonth()+1!==Number(m[2])||d.getUTCFullYear()!==Number(m[3])||Number(m[3])<1000){msg.textContent='Tanggal tidak valid (dd-mm-yyyy).';date.setCustomValidity(msg.textContent);return;}day.value=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][d.getUTCDay()];}
date.addEventListener('input',update);date.addEventListener('change',update);update();})();
</script>

<style>
#m7-master-form .m2b-body{padding:20px}#m7-master-form .m2b-card{border:1px solid #dce5ef;border-radius:10px;margin:12px 0;background:#f8fafc}#m7-master-form .m2b-head{display:flex;align-items:center;justify-content:space-between;padding:12px 20px;border-bottom:1px solid #dce5ef}#m7-master-form [hidden]{display:none!important}#m7-master-form button:disabled{opacity:.45;cursor:not-allowed}#m7-master-form textarea{width:100%;box-sizing:border-box;border:1px solid #b8c7d9;border-radius:8px;padding:11px;font:inherit}#m7-master-form .m2b-wide{grid-column:1/-1}#m7-master-form .m2-touched:invalid{border-color:#b77979} #m7-master-form select:invalid:not(.m2-touched),#m7-master-form input:invalid:not(.m2-touched){border-color:#b8c7d9} #m2b-kbli-dialog{width:min(1050px,92vw);max-height:88vh;padding:0;border:1px solid #cbd5e1;border-radius:14px;color:#20334f;background:white} #m2b-kbli-dialog::backdrop{background:#14243b99} #m2b-kbli-dialog[open]{display:flex;flex-direction:column} #m2b-kbli-dialog .m2b-modal-head,#m2b-kbli-dialog .m2b-modal-foot{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px;background:#edf2f7} #m2b-kbli-dialog .m2b-modal-body{overflow:auto;padding:20px;min-height:0} #m2b-kbli-dialog .m2b-category{display:block;width:100%;text-align:left;margin:8px 0;padding:14px} #m2b-kbli-dialog .m2b-kbli-item{border:1px solid #dce5ef;border-radius:8px;padding:12px;margin:8px 0} #m2b-kbli-dialog .m2b-kbli-item label{display:flex;align-items:center;gap:12px} #m2b-kbli-dialog input[type=checkbox]{width:auto;min-height:0} #m2b-kbli-dialog .m2b-kbli-item p{white-space:pre-wrap}
#m7-master-form #m2b-kbli-dialog{position:fixed;inset:0;margin:auto;width:min(1120px,94vw);height:min(760px,88vh);max-height:88vh;box-shadow:0 24px 80px #14243b55;box-sizing:border-box}
#m7-master-form #m2b-kbli-dialog .m2b-modal-head{background:#20334f;color:#fff;padding:16px 22px;flex-shrink:0}
#m7-master-form #m2b-kbli-title{font-size:20px;font-weight:700;margin:0;color:#fff}
#m7-master-form #m2b-kbli-dialog .m2b-modal-body{flex:1;min-height:0;background:#f4f7fb;padding:20px 24px;overscroll-behavior:contain}
#m7-master-form #m2b-kbli-dialog .m2b-modal-foot{flex-shrink:0;background:#fff;border-top:1px solid #dce5ef;padding:14px 22px}
#m7-master-form #m2b-add-kbli:not(:disabled){background:#20334f;color:white;border-color:#20334f}
#m7-master-form #m2b-kbli-info{margin:14px 0 10px;font-weight:600;color:#52657d}
#m7-master-form #m2b-back-kbli:not([hidden]){margin-top:10px}
#m7-master-form #m2b-kbli-dialog .m2b-category{display:flex;align-items:center;gap:14px;background:#fff;border:1px solid #dce5ef;padding:10px 14px;min-height:56px;text-align:left;white-space:normal}
#m7-master-form #m2b-kbli-dialog .m2b-category:hover{background:#eaf0fa;border-color:#8fa8ce}
#m7-master-form .m2b-cat-code,#m7-master-form .m2b-code-badge{display:inline-flex;align-items:center;justify-content:center;background:#eaf0fa;color:#365c91;border-radius:7px;padding:8px 12px;font-weight:700;flex-shrink:0}
#m7-master-form .m2b-cat-name,#m7-master-form .m2b-code-title{flex:1;min-width:0;text-align:left;overflow-wrap:anywhere}
#m7-master-form .m2b-cat-arrow{margin-left:auto;color:#64748b;font-size:24px}
#m7-master-form #m2b-kbli-dialog .m2b-kbli-item{background:#fff;padding:12px 14px;margin:8px 0;border-radius:10px}
#m7-master-form #m2b-kbli-dialog .m2b-kbli-item label{display:flex;flex-direction:row;align-items:center;justify-content:flex-start;text-align:left;gap:12px;cursor:pointer}
#m7-master-form #m2b-kbli-dialog .m2b-kbli-item input[type=checkbox]{appearance:auto;width:18px;height:18px;min-height:0;flex:0 0 18px;margin:0;accent-color:#365c91;padding:0}
#m7-master-form #m2b-kbli-dialog .m2b-kbli-item details{margin:8px 0 0 30px;border:0;box-shadow:none;background:transparent;padding:0}
#m7-master-form #m2b-kbli-dialog .m2b-kbli-item details summary{padding:7px 10px;min-height:0;font-size:13px;font-weight:500;color:#365c91;background:#f4f7fb;border-radius:6px;box-shadow:none}
#m7-master-form #m2b-kbli-dialog .m2b-kbli-item details p{margin:6px 10px 12px;line-height:1.55}
@media(max-width:600px){#m7-master-form #m2b-kbli-dialog .m2b-modal-body{padding:12px}#m7-master-form #m2b-kbli-dialog .m2b-modal-head,#m7-master-form #m2b-kbli-dialog .m2b-modal-foot{padding:10px}#m7-master-form #m2b-kbli-dialog .m2b-kbli-item label{flex-wrap:wrap}#m7-master-form .m2b-code-title{flex-basis:100%}}
 #m7-master-form .m2r-table{overflow:auto;margin-top:12px} #m7-master-form .m2r-table table{width:100%;border-collapse:collapse} #m7-master-form .m2r-table th,#m7-master-form .m2r-table td{padding:12px;border:1px solid #dce5ef;text-align:left;vertical-align:top;white-space:pre-wrap} #m7-master-form .m2r-table th{background:#edf2f7}

#m7-master-form .m2c-scroll{overflow-x:auto;margin:14px 0}#m7-master-form .m2c-table{width:100%;border-collapse:collapse;min-width:700px}#m7-master-form .m2c-table th,#m7-master-form .m2c-table td{padding:12px;border:1px solid #dce5ef;text-align:left}#m7-master-form .m2c-table th{background:#edf2f7}#m7-master-form .m2c-table select{min-width:190px}#m7-master-form .m2c-table input{min-width:110px}#m7-master-form #m2c-msg{padding:12px;background:#fff4e5;border-radius:8px}#m7-master-form #m2c-msg[data-valid=true]{background:#eaf5ee;color:#23623c}
#m2d-board h3{margin:22px 0 8px;font-weight:700}#m2d-board .m2d-other{display:grid;gap:8px;margin-top:10px}#m2d-board .m2d-other[hidden]{display:none}#m2d-msg{margin-top:16px;padding:12px;border-radius:8px;background:#fff4e5}#m2d-msg[data-valid=true]{background:#eaf5ee;color:#23623c}
#m2e-msg{padding:12px;border-radius:8px;background:#fff4e5}#m2e-msg[data-valid=true]{background:#eaf5ee;color:#23623c}
#m7-master-form .m3e-rep section{margin-top:14px}#m7-master-form .m3e-rep-row{border:1px solid #cbd5e1;border-radius:8px;padding:12px;margin:10px 0}#m7-master-form .m3e-rep-row label{display:block!important}#m7-master-form .m3e-rep [hidden]{display:none!important}
.m3e-rep-detail{position:fixed;inset:0;margin:auto;width:min(900px,94vw);max-height:88vh;overflow:auto;background:white;color:#25334f;border:1px solid #cbd5e1;border-radius:12px;padding:20px}.m3e-rep-detail::backdrop{background:#0f172a88}.m3e-rep-detail h3{background:#25334f;color:white;padding:16px}.m3e-rep-footer{display:flex;justify-content:flex-end;gap:12px;padding:16px}.m3e-rep-detail label{display:block}.m3e-rep-detail input,.m3e-rep-detail select{width:100%;border:1px solid #cbd5e1;padding:10px;border-radius:6px}
.m3e-rep-detail [hidden]{display:none!important}.m3e-rep-summary{margin:12px 0}.m3e-rep-summary strong{display:block;margin:12px 0}.m3e-rep-value{background:#f1f5f9;border:1px solid #cbd5e1;border-radius:6px;padding:10px;overflow-wrap:anywhere}.m3e-rep-detail .flatpickr-calendar{z-index:10000}</style>
<script>
(function(){
const root=document.getElementById('m7-master-form'); if(!root)return;
const q=s=>root.querySelector(s), persons=q('#m2b-persons'), kblis=q('#m2b-kblis'); let serial=0;
const rows=()=>Array.from(persons.children), f=(r,k)=>r.querySelector('[data-field="'+k+'"]');
function refresh(){rows().forEach((r,i)=>{r.querySelector('[data-person-title]').textContent='Penghadap '+(i+1);r.querySelector('[data-remove]').disabled=rows().length<=1;const foreign=f(r,'warga').value==='Asing';f(r,'nik').disabled=foreign;f(r,'nik').required=!foreign;f(r,'paspor').disabled=!foreign;f(r,'paspor').required=foreign;r.querySelector('[data-passport]').hidden=!foreign;});}
function addPerson(){const r=q('#m2b-person-template').content.firstElementChild.cloneNode(true);do{serial++;}while(rows().some(x=>x.dataset.personId===String(serial)));r.dataset.personId=String(serial);persons.append(r);refresh();}
q('#m2b-add-person').addEventListener('click',addPerson);persons.addEventListener('click',e=>{const b=e.target.closest('[data-remove]');if(b&&rows().length>1){b.closest('article').remove();refresh();}});persons.addEventListener('change',refresh);persons.addEventListener('input',e=>{if(e.target.dataset.field==='nama')refresh();});addPerson();
})();

(function(){
const root=document.getElementById('m7-master-form'); if(!root)return;
const q=s=>root.querySelector(s), persons=q('#m2b-persons');
const urls={provinces:@json(route('wilayah.provinces')),regencies:@json(route('wilayah.regencies',['provinceId'=>'__ID__'])),districts:@json(route('wilayah.districts',['regencyId'=>'__ID__'])),villages:@json(route('wilayah.villages',['districtId'=>'__ID__']))};
const cache=new Map();
async function load(url){if(!cache.has(url)){cache.set(url,fetch(url,{headers:{Accept:'application/json'}}).then(r=>{if(!r.ok)throw Error('HTTP '+r.status);return r.json()}).then(a=>{if(!Array.isArray(a))throw Error('Data tidak valid');return a}).catch(e=>{cache.delete(url);throw e}));}return cache.get(url)}
function chain(fields,shared){let generation=0;const keys=['provinces','regencies','districts','villages'];const ready=fields.map(()=>false);function sync(){fields.forEach((el,i)=>el.disabled=shared()||!ready[i]);}async function fill(i,parent){const token=++generation;for(let j=i;j<fields.length;j++){ready[j]=false;fields[j].replaceChildren(new Option('Pilih wilayah',''));}sync();try{const data=await load(i?urls[keys[i]].replace('__ID__',encodeURIComponent(parent)):urls.provinces);if(token!==generation)return;data.forEach(x=>fields[i].add(new Option(x.name,String(x.id))));ready[i]=true;sync();}catch(e){if(token===generation){fields[i].replaceChildren(new Option('Gagal memuat - klik untuk ulang',''));ready[i]=true;sync();fields[i].onclick=()=>{fields[i].onclick=null;fill(i,parent);};}}}fields.forEach((el,i)=>el.addEventListener('change',()=>{if(i+1<fields.length){if(el.value)fill(i+1,el.value);else{generation++;for(let j=i+1;j<fields.length;j++){ready[j]=false;fields[j].replaceChildren(new Option('Pilih wilayah',''));}sync();}}}));fill(0);return sync;}
const initialized=new WeakMap();function init(){Array.from(persons.children).forEach(r=>{if(!initialized.has(r)){const f=k=>r.querySelector('[data-field="'+k+'"]');initialized.set(r,chain(['provinsi','kabupaten','kecamatan','desa'].map(f),()=>false));}initialized.get(r)();});}new MutationObserver(init).observe(persons,{childList:true});persons.addEventListener('change',init);init();
function dateCheck(el){const m=/^(\d{2})-(\d{2})-(\d{4})$/.exec(el.value);let valid=!el.value;if(m){const iso=m[3]+'-'+m[2]+'-'+m[1], d=new Date(iso+'T00:00:00Z');valid=+m[3]>=1900&&!isNaN(d)&&d.toISOString().slice(0,10)===iso;}el.setCustomValidity(valid?'':'Gunakan tanggal valid dd-mm-yyyy');}root.addEventListener('input',e=>{if(e.target.matches('#m2-tanggal,[data-field="tanggal"]'))dateCheck(e.target);},true);root.addEventListener('focusout',e=>{if(e.target.matches('input,select,textarea'))e.target.classList.add('m2-touched');});
})();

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


(function(){
const root=document.getElementById('m7-master-form'), persons=document.getElementById('m2b-persons');
if(!root||!persons)return;
const base=@json(route('layanan.akta-referensi.klien.index'));
const detail=@json(route('layanan.akta-referensi.klien.show',['id'=>123456789]));
const modal=document.createElement('dialog');modal.style.cssText='position:fixed;inset:0;margin:auto;width:min(960px,94vw);max-height:85vh;border:0;border-radius:16px;padding:24px;color:#25344d;box-shadow:0 12px 60px #0005';
modal.innerHTML='<h2 style="background:#25344d;color:white;padding:18px;border-radius:10px;font-size:21px;font-weight:bold">Pilih Klien Perorangan</h2><form style="display:flex;gap:8px;margin:16px 0"><input aria-label="Cari Klien" placeholder="Cari nama, NIK lengkap atau kabupaten/kota" maxlength="200" style="flex:1;min-width:0;border:1px solid #cbd5e1;padding:10px;border-radius:8px"><button type="submit" style="background:#25344d;color:white;padding:10px 18px;border-radius:8px">Cari</button></form><p role="status"></p><div style="max-height:45vh;overflow:auto"></div><nav style="display:flex;gap:12px;align-items:center;margin-top:16px"><button type="button" data-prev>Sebelumnya</button><span></span><button type="button" data-next>Berikutnya</button></nav><button type="button" style="margin-top:16px;border:1px solid #cbd5e1;padding:8px 18px;border-radius:8px">Tutup</button>';

document.body.append(modal);const form=modal.querySelector('form'), input=form.querySelector('input'), status=modal.querySelector('p'), results=modal.querySelector('div'), close=modal.lastElementChild;let target=null, seq=0,busy=false;
const field=(r,k)=>r.querySelector('[data-field="'+k+'"]');
function set(el,v){el.value=String(v??'');el.dispatchEvent(new Event('input',{bubbles:true}));el.dispatchEvent(new Event('change',{bubbles:true}));}
async function get(url){const r=await fetch(url,{headers:{Accept:'application/json'},cache:'no-store'});if(!r.ok)throw Error('Permintaan gagal ('+r.status+')');return (await r.json()).data;}
function init(){for(const r of persons.children){if(r.querySelector('[data-client-picker]'))continue;const bar=document.createElement('div');bar.dataset.clientPicker='1';bar.style.cssText='display:flex;gap:12px;align-items:center;margin:12px 0;flex-wrap:wrap';const b=document.createElement('button');b.type='button';b.textContent='Pilih dari Database Klien';b.style.cssText='background:#25344d;color:white;padding:9px 14px;border-radius:8px';const note=document.createElement('span');note.textContent=r.dataset.klienId?'Referensi Klien tersimpan (dapat disesuaikan)':'Input manual';note.setAttribute('role','status');const manual=document.createElement('button');manual.type='button';manual.textContent='Input Klien Manual';manual.style.cssText='border:1px solid #94a3b8;padding:9px 14px;border-radius:8px';manual.onclick=()=>{if(busy)return;if(r.dataset.klienId&&!window.confirm('Lepaskan referensi database? Isian identitas tetap dipertahankan.'))return;delete r.dataset.klienId;note.textContent='Input manual';field(r,'nama')?.focus();};bar.append(b,manual,note);r.querySelector('.m2b-head').after(bar);b.onclick=()=>{target=r;seq++;input.value='';results.replaceChildren();modal.showModal();input.focus();load(1);};}}
new MutationObserver(init).observe(persons,{childList:true});init();
close.onclick=()=>{if(!busy)modal.close();};modal.addEventListener('cancel',e=>{if(busy)e.preventDefault();});modal.addEventListener('close',()=>{seq++;target=null;});
let page=1,last=1,timer;const prev=modal.querySelector('[data-prev]'),next=modal.querySelector('[data-next]'),pageLabel=modal.querySelector('nav span');
async function load(p){if(busy||!modal.open)return;const token=++seq;results.replaceChildren();prev.disabled=next.disabled=true;status.textContent='Memuat daftar Klien...';try{const u=new URL(base,location.href);u.searchParams.set('browse','1');u.searchParams.set('page',p);u.searchParams.set('q',input.value.trim());const response=await fetch(u,{headers:{Accept:'application/json'},cache:'no-store'});if(!response.ok)throw Error('Permintaan gagal ('+response.status+')');const {data,meta}=await response.json();if(token!==seq||!modal.open)return;if(!Array.isArray(data)||!meta)throw Error('Respons tidak valid');page=meta.page;last=meta.last_page;if(page>last){load(last);return;}status.textContent=meta.total+' Klien ditemukan';pageLabel.textContent='Halaman '+page+' dari '+last;prev.disabled=page<=1;next.disabled=page>=last;const table=document.createElement('table');table.style.cssText='width:100%;border-collapse:collapse;text-align:left';const head=table.createTHead().insertRow();for(const title of ['Nama Klien','NIK akhir','Kabupaten/Kota','Aksi']){const th=document.createElement('th');th.textContent=title;th.style.cssText='padding:12px;background:#eef2f7';head.append(th);}const body=table.createTBody();for(const x of data){const row=body.insertRow();for(const value of [x.nama,x.nik_akhir?'•••• '+x.nik_akhir:'-',x.wilayah||'-']){const cell=row.insertCell();cell.textContent=value;cell.style.cssText='padding:12px;border-bottom:1px solid #e2e8f0';}const button=document.createElement('button');button.type='button';button.textContent='Pilih';button.style.cssText='background:#25344d;color:white;padding:8px 14px;border-radius:8px';button.onclick=()=>choose(x);row.insertCell().append(button);}results.append(table);if(!data.length)results.append(document.createTextNode('Tidak ada Klien yang sesuai.'));}catch(e){if(token===seq)status.textContent=e.message;}}
form.onsubmit=e=>{e.preventDefault();clearTimeout(timer);load(1);};input.addEventListener('input',()=>{clearTimeout(timer);seq++;results.replaceChildren();prev.disabled=next.disabled=true;timer=setTimeout(()=>load(1),400);});prev.onclick=()=>load(page-1);next.onclick=()=>load(page+1);modal.addEventListener('close',()=>clearTimeout(timer));
async function region(el,id){id=String(id??'');if(!id){set(el,'');return;}for(let i=0;i<150;i++){if(!el.disabled&&Array.from(el.options).some(o=>o.value===id)){set(el,id);return;}await new Promise(r=>setTimeout(r,100));}throw Error('Wilayah tidak tersedia: '+id);}
async function choose(x){if(busy||!target?.isConnected)return;const r=target;if(field(r,'nama').value&&!window.confirm('Ganti identitas penghadap dengan data Klien terpilih?'))return;busy=true;clearTimeout(timer);input.disabled=true;prev.disabled=next.disabled=true;seq++;form.querySelector('button').disabled=true;close.disabled=true;status.textContent='Memuat identitas...';const keys=['provinsi','kabupaten','kecamatan','desa'], scalar=['warga','nama','lahir','tanggal','pekerjaan','nik','jalan','rt','rw'];const before=Object.fromEntries([...keys,...scalar,'gelar','paspor'].map(k=>[k,field(r,k).value]));let changed=false;try{const d=await get(detail.replace('123456789',encodeURIComponent(x.id)));if(!d||String(d.klien_id)!==String(x.id)||!['Indonesia','Asing'].includes(d.warga))throw Error('Identitas tidak valid');changed=true;for(const k of keys)await region(field(r,k),d[k]?.id);for(const k of scalar)set(field(r,k),d[k]);set(field(r,'gelar'),'');set(field(r,'paspor'),'');r.dataset.klienId=String(d.klien_id);r.querySelector('[data-client-picker] span').textContent='Referensi Klien: '+d.nama+' (dapat disesuaikan)';modal.close();}catch(e){if(changed){try{for(const k of keys)await region(field(r,k),before[k]);for(const k of [...scalar,'gelar','paspor'])set(field(r,k),before[k]);}catch{status.textContent='Pemulihan wilayah gagal. Periksa ulang alamat sebelum menyimpan.';return;}}status.textContent=e.message;}finally{busy=false;input.disabled=false;prev.disabled=page<=1;next.disabled=page>=last;form.querySelector('button').disabled=false;close.disabled=false;}}
})();


(function(){
const root=document.getElementById('m7-master-form'), persons=document.getElementById('m2b-persons');
function read(r){return Array.from(r.querySelectorAll('[data-capacity]:checked')).map(x=>x.dataset.capacity);}
function update(r){const a=read(r);r.querySelector('[data-capacity-status]').textContent=a.length?'Kapasitas dipilih: '+a.length+' (mode uji).':'Belum ditentukan (mode uji).';}
persons.addEventListener('change',e=>{if(e.target.matches('[data-capacity]'))update(e.target.closest('article'));});
root.m3eReadCapacities=()=>Array.from(persons.children).map(r=>({penghadap_id:r.dataset.personId,kapasitas:read(r)}));
})();


(function(){
const root=document.getElementById('m7-master-form'), persons=document.getElementById('m2b-persons');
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
const searchBox=el('div');searchBox.append(search.parentElement,btn('Cari',()=>load(1)),status,results,prev,next);searchBox.hidden=true;source.onchange=()=>{seq++;delete row.dataset.clientId;identity=null;renderIdentity();name.value='';name.readOnly=source.value!=='manual';searchBox.hidden=source.value!=='database';results.replaceChildren();status.textContent='';if(source.value==='database')load(1);};
name.readOnly=false;row.append(detailButton,summary);row.append(grid,searchBox,btn('Hapus pihak',()=>row.remove()));group.append(row);row.restoreRepresentation=x=>{source.value=x.sumber;name.readOnly=source.value!=='manual';row.dataset.repId=String(x.id);serial=Math.max(serial,Number(x.id));if(x.klien_id)row.dataset.clientId=String(x.klien_id);name.value=x.nama||"";role.value=x.jabatan||"";basis.value=x.dasar_kewenangan||"";identity=x.identitas?structuredClone(x.identitas):null;searchBox.hidden=source.value!=="database";renderIdentity();};row.readRepresentation=()=>({id:row.dataset.repId,jenis:kind,sumber:source.value,klien_id:row.dataset.clientId||null,nama:name.value.trim(),identitas:identity?{...identity,nama:name.value.trim()}:null,jabatan:role.value.trim(),dasar_kewenangan:basis.value.trim()});}
function init(){for(const person of persons.children){if(person.querySelector('.m3e-rep'))continue;const cap=person.querySelector('.m3e-capacity');if(!cap)continue;const panel=el('div');panel.className='m3e-rep';for(const [kind,title] of [['individual','Orang perseorangan yang diwakili'],['corporate','Badan hukum yang diwakili']]){const section=el('section');section.dataset.repKind=kind;section.hidden=true;const group=el('div');section.append(el('strong',title),group,btn('+ Tambah pihak yang diwakili',()=>add(group,kind)));panel.append(section);}cap.append(panel);sync(person);}}
function sync(person){for(const section of person.querySelectorAll('[data-rep-kind]')){const check=person.querySelector('[data-capacity="'+section.dataset.repKind+'"]');section.hidden=!check.checked;}}
persons.addEventListener('change',e=>{if(e.target.matches('[data-capacity]'))sync(e.target.closest('article'));});new MutationObserver(init).observe(persons,{childList:true});init();
root.m3eRestoreRepresentations=(card,p)=>{init();for(const c of card.querySelectorAll("[data-capacity]")){c.checked=(p.kapasitas||[]).includes(c.dataset.capacity);c.dispatchEvent(new Event("change",{bubbles:true}));}for(const x of p.pihak_diwakili||[]){const section=card.querySelector(`[data-rep-kind="${x.jenis}"]`);if(!section||section.hidden)throw Error("Kapasitas perwakilan tidak sesuai");const group=section.querySelector("div");add(group,x.jenis);group.lastElementChild.restoreRepresentation(x);}card.dispatchEvent(new Event("change",{bubbles:true}));};
root.m3eReadRepresentations=()=>Array.from(persons.children).map(p=>({penghadap_id:p.dataset.personId,pihak:Array.from(p.querySelectorAll('.m3e-rep-row')).filter(r=>!r.closest('section').hidden).map(r=>r.readRepresentation())}));
})();
</script>

<style>
#m7-master-form {font-size:14px;line-height:1.55;--m7-border:#cbd5e1;--m7-blue:#2563eb;--m7-muted:#64748b}
#m7-master-form > div:first-child h2{font-size:22px;font-weight:700;margin:0 0 4px}
#m7-master-form > details{border-color:#dce3ed!important;border-radius:14px!important;padding:0!important;box-shadow:0 2px 8px #1e293b08;overflow:visible}
#m7-master-form > details > summary{padding:20px 22px;font-size:16px;color:#1e293b;list-style-position:inside}
#m7-master-form > details[open] > summary{background:#f1f5f9;border-radius:14px 14px 0 0;border-bottom:1px solid #dce3ed}
#m7-master-form > details > p{padding:8px 20px}
#m7-master-form .m2b-body{padding:20px;min-width:0}
#m7-master-form .m2b-body > p{color:var(--m7-muted);margin:0 0 14px}
#m7-master-form .m2b-card{background:#fff;border:1px solid #dce3ed;border-radius:12px;margin:16px 0;min-width:0;box-shadow:0 2px 6px #1e293b08}
#m7-master-form .m2b-head{background:#f1f5f9;border-radius:12px 12px 0 0;padding:14px 18px;color:#1e293b}
#m7-master-form .m2-grid,#m7-master-form .m7-fields{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,210px),1fr));gap:16px;align-items:start;padding:16px;min-width:0}
#m7-master-form .m2-grid > label,#m7-master-form .m7-fields > label,#m7-master-form .m3e-rep-row label{display:flex!important;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#334155;min-width:0}
#m7-master-form .m2-grid > label[hidden],#m7-master-form .m3e-rep-row label[hidden]{display:none!important}
#m7-master-form input:not([type=checkbox]):not([type=radio]):not([type=hidden]),#m7-master-form select,#m7-master-form textarea{display:block;width:100%;min-width:0;min-height:42px;box-sizing:border-box;border:1px solid var(--m7-border);border-radius:8px;padding:10px 12px;background:#fff;color:#0f172a;font:inherit;line-height:1.4}
#m7-master-form textarea{min-height:100px;resize:vertical}
#m7-master-form select{appearance:auto}
#m7-master-form input[readonly],#m7-master-form input:disabled,#m7-master-form select:disabled{background:#f1f5f9;color:#64748b}
#m7-master-form input:focus-visible,#m7-master-form select:focus-visible,#m7-master-form textarea:focus-visible,#m7-master-form button:focus-visible{outline:2px solid #2563eb;outline-offset:2px}
#m7-master-form input[type=checkbox],#m7-master-form input[type=radio]{appearance:auto;width:17px;height:17px;min-height:0;accent-color:#2563eb;flex-shrink:0;margin:0}
#m7-master-form button{border:1px solid #cbd5e1;border-radius:8px;padding:9px 14px;background:#fff;color:#334155;font-size:13px;font-weight:600;cursor:pointer;white-space:normal;margin:4px}
#m7-master-form button:hover:not(:disabled){border-color:#2563eb;background:#eff6ff;color:#1d4ed8}
#m7-master-form #m2b-add-person{background:#2563eb;color:#fff;border-color:#2563eb;margin:8px 0}
#m7-master-form [data-remove]{color:#b91c1c;border-color:#fecaca;background:#fff}
#m7-master-form .m3e-capacity{margin:0 16px 16px;padding:16px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px}
#m7-master-form .m3e-capacity > p{color:#64748b;margin:6px 0 12px;font-size:13px}
#m7-master-form .m3e-capacity > label{display:flex;align-items:center;gap:9px;padding:9px 12px;margin:6px 0;border:1px solid #e2e8f0;border-radius:8px;background:#fff;cursor:pointer}
#m7-master-form .m3e-rep-row{background:#fff;padding:16px}
#m7-master-form .m3e-rep-row label{margin:8px 0}
#m7-master-form dialog{background:#fff;color:#0f172a;box-sizing:border-box}
#m7-master-form dialog::backdrop{background:#0f172a88}
#m7-master-form .m2-note{color:#64748b;font-size:13px}
#m7-master-form [data-address]{border-top:1px solid #e2e8f0}
#m7-master-form .m2-grid > label:has([data-field=jalan]){grid-column:1/-1}
#m7-master-form .m2b-wide{grid-column:1/-1}
@media(max-width:640px){#m7-master-form .m2b-body{padding:12px}#m7-master-form .m2-grid,#m7-master-form .m7-fields{padding:12px;grid-template-columns:1fr}#m7-master-form > details > summary{padding:16px}#m7-master-form .m3e-capacity{margin:0 12px 12px}}
</style>

<style>
#m7-master-form .m7-business textarea{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:8px;background:white} #m7-master-form .m7-business [hidden]{display:none!important} #m7-master-form .m7-b-row{padding:12px;margin:10px 0;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc} #m7-master-form .m7-business button:not(.m2b-body button){padding:9px 14px;border-radius:8px;background:#2563eb;color:white} #m7-master-form .m7-business [data-b-remove]{background:#fff;color:#b91c1c;border:1px solid #fecaca}
</style>
<script>
(function(){const root=document.getElementById('m7-master-form');if(!root)return;const boxes=[...root.querySelectorAll('.m7-business')];if(!boxes.length)return;
const urls=[@json(route('wilayah.provinces')),@json(route('wilayah.regencies',['provinceId'=>'__ID__']))];const kbliUrl=@json(asset('data/kbli-2025.json'));
const get=async u=>{const r=await fetch(u,{headers:{Accept:'application/json'}});if(!r.ok)throw Error('HTTP '+r.status);const a=await r.json();if(!Array.isArray(a))throw Error('Data tidak valid');return a;};
const fmt=n=>n.toString().replace(/\B(?=(\d{3})+(?!\d))/g,'.');const num=e=>BigInt((e?.value||'').replace(/\D/g,'')||'0');const clean=e=>{e.value=e.value.replace(/\D/g,'').slice(0,18).replace(/\B(?=(\d{3})+(?!\d))/g,'.');};
const cap=root.querySelector('[data-b-cap]'),unit=root.querySelector('[data-b-unit]'),paid=root.querySelector('[data-b-paid]');
function calc(){const c=num(cap),u=num(unit),p=num(paid);if(cap){const b=cap.closest('.m7-business');b.querySelector('[data-b-total]').value=u&&c%u===0n?fmt(c/u):'';b.querySelector('[data-b-paid-shares]').value=u&&p%u===0n?fmt(p/u):'';b.querySelector('[data-b-percent]').value=c?String(p*10000n/c/100n)+','+String(p*10000n/c%100n).padStart(2,'0')+'%':'';b.querySelector('[data-b-status]').textContent=!c||!u?'Isi modal dan nominal saham.':c%u||p%u||p>c||p*4n<c?'Periksa kelipatan saham, modal disetor dan batas 25%.':'Perhitungan modal sesuai (uji).';}for(const b of boxes){const rows=[...b.querySelectorAll('[data-b-shares]')];if(!rows.length)continue;let total=0n;for(const e of rows){total+=num(e);e.closest('.m7-b-row').querySelector('[data-b-share-value]').value=u?fmt(num(e)*u):'';}b.querySelector('[data-b-status]').textContent='Total saham: '+fmt(total)+(u?' | Total nominal: '+fmt(total*u)+(paid&&total*u!==p?' | Belum sesuai modal disetor':''):' | Nominal per saham belum tersedia pada bagian ini.');}}
for(const b of boxes){const q=s=>b.querySelector(s),msg=q('[data-b-status]');const prov=q('[data-b-province]'),reg=q('[data-b-regency]');if(prov){let seq=0;const fill=(e,a)=>{e.replaceChildren(new Option('Pilih wilayah',''));for(const x of a)e.add(new Option(x.name,String(x.id)));};get(urls[0]).then(a=>fill(prov,a)).catch(e=>msg.textContent='Wilayah gagal dimuat: '+e.message);prov.onchange=async()=>{const n=++seq;fill(reg,[]);reg.disabled=true;msg.textContent='';if(!prov.value)return;try{const a=await get(urls[1].replace('__ID__',encodeURIComponent(prov.value)));if(n===seq){fill(reg,a);reg.disabled=false;}}catch(e){if(n===seq)msg.textContent=e.message;}};const d=q('[data-b-duration]'),y=q('[data-b-years]');d.onchange=()=>{y.disabled=d.value!=='limited';q('[data-b-years-label]').hidden=y.disabled;if(y.disabled)y.value='';};}
const add=q('[data-b-add]');if(add){add.onclick=()=>{const row=q('[data-b-template]').content.cloneNode(true);q('[data-b-rows]').append(row);calc();};add.click();}b.addEventListener('click',e=>{if(e.target.matches('[data-b-remove]')){e.target.closest('.m7-b-row').remove();calc();}});b.addEventListener('input',e=>{if(e.target.matches('[data-b-money],[data-b-cap],[data-b-unit],[data-b-paid],[data-b-shares]')){clean(e.target);calc();}});}
})();
</script>

<style>
#m7-master-form .m7-change-row{padding:12px;margin:10px 0;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc} #m7-master-form .m7-change [data-change-remove]{background:white;color:#b91c1c;border:1px solid #fecaca}
</style>
<script>
(function(){const root=document.getElementById('m7-master-form');if(!root)return;
function add(box){const t=box.querySelector('[data-change-template]');box.querySelector('[data-change-rows]').appendChild(t.content.cloneNode(true));}
root.querySelectorAll('.m7-change').forEach(box=>{if(box.querySelector('[data-change-template]'))add(box);});
root.addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;const box=b.closest('.m7-change');if(!box)return;if(b.hasAttribute('data-change-add'))add(box);if(b.hasAttribute('data-change-remove'))b.closest('.m7-change-row').remove();});
root.addEventListener('input',e=>{const el=e.target;if(!el.closest('.m7-change'))return;if(el.hasAttribute('data-change-date')){const m=/^(\d{2})-(\d{2})-(\d{4})$/.exec(el.value);let ok=!el.value;if(m){const iso=m[3]+'-'+m[2]+'-'+m[1],d=new Date(iso+'T00:00:00Z');ok=+m[3]>=1900&&!isNaN(d)&&d.toISOString().slice(0,10)===iso;}el.setCustomValidity(ok?'':'Gunakan tanggal valid dd-mm-yyyy');}if(el.hasAttribute('data-change-integer')||el.hasAttribute('data-change-money')){let v=el.value.replace(/[^0-9]/g,'').slice(0,18);el.value=el.hasAttribute('data-change-money')?v.replace(/\B(?=(\d{3})+(?!\d))/g,'.'):v;}});
})();
</script>

<style>
#m7-master-form .m7-land-card{border:1px solid #cbd5e1;border-radius:12px;background:#f8fafc;padding:16px;margin:12px 0}#m7-master-form .m7-land-head{display:flex;justify-content:space-between;align-items:center}#m7-master-form .m7-land button{border:1px solid #cbd5e1;border-radius:8px;padding:8px 14px;background:white;color:#1e293b}#m7-master-form .m7-land [data-land-add]{background:#2563eb;color:white}#m7-master-form .m7-land-head button{color:#dc2626}#m7-master-form .m7-land-note{color:#64748b}#m7-master-form .m7-land input:invalid{border-color:#dc2626}
</style>
<script>
(function(){
const root=document.getElementById('m7-master-form');if(!root)return;
const defs={"objek_tanah": ["Jenis hak|select|SHM;HGB;Hak Pakai;Hak Milik atas Satuan Rumah Susun;Tanah belum bersertipikat;Lainnya", "Nomor sertipikat", "NIB bidang tanah", "Nomor surat ukur", "Tanggal surat ukur|date", "Luas tanah (m²)|decimal", "Luas bangunan (m²)|decimal", "Nama pemegang hak", "Alamat objek|area", "Batas utara", "Batas selatan", "Batas timur", "Batas barat", "NOP", "NJOP tanah (Rp)|money", "NJOP bangunan (Rp)|money", "Keterangan bangunan dan objek|area"], "dasar_hak": ["Referensi objek (nomor sertipikat / identifikasi)", "Asal perolehan", "Jenis dokumen dasar", "Nomor dokumen", "Tanggal dokumen|date", "Penerbit dokumen", "Keterangan kepemilikan dan beban|area"], "jual_beli": ["Referensi objek", "Penjual (rujukan penghadap)", "Pembeli (rujukan penghadap)", "Harga transaksi (Rp)|money", "Cara pembayaran|select|Tunai;Bertahap;Lainnya", "Rincian pembayaran|area"], "hibah": ["Referensi objek", "Pemberi hibah (rujukan penghadap)", "Penerima hibah (rujukan penghadap)", "Hubungan para pihak", "Ketentuan hibah|area"], "pembagian_hak": ["Referensi objek", "Pemegang hak (rujukan penghadap)", "Bagian sebelum pembagian", "Bagian setelah pembagian", "Dasar dan ketentuan pembagian|area"], "hak_tanggungan": ["Referensi objek", "Pemberi hak tanggungan", "Debitur", "Kreditur", "Nomor perjanjian utang", "Tanggal perjanjian|date", "Nilai utang (Rp)|money", "Nilai tanggungan (Rp)|money", "Peringkat tanggungan", "Ketentuan|area"], "kuasa_hak_tanggungan": ["Referensi objek", "Pemberi kuasa", "Penerima kuasa", "Debitur", "Kreditur", "Nomor perjanjian utang", "Tanggal perjanjian|date", "Nilai utang (Rp)|money", "Nilai tanggungan (Rp)|money", "Ruang lingkup dan jangka waktu kuasa|area"], "tukar_menukar": ["Pihak (rujukan penghadap)", "Referensi objek yang diserahkan", "Referensi objek yang diterima", "Nilai objek (Rp)|money", "Selisih nilai (Rp)|money", "Ketentuan penyerahan|area"], "inbreng": ["Referensi objek", "Pihak yang memasukkan objek", "Nama perusahaan penerima", "Nilai penyertaan (Rp)|money", "Dasar keputusan dan ketentuan|area"], "pemberian_hak": ["Referensi objek", "Pemberi hak", "Penerima hak", "Jenis hak yang diberikan|select|HGB;Hak Pakai", "Jangka waktu", "Imbalan (Rp)|money", "Ketentuan pemberian hak|area"], "data_keluarga": ["Nama (rujukan penghadap / pihak terkait)", "Hubungan keluarga", "Tempat lahir", "Tanggal lahir|date", "Status / kedudukan", "Dokumen pendukung", "Keterangan|area"], "akad_syariah": ["Jenis akad sesuai layanan", "Pihak dan kedudukan", "Dasar akad", "Tujuan akad|area"], "objek_akad": ["Identifikasi objek", "Uraian objek|area", "Nilai objek (Rp)|money", "Keterangan penyerahan|area"], "ketentuan_akad": ["Ketentuan sesuai jenis akad|area", "Nilai / nisbah / ujrah sesuai akad", "Jangka waktu", "Mekanisme pelaksanaan|area", "Penyelesaian perselisihan|area"], "substansi_kuasa_pernyataan": ["Pemberi kuasa / pihak yang menyatakan", "Penerima kuasa (jika relevan)", "Objek / pokok pernyataan", "Ruang lingkup kuasa atau isi pernyataan|area", "Jangka waktu (jika relevan)", "Ketentuan khusus|area"]};
const urls=[@json(route('wilayah.provinces')),@json(route('wilayah.regencies',['provinceId'=>'__ID__'])),@json(route('wilayah.districts',['regencyId'=>'__ID__'])),@json(route('wilayah.villages',['districtId'=>'__ID__']))];
let provinces;
function load(url){return fetch(url,{headers:{Accept:'application/json'}}).then(r=>{if(!r.ok)throw Error('HTTP '+r.status);return r.json();}).then(a=>{if(!Array.isArray(a))throw Error('Data wilayah tidak valid');return a;});}
function field(grid,label,type,options){const l=document.createElement('label');l.textContent=label;const e=document.createElement(type==='area'?'textarea':type==='select'?'select':'input');if(type==='area'){e.rows=3;l.style.gridColumn='1/-1';}if(type==='select'){e.add(new Option('Pilih',''));for(const o of options||[])e.add(new Option(o,o));}else if(type==='date'){e.placeholder='dd-mm-yyyy';e.addEventListener('input',()=>{const m=/^(\d{2})-(\d{2})-(\d{4})$/.exec(e.value);const d=m?new Date(m[3]+'-'+m[2]+'-'+m[1]+'T00:00:00Z'):null;e.setCustomValidity(!e.value||(d&&Number.isFinite(d.getTime())&&d.getUTCDate()===+m[1]&&d.getUTCMonth()+1===+m[2]&&d.getUTCFullYear()===+m[3])?'':'Tanggal tidak valid');});}else if(type==='money'){e.inputMode='numeric';e.addEventListener('input',()=>{e.value=e.value.replace(/\D/g,'').slice(0,18).replace(/^0+(?=\d)/,'').replace(/\B(?=(\d{3})+(?!\d))/g,'.');});}else if(type==='decimal'){e.inputMode='decimal';e.placeholder='0,00';e.addEventListener('input',()=>e.setCustomValidity(!e.value||/^\d+(,\d{1,4})?$/.test(e.value)?'':'Gunakan angka dengan koma desimal'));}l.append(e);grid.append(l);return e;}
for(const box of root.querySelectorAll('[data-land-key]')){const key=box.dataset.landKey, rows=box.querySelector('[data-land-rows]'),add=box.querySelector('[data-land-add]'),status=box.querySelector('[data-land-status]');if(!defs[key])continue;let serial=0;
function append(){if(rows.children.length>=100){status.textContent='Maksimal 100 baris.';return;}const card=document.createElement('div');card.className='m7-land-card';const head=document.createElement('div');head.className='m7-land-head';const title=document.createElement('strong');title.textContent='Data '+(++serial);const del=document.createElement('button');del.type='button';del.textContent='Hapus';del.onclick=()=>{card.remove();status.textContent='';};head.append(title,del);const grid=document.createElement('div');grid.className='m7-fields';card.append(head,grid);rows.append(card);
for(const spec of defs[key]){const [label,type,opts]=spec.split('|');field(grid,label,type,opts?opts.split(';'):[]);}
if(key==='objek_tanah'){const selects=['Provinsi','Kabupaten / Kota','Kecamatan','Desa / Kelurahan'].map(n=>field(grid,n,'select'));const note=document.createElement('p');note.setAttribute('role','status');card.append(note);let seq=0;async function fill(i){const token=++seq;for(let j=i;j<4;j++){selects[j].replaceChildren(new Option('Pilih wilayah',''));selects[j].disabled=true;}note.textContent='';if(i&&!selects[i-1].value)return;try{const a=await(i?load(urls[i].replace('__ID__',encodeURIComponent(selects[i-1].value))):(provinces||(provinces=load(urls[0]).catch(e=>{provinces=null;throw e;}))));if(token!==seq||!card.isConnected)return;for(const x of a)selects[i].add(new Option(x.name,String(x.id)));selects[i].disabled=false;}catch(e){if(token===seq)note.textContent='Wilayah gagal dimuat: '+e.message;}}selects.forEach((e,i)=>{if(i<3)e.onchange=()=>fill(i+1);});const retry=document.createElement('button');retry.type='button';retry.textContent='Muat ulang wilayah';retry.onclick=()=>fill(0);card.append(retry);fill(0);}
}add.onclick=append;append();}
})();
</script>

<script>
(function(){
const root=document.getElementById('m7-master-form');if(!root)return;
const persons=root.querySelector('#m2b-persons');const boxes=[...root.querySelectorAll('.m7-business')];if(!persons||!boxes.length)return;
const number=e=>BigInt((e?.value||'').replace(/\D/g,'')||'0');
const fmt=n=>n.toString().replace(/\B(?=(\d{3})+(?!\d))/g,'.');
function refresh(){
 const people=[...persons.children].map((p,i)=>({id:p.dataset.personId,name:p.querySelector('[data-field="nama"]')?.value.trim(),label:'Penghadap '+(i+1)})).filter(p=>p.id&&p.name);
 for(const box of boxes){
  const rows=[...box.querySelectorAll('[data-b-rows] > .m7-b-row')];
  for(const row of rows){
   const name=row.querySelector('[data-b-name]');if(!name)continue;
   let pick=row.querySelector('[data-d1-ref]');
   if(!pick){const label=document.createElement('label');label.textContent='Referensi nama (opsional)';pick=document.createElement('select');pick.dataset.d1Ref='1';label.append(pick);name.closest('label').before(label);pick.onchange=()=>{const p=[...persons.children].find(x=>x.dataset.personId===pick.value);if(p){name.value=p.querySelector('[data-field="nama"]').value;name.readOnly=true;}else{name.readOnly=false;}refresh();};}
   const old=pick.value;pick.replaceChildren(new Option('Input manual',''));for(const p of people)pick.add(new Option(p.label+' — '+p.name,p.id));
   if(old&&people.some(p=>p.id===old)){pick.value=old;name.value=people.find(p=>p.id===old).name;name.readOnly=true;}else{pick.value='';name.readOnly=false;}
  }
  let status=box.querySelector('[data-d1-check]');if(!rows.length){if(status)status.textContent='';continue;}if(!status){status=document.createElement('p');status.dataset.d1Check='1';status.setAttribute('role','status');box.append(status);}
  const issues=[];if(rows.some(r=>!r.querySelector('[data-b-name]')?.value.trim()))issues.push('Lengkapi nama setiap baris.');
  const shares=rows.map(r=>r.querySelector('[data-b-shares]')).filter(Boolean);if(shares.length){const total=shares.reduce((a,e)=>a+number(e),0n);if(shares.some(e=>number(e)===0n))issues.push('Jumlah saham harus positif.');const unit=root.querySelector('[data-b-unit]'),paid=root.querySelector('[data-b-paid]');if(unit&&paid&&number(unit)>0n&&total*number(unit)!==number(paid))issues.push('Total nominal saham belum sesuai modal disetor.');for(const e of shares){const out=e.closest('.m7-b-row').querySelector('[data-d1-percent]');if(out)out.value=total?String(number(e)*10000n/total/100n)+','+String(number(e)*10000n/total%100n).padStart(2,'0')+'%':'';}}
  const contributions=rows.map(r=>r.querySelector('[data-b-money]')).filter(Boolean);if(contributions.length)issues.push('Total penyertaan / simpanan (Rp): '+fmt(contributions.reduce((a,e)=>a+number(e),0n)));
  if(box.dataset.type==='pt'&&box.dataset.business==='direksi_komisaris'){const roles=rows.map(r=>r.querySelector('[data-b-role]')?.value||'');for(const [pattern,chief] of [[/Direktur/,'Direktur Utama'],[/Komisaris/,'Komisaris Utama']])if(roles.filter(x=>pattern.test(x)).length>1&&!roles.includes(chief))issues.push('Periksa penetapan '+chief+' sesuai standar kantor.');}
  status.textContent=issues.join(' | ')||'Pemeriksaan dasar pengisian: sesuai (bukan validasi hukum).';
 }
}
root.addEventListener('input',refresh);root.addEventListener('change',refresh);const observer=new MutationObserver(refresh);observer.observe(persons,{childList:true});for(const b of boxes){const rows=b.querySelector('[data-b-rows]');if(rows)observer.observe(rows,{childList:true});}refresh();
})();

</script>

<style>
#m7-master-form .m7-global-toolbar{display:flex;align-items:center;flex-wrap:wrap;gap:8px;padding:12px 0}#m7-master-form .m7-global-toolbar strong{flex:1 1 auto}#m7-master-form .m2r-table{overflow-x:auto}#m7-master-form .m2r-table table{width:100%;border-collapse:collapse;table-layout:fixed}#m7-master-form .m2r-table th,#m7-master-form .m2r-table td{padding:12px;border:1px solid #dce5ef;vertical-align:top;overflow-wrap:anywhere;text-align:left}#m7-master-form .m2r-table th{background:#edf2f7}#m7-master-form #m2b-search-kbli{width:100%;padding:10px;border:1px solid #b8c7d9;border-radius:8px}
</style>
<script>
(function(){const root=document.getElementById('m7-master-form');if(!root)return;root.querySelectorAll('[data-m7-toggle]').forEach(b=>b.addEventListener('click',()=>{for(const d of root.children)if(d.tagName==='DETAILS')d.open=b.dataset.m7Toggle==='open';}));})();
</script>
<script>
(function(){const root=document.getElementById('m7-master-form');if(!root)return;const q=s=>root.querySelector(s);if(!q('#m2b-kbli-dialog'))return;
async function load(url){const r=await fetch(url,{headers:{Accept:'application/json'}});if(!r.ok)throw Error('HTTP '+r.status);const a=await r.json();if(!Array.isArray(a))throw Error('Data tidak valid');return a;}
@include('layanan.components.akta-shared.kbli-engine-js')
})();
</script>

<script>
(function(){
'use strict';
const root=document.getElementById('m7-master-form');
if(!root)return;
const contract=JSON.parse(root.getAttribute('data-m7-draft-contract'));
const keys=Object.keys(contract.section_keys);
const nodes=Array.from(root.children).filter(n=>n.matches('details[data-m7-section-key]'));
const sections=new Map(nodes.map(n=>[n.dataset.m7SectionKey,n]));
if(contract.persistence_enabled!==false || contract.layanan_id===92 || nodes.length!==keys.length || sections.size!==keys.length || keys.some(k=>!sections.has(k)))throw new Error('Invalid Universal draft contract');
const adapters=new Map();
const api=Object.freeze({
 contract:()=>JSON.parse(JSON.stringify(contract)),
 register(key,adapter){if(!sections.has(key)||adapters.has(key)||!adapter||typeof adapter.collect!=='function')throw new Error('Invalid section adapter: '+key);adapters.set(key,adapter);},
 status:()=>({registered:keys.filter(k=>adapters.has(k)),missing:keys.filter(k=>!adapters.has(k)),persistence_enabled:false}),
 collect(){const missing=keys.filter(k=>!adapters.has(k));if(missing.length)throw new Error('Missing adapters: '+missing.join(', '));return Object.fromEntries(keys.map(k=>{const value=adapters.get(k).collect(sections.get(k));if(!Array.isArray(value)&&(!value||Object.getPrototypeOf(value)!==Object.prototype))throw new Error('Invalid section payload: '+k);return [k,value];}));}
});
Object.defineProperty(root,'m7DraftBridge',{value:api,writable:false,configurable:false});
})();
</script>

<script>
// M7-R1B-2D-1B
(function(){
'use strict';
const root=document.getElementById('m7-master-form');
if(!root)return;
const bridge=root.m7DraftBridge;
if(!bridge)throw Error('Draft bridge unavailable');
const contract=bridge.contract();
function value(section,selector){
 const nodes=section.querySelectorAll(selector);
 if(nodes.length!==1)throw Error('Missing or ambiguous field: '+selector);
 return nodes[0].value;
}
const adapters={
 informasi_order:{collect(){return {mode:'master',order_id:null};}},
 kepala_akta:{collect(s){return {judul:value(s,'.m7-head-fields input[readonly]:not([id])'),nomor:value(s,'#m7-nomor'),tanggal:value(s,'#m7-date'),hari:value(s,'#m7-day'),pukul:value(s,'#m7-pukul'),zona_waktu:value(s,'#m7-zona')};}},
 identitas_pejabat:{collect(s){
 const fields=Array.from(s.querySelectorAll('.m7-fields > label > input[readonly]'));
 const ppat=contract.section_keys.identitas_pejabat==='ppat';
 if(fields.length!==(ppat?5:3))throw Error('Officer field contract mismatch');
 const data={nama:fields[0].value,kedudukan:fields[1].value,wilayah_jabatan:fields[2].value};
 if(ppat){data.nomor_sk=fields[3].value;data.tanggal_sk=fields[4].value;}
 return data;
 }}
};
for(const [key,adapter] of Object.entries(adapters))bridge.register(key,adapter);
})();
</script>

<script>
// M7-R1B-2D-1C
(function(){
'use strict';
const root=document.getElementById('m7-master-form');
if(!root)return;
const bridge=root.m7DraftBridge;
if(!bridge)throw Error('Draft bridge unavailable');
const scalar=['sapaan','warga','nama','gelar','lahir','tanggal','pekerjaan','nik','paspor','sementara','jalan','rt','rw'];
const regions=['provinsi','kabupaten','kecamatan','desa'];
bridge.register('penghadap',{collect(section){
 const lists=section.querySelectorAll('#m2b-persons');
 if(lists.length!==1)throw Error('Person container mismatch');
 if(typeof root.m3eReadCapacities!=='function'||typeof root.m3eReadRepresentations!=='function')throw Error('Person readers unavailable');
 const rows=Array.from(lists[0].children);
 const ids=rows.map(r=>r.dataset.personId);
 if(ids.some(id=>!id||!/^\d+$/.test(id))||new Set(ids).size!==ids.length)throw Error('Person identity mismatch');
 function index(items,key){
  if(!Array.isArray(items)||items.length!==ids.length)throw Error('Person reader count mismatch');
  const map=new Map();
  for(const item of items){if(!ids.includes(item.penghadap_id)||map.has(item.penghadap_id)||!Array.isArray(item[key]))throw Error('Person reader identity mismatch');map.set(item.penghadap_id,item[key]);}
  return map;
 }
 const caps=index(root.m3eReadCapacities(),'kapasitas');
 const reps=index(root.m3eReadRepresentations(),'pihak');
 return rows.map(r=>{
  if(!r.matches('article.m2b-card'))throw Error('Unexpected person row');
  const data={id:r.dataset.personId,klien_id:r.dataset.klienId||null};
  for(const k of [...scalar,...regions]){
   const fields=r.querySelectorAll('[data-field="'+k+'"]');
   if(fields.length!==1)throw Error('Person field mismatch: '+k);
   const f=fields[0];
   data[k]=regions.includes(k)?{id:f.value,nama:f.value?(f.selectedOptions[0]?.textContent||''):''}:f.value;
  }
  data.kapasitas=structuredClone(caps.get(data.id));
  data.pihak_diwakili=structuredClone(reps.get(data.id));
  return data;
 });
}});
})();
</script>

<script>
// M7-R1B-2D-1D
(function(){
'use strict';
const root=document.getElementById('m7-master-form');
if(!root)return;
const bridge=root.m7DraftBridge;
if(!bridge)throw Error('Draft bridge unavailable');
function value(node,selector){
 const fields=node.querySelectorAll(selector);
 if(fields.length!==1||typeof fields[0].value!=='string')throw Error('Field mismatch: '+selector);
 return fields[0].value;
}
const fields=['nama','tempat_lahir','tanggal_lahir','kewarganegaraan','pekerjaan','nik','provinsi','kabupaten','kecamatan','desa','jalan','rt','rw'];
bridge.register('saksi',{collect(section){
 const rows=Array.from(section.querySelectorAll('[data-witness]'));
 if(rows.length!==2||new Set(rows.map(r=>r.dataset.witness)).size!==2)throw Error('Witness count mismatch');
 return ['1','2'].map(id=>{
  const row=rows.find(r=>r.dataset.witness===id);
  if(!row)throw Error('Witness identity mismatch');
  const data={karyawan_id:value(row,'.m2e-select')||null,sapaan:value(row,'.m2e-sapaan')};
  for(const key of fields)data[key]=value(row,'[data-witness-field="'+key+'"]');
  return data;
 });
}});
bridge.register('penutup',{collect(section){
 return {tempat:value(section,'#m2e-place'),pembacaan:value(section,'#m2e-reading'),catatan_tanda_tangan:value(section,'#m2e-signing'),renvoi:value(section,'#m2e-renvoi')};
}});
})();
</script>

<script>
// M7-R1B-2D-1E
(function(){
'use strict';
const root=document.getElementById('m7-master-form');if(!root)return;
const bridge=root.m7DraftBridge;if(!bridge)throw Error('Draft bridge unavailable');
const keys=['identitas_entitas','kegiatan_usaha','tujuan_kegiatan','permodalan','kekayaan_penyertaan','pemegang_saham','susunan_saham','pendiri_anggota_sekutu','direksi_komisaris','organ_entitas'];
function field(n,s){const a=n.querySelectorAll(s);if(a.length!==1||typeof a[0].value!=='string')throw Error('Business field mismatch: '+s);return a[0];}
const val=(n,s)=>field(n,s).value;
function region(n,s){const e=field(n,s);return {id:e.value||null,nama:e.value?e.selectedOptions[0].textContent:''};}
function money(n,s){const v=val(n,s);if(v&&!/^\d+(?:\.\d{3})*$/.test(v))throw Error('Invalid numeric format: '+s);return v.replace(/\./g,'');}
function collect(section,key){
 const boxes=section.querySelectorAll('.m7-business');if(boxes.length!==1)throw Error('Business container mismatch');const b=boxes[0],type=b.dataset.type;
 if(b.dataset.business!==key||!['pt','yayasan','perkumpulan','koperasi','cv','firma','perdata'].includes(type))throw Error('Business identity mismatch');
 switch(key){
 case 'identitas_entitas':return {nama:val(b,'.m7-fields input[type="text"]'),provinsi:region(b,'[data-b-province]'),kabupaten:region(b,'[data-b-regency]'),jangka_waktu:val(b,'[data-b-duration]'),tahun:val(b,'[data-b-years]')};
 case 'kegiatan_usaha':case 'tujuan_kegiatan':{
  if(['yayasan','perkumpulan'].includes(type))return {tujuan_kegiatan:val(b,'textarea')};
  const body=b.querySelector('#m2b-kblis');if(!body)throw Error('KBLI table missing');
  const seen=new Set(),kbli=[];for(const row of body.rows){const c=row.cells;if(c.length===1&&c[0].colSpan===4)continue;if(c.length!==4)throw Error('KBLI row mismatch');const kode=c[0].textContent.trim();if(!/^\d{5}$/.test(kode)||seen.has(kode))throw Error('Invalid or duplicate KBLI');seen.add(kode);kbli.push({kode,judul:c[1].textContent,uraian:c[2].textContent});}return {kbli};}
 case 'permodalan':return {modal_dasar:money(b,'[data-b-cap]'),nominal_per_saham:money(b,'[data-b-unit]'),modal_disetor:money(b,'[data-b-paid]'),jumlah_saham_dasar:money(b,'[data-b-total]'),jumlah_saham_disetor:money(b,'[data-b-paid-shares]'),persentase_disetor:val(b,'[data-b-percent]')};
 case 'kekayaan_penyertaan':return {nominal:money(b,'[data-b-money]'),rincian:val(b,'textarea')};
 default:return Array.from(b.querySelectorAll('[data-b-rows] > .m7-b-row')).map(r=>{
  const data={nama:val(r,'[data-b-name]'),peran:val(r,'[data-b-role]'),person_id:val(r,'[data-d1-ref]')||null};
  if(['pemegang_saham','susunan_saham'].includes(key)){data.jumlah_saham=money(r,'[data-b-shares]');data.nominal=money(r,'[data-b-share-value]');data.persentase=val(r,'[data-d1-percent]');}
  else if(key==='pendiri_anggota_sekutu'&&['cv','firma','perdata','koperasi'].includes(type))data.penyertaan=money(r,'[data-b-money]');return data;
 });
 }
}
const contract=bridge.contract();for(const key of keys)if(Object.prototype.hasOwnProperty.call(contract.section_keys,key))bridge.register(key,{collect:section=>collect(section,key)});
})();
</script>

<script>
// M7-R1B-2D-1F
(function(){
'use strict';
const root=document.getElementById('m7-master-form');if(!root)return;
const bridge=root.m7DraftBridge;if(!bridge)throw Error('Draft bridge unavailable');
const land={"objek_tanah": ["Jenis hak|select|SHM;HGB;Hak Pakai;Hak Milik atas Satuan Rumah Susun;Tanah belum bersertipikat;Lainnya", "Nomor sertipikat", "NIB bidang tanah", "Nomor surat ukur", "Tanggal surat ukur|date", "Luas tanah (m²)|decimal", "Luas bangunan (m²)|decimal", "Nama pemegang hak", "Alamat objek|area", "Batas utara", "Batas selatan", "Batas timur", "Batas barat", "NOP", "NJOP tanah (Rp)|money", "NJOP bangunan (Rp)|money", "Keterangan bangunan dan objek|area"], "dasar_hak": ["Referensi objek (nomor sertipikat / identifikasi)", "Asal perolehan", "Jenis dokumen dasar", "Nomor dokumen", "Tanggal dokumen|date", "Penerbit dokumen", "Keterangan kepemilikan dan beban|area"], "jual_beli": ["Referensi objek", "Penjual (rujukan penghadap)", "Pembeli (rujukan penghadap)", "Harga transaksi (Rp)|money", "Cara pembayaran|select|Tunai;Bertahap;Lainnya", "Rincian pembayaran|area"], "hibah": ["Referensi objek", "Pemberi hibah (rujukan penghadap)", "Penerima hibah (rujukan penghadap)", "Hubungan para pihak", "Ketentuan hibah|area"], "pembagian_hak": ["Referensi objek", "Pemegang hak (rujukan penghadap)", "Bagian sebelum pembagian", "Bagian setelah pembagian", "Dasar dan ketentuan pembagian|area"], "hak_tanggungan": ["Referensi objek", "Pemberi hak tanggungan", "Debitur", "Kreditur", "Nomor perjanjian utang", "Tanggal perjanjian|date", "Nilai utang (Rp)|money", "Nilai tanggungan (Rp)|money", "Peringkat tanggungan", "Ketentuan|area"], "kuasa_hak_tanggungan": ["Referensi objek", "Pemberi kuasa", "Penerima kuasa", "Debitur", "Kreditur", "Nomor perjanjian utang", "Tanggal perjanjian|date", "Nilai utang (Rp)|money", "Nilai tanggungan (Rp)|money", "Ruang lingkup dan jangka waktu kuasa|area"], "tukar_menukar": ["Pihak (rujukan penghadap)", "Referensi objek yang diserahkan", "Referensi objek yang diterima", "Nilai objek (Rp)|money", "Selisih nilai (Rp)|money", "Ketentuan penyerahan|area"], "inbreng": ["Referensi objek", "Pihak yang memasukkan objek", "Nama perusahaan penerima", "Nilai penyertaan (Rp)|money", "Dasar keputusan dan ketentuan|area"], "pemberian_hak": ["Referensi objek", "Pemberi hak", "Penerima hak", "Jenis hak yang diberikan|select|HGB;Hak Pakai", "Jangka waktu", "Imbalan (Rp)|money", "Ketentuan pemberian hak|area"], "data_keluarga": ["Nama (rujukan penghadap / pihak terkait)", "Hubungan keluarga", "Tempat lahir", "Tanggal lahir|date", "Status / kedudukan", "Dokumen pendukung", "Keterangan|area"], "akad_syariah": ["Jenis akad sesuai layanan", "Pihak dan kedudukan", "Dasar akad", "Tujuan akad|area"], "objek_akad": ["Identifikasi objek", "Uraian objek|area", "Nilai objek (Rp)|money", "Keterangan penyerahan|area"], "ketentuan_akad": ["Ketentuan sesuai jenis akad|area", "Nilai / nisbah / ujrah sesuai akad", "Jangka waktu", "Mekanisme pelaksanaan|area", "Penyelesaian perselisihan|area"], "substansi_kuasa_pernyataan": ["Pemberi kuasa / pihak yang menyatakan", "Penerima kuasa (jika relevan)", "Objek / pokok pernyataan", "Ruang lingkup kuasa atau isi pernyataan|area", "Jangka waktu (jika relevan)", "Ketentuan khusus|area"]};
const change={"akta_sebelumnya": ["Judul / jenis akta", "Nomor akta", "Tanggal akta", "Nama Notaris / pejabat", "Kedudukan", "Nomor SK / penerimaan pemberitahuan (jika ada)", "Tanggal SK / penerimaan (jika ada)"], "dasar_keputusan": ["Jenis dasar keputusan", "Nomor / referensi dokumen", "Tanggal keputusan", "Pihak / organ yang mengambil keputusan", "Dasar kewenangan dan keterangan"], "materi_perubahan": ["Pasal / materi yang diubah", "Data atau redaksi sebelumnya", "Data atau redaksi setelah perubahan", "Tanggal berlaku (jika ada)"], "hasil_rapat": ["Jenis rapat", "Tanggal rapat", "Tempat rapat", "Pimpinan rapat", "Agenda", "Hasil keputusan", "Keterangan kuorum / persetujuan"], "pembubaran": ["Alasan / dasar pembubaran", "Tanggal efektif (jika ada)", "Nama likuidator (jika ada)", "Kewenangan dan penyelesaian kewajiban"], "penggabungan": ["Nama badan yang menggabungkan diri", "Nama badan penerima penggabungan", "Tanggal efektif (jika ada)", "Dasar dan ketentuan penggabungan"], "transaksi_saham": ["Nama pihak yang mengalihkan", "Nama pihak penerima", "Jenis pengalihan", "Jumlah saham", "Nilai transaksi (Rp), jika ada", "Ketentuan pengalihan"]};
const agreement=['Pokok / tujuan akta','Uraian substansi / objek','Ketentuan / catatan tambahan'];
const extra=['Mata uang','Nilai transaksi (dalam mata uang terpilih)','Mekanisme pembayaran','Jadwal dan syarat pembayaran','Tanggal mulai','Tanggal berakhir','Jangka waktu / perpanjangan','Jaminan','Wanprestasi dan akibatnya','Penyelesaian perselisihan','Pengakhiran'];
function one(n,s){const a=n.querySelectorAll(s);if(a.length!==1)throw Error('Section structure mismatch: '+s);return a[0];}
function read(labels,expected){
 if(labels.length!==expected.length)throw Error('Field count mismatch');
 return Object.fromEntries(expected.map((name,i)=>{const l=labels[i],e=one(l,'input,select,textarea');const text=Array.from(l.childNodes).filter(n=>n.nodeType===3).map(n=>n.textContent).join('').trim();if(text!==name)throw Error('Field label mismatch: '+name);return [name,e.value];}));
}
const keys=bridge.contract().section_keys;
for(const key of Object.keys(land))if(Object.prototype.hasOwnProperty.call(keys,key))bridge.register(key,{collect(section){
 const b=one(section,'[data-land-key]');if(b.dataset.landKey!==key)throw Error('Land key mismatch');
 const names=land[key].map(s=>s.split('|')[0]);const regions=['Provinsi','Kabupaten / Kota','Kecamatan','Desa / Kelurahan'];if(key==='objek_tanah')names.push(...regions);
 return Array.from(one(b,'[data-land-rows]').children).map(row=>{if(!row.matches('.m7-land-card'))throw Error('Land row mismatch');const labels=Array.from(one(row,'.m7-fields').querySelectorAll('label'));const data=read(labels,names);if(key==='objek_tanah')for(const name of regions){const e=one(labels[names.indexOf(name)],'select');data[name]={id:e.value||null,nama:e.value?e.selectedOptions[0].textContent:''};}return data;});
}});
for(const key of Object.keys(change))if(Object.prototype.hasOwnProperty.call(keys,key))bridge.register(key,{collect(section){const b=one(section,'[data-change]');if(b.dataset.change!==key)throw Error('Change key mismatch');const rows=b.querySelector('[data-change-rows]');const items=rows?Array.from(rows.children):[one(b,'.m7-change-row')];return items.map(row=>{if(!row.matches('.m7-change-row'))throw Error('Change row mismatch');return read(Array.from(row.querySelectorAll('label')),change[key]);});}});
if(Object.prototype.hasOwnProperty.call(keys,'substansi_akta'))bridge.register('substansi_akta',{collect(section){const b=one(section,'[data-agreement]');const rows=b.querySelector('[data-agreement-rows]');const labels=Array.from(b.querySelectorAll('label')).filter(l=>!l.closest('[data-agreement-rows]'));const names=rows?[...agreement.slice(0,2),...extra,agreement[2]]:agreement;return {fields:read(labels,names),para_pihak:rows?Array.from(rows.children).map(row=>read(Array.from(row.querySelectorAll('label')),['Nama pihak (sesuai penghadap)','Kedudukan / peran','Hak','Kewajiban'])):[]};}});
})();
</script>

<script>
// M7-R1B-2D-1G
(function(){
'use strict';
const root=document.getElementById('m7-master-form');if(!root)return;
const bridge=root.m7DraftBridge;if(!bridge)throw Error('Draft bridge unavailable');
const c=bridge.contract();
const map=c.section_keys;
function exact(obj,keys){if(!obj||Object.getPrototypeOf(obj)!==Object.prototype||Object.keys(obj).length!==keys.length||keys.some(k=>!Object.prototype.hasOwnProperty.call(obj,k)))throw Error('Draft section mismatch');}
function valid(v){return Array.isArray(v)||(v&&Object.getPrototypeOf(v)===Object.prototype);}
function encode(sections){exact(sections,Object.keys(map));return {layanan_id:c.layanan_id,schema_version:c.schema_version,data_formulir:Object.fromEntries(Object.entries(map).map(([k,t])=>{if(!valid(sections[k]))throw Error('Invalid section');return [t,structuredClone(sections[k])];}))};}
function decode(payload){if(!payload||payload.layanan_id!==c.layanan_id||payload.schema_version!==c.schema_version)throw Error('Draft identity mismatch');exact(payload.data_formulir,Object.values(map));return Object.fromEntries(Object.entries(map).map(([k,t])=>{if(!valid(payload.data_formulir[t]))throw Error('Invalid section');return [k,structuredClone(payload.data_formulir[t])];}));}
Object.defineProperty(root,'m7DraftCodec',{value:Object.freeze({collectPayload:()=>encode(bridge.collect()),decodePayload:decode,status:()=>bridge.status()}),writable:false,configurable:false});
})();
</script>

<script>
// M7-R1B-2D-1G-2
(function(){
'use strict';
const root=document.getElementById('m7-master-form');if(!root)return;
const codec=root.m7DraftCodec;if(!codec)throw Error('Codec unavailable');
const one=(s,q)=>{const a=s.querySelectorAll(q);if(a.length!==1)throw Error('Field mismatch: '+q);return a[0];};
const section=k=>one(root,'details[data-m7-section-key="'+k+'"]');
const equal=(a,b)=>JSON.stringify(a)===JSON.stringify(b);
function set(f,v){if(typeof v!=='string')throw Error('Invalid field value');if(f.tagName==='SELECT'&&!Array.from(f.options).some(o=>o.value===v))throw Error('Option unavailable');if(f._flatpickr){if(v)f._flatpickr.setDate(v,false,'d-m-Y');else f._flatpickr.clear(false);}else f.value=v;f.dispatchEvent(new Event('input',{bubbles:true}));f.dispatchEvent(new Event('change',{bubbles:true}));if(f.value!==v)throw Error('Field restoration mismatch');}
const sleep=()=>new Promise(r=>setTimeout(r,100));
async function region(f,v){if(!v||typeof v.id!=='string')throw Error('Invalid region');if(v.id){for(let i=0;i<150;i++){if(!f.disabled&&Array.from(f.options).some(o=>o.value===v.id)){set(f,v.id);return;}await sleep();}throw Error('Region unavailable');}set(f,'');}
let busy=false;
async function restore(payload){if(busy)throw Error('Restoration busy');busy=true;try{
const d=codec.decodePayload(payload), before=codec.decodePayload(codec.collectPayload());
for(const k of ['informasi_order','identitas_pejabat'])if(!equal(d[k],before[k]))throw Error('Current master identity differs: '+k);
const h=section('kepala_akta');if(d.kepala_akta.judul!==before.kepala_akta.judul)throw Error('Title mismatch');
const p=section('penghadap'), list=one(p,'#m2b-persons'), people=d.penghadap;
if(!Array.isArray(people)||!people.length||people.some(x=>typeof x.id!=='string'||!/^\d+$/.test(x.id)||!Array.isArray(x.kapasitas)||!Array.isArray(x.pihak_diwakili))||new Set(people.map(x=>x.id)).size!==people.length)throw Error('Invalid person data');
if(typeof root.m3eRestoreRepresentations!=='function')throw Error('Representation restore unavailable');
if(!Array.isArray(d.saksi)||d.saksi.length!==2)throw Error('Invalid witnesses');
for(const [k,q] of Object.entries({nomor:'#m7-nomor',tanggal:'#m7-date',pukul:'#m7-pukul',zona_waktu:'#m7-zona'}))set(one(h,q),d.kepala_akta[k]);
while(list.children.length>1)one(list.lastElementChild,'[data-remove]').click();
while(list.children.length<people.length)one(p,'#m2b-add-person').click();
await sleep();
for(let i=0;i<people.length;i++){const x=people[i],r=list.children[i];r.dataset.personId=x.id;const f=k=>one(r,'[data-field="'+k+'"]');for(const k of ['sapaan','warga','nama','gelar','lahir','tanggal','pekerjaan','nik','paspor','sementara','jalan','rt','rw'])set(f(k),x[k]);for(const k of ['provinsi','kabupaten','kecamatan','desa'])await region(f(k),x[k]);if(x.klien_id)r.dataset.klienId=x.klien_id;else delete r.dataset.klienId;one(r,'[data-client-picker] span').textContent=x.klien_id?'Referensi Klien tersimpan (dapat disesuaikan)':'Input manual';for(const old of r.querySelectorAll('.m3e-rep-row'))old.remove();root.m3eRestoreRepresentations(r,x);}
const w=section('saksi');for(let i=0;i<2;i++){const r=one(w,'[data-witness="'+(i+1)+'"]');set(one(r,'.m2e-select'),'');}for(let i=0;i<2;i++){const r=one(w,'[data-witness="'+(i+1)+'"]');set(one(r,'.m2e-select'),d.saksi[i].karyawan_id||'');set(one(r,'.m2e-sapaan'),d.saksi[i].sapaan);}
const c=section('penutup');for(const [k,q] of Object.entries({tempat:'#m2e-place',pembacaan:'#m2e-reading',catatan_tanda_tangan:'#m2e-signing',renvoi:'#m2e-renvoi'}))set(one(c,q),d.penutup[k]);
const after=codec.decodePayload(codec.collectPayload());for(const k of ['informasi_order','kepala_akta','identitas_pejabat','penghadap','saksi','penutup'])if(!equal(d[k],after[k]))throw Error('Common section roundtrip mismatch: '+k);return {verified:true,persistence_enabled:false};
}finally{busy=false;}}
Object.defineProperty(root,'m7RestoreCommon',{value:restore,writable:false,configurable:false});
})();
</script>

<script>
// M7-R1B-2D-1G-3
(function(){
'use strict';
const root=document.getElementById('m7-master-form');if(!root)return;
const codec=root.m7DraftCodec;if(!codec||!root.m7RestoreCommon)throw Error('Restoration prerequisites missing');
const common=new Set(['informasi_order','kepala_akta','identitas_pejabat','penghadap','saksi','penutup']);
const one=(n,q)=>{const a=n.querySelectorAll(q);if(a.length!==1)throw Error('Field mismatch: '+q);return a[0];};
const sleep=()=>new Promise(r=>setTimeout(r,100));
const equal=(a,b)=>JSON.stringify(a)===JSON.stringify(b);
function set(f,v){if(typeof v!=='string'||f.readOnly)throw Error('Invalid editable field');if(f.tagName==='SELECT'&&!Array.from(f.options).some(o=>o.value===v))throw Error('Option unavailable');if(f._flatpickr){if(v)f._flatpickr.setDate(v,false,'d-m-Y');else f._flatpickr.clear(false);}else f.value=v;f.dispatchEvent(new Event('input',{bubbles:true}));f.dispatchEvent(new Event('change',{bubbles:true}));}
async function region(f,v){if(!v||!(v.id===null||typeof v.id==='string'))throw Error('Invalid region');if(v.id){for(let i=0;i<150;i++){if(!f.disabled&&Array.from(f.options).some(o=>o.value===v.id)){set(f,v.id);return;}await sleep();}throw Error('Region unavailable');}set(f,'');}
function money(f,v){if(typeof v!=='string'||!/^\d*$/.test(v))throw Error('Invalid numeric value');set(f,v);}
async function resize(box,rows,items,add,remove){if(!Array.isArray(items)||items.length>100)throw Error('Invalid row count');while(rows.children.length>items.length){const n=rows.children.length;one(rows.lastElementChild,remove).click();if(rows.children.length!==n-1)throw Error('Row removal failed');}while(rows.children.length<items.length){const n=rows.children.length;one(box,add).click();if(rows.children.length!==n+1)throw Error('Row addition failed');}await sleep();return Array.from(rows.children);}
async function labels(ls,data){if(!data||Object.keys(data).length!==ls.length)throw Error('Field count mismatch');for(const l of ls){const k=Array.from(l.childNodes).filter(n=>n.nodeType===3).map(n=>n.textContent).join('').trim();if(!Object.prototype.hasOwnProperty.call(data,k))throw Error('Field key mismatch: '+k);const f=one(l,'input,select,textarea');if(data[k]&&typeof data[k]==='object')await region(f,data[k]);else set(f,data[k]);}}
async function business(b,k,d){const f=q=>one(b,q);switch(k){case 'identitas_entitas':set(f('.m7-fields input[type="text"]'),d.nama);await region(f('[data-b-province]'),d.provinsi);await region(f('[data-b-regency]'),d.kabupaten);set(f('[data-b-duration]'),d.jangka_waktu);set(f('[data-b-years]'),d.tahun);break;
case 'kegiatan_usaha':case 'tujuan_kegiatan':if(['yayasan','perkumpulan'].includes(b.dataset.type))set(f('textarea'),d.tujuan_kegiatan);else{if(!Array.isArray(d.kbli)||typeof root.m3RestoreKbli!=='function')throw Error('KBLI restore unavailable');await root.m3RestoreKbli(d.kbli);}break;
case 'permodalan':for(const [key,q] of Object.entries({modal_dasar:'[data-b-cap]',nominal_per_saham:'[data-b-unit]',modal_disetor:'[data-b-paid]'}))money(f(q),d[key]);break;
case 'kekayaan_penyertaan':money(f('[data-b-money]'),d.nominal);set(f('textarea'),d.rincian);break;
default:{const rows=await resize(b,f('[data-b-rows]'),d,'[data-b-add]','[data-b-remove]');for(let i=0;i<rows.length;i++){const r=rows[i],x=d[i],g=q=>one(r,q);set(g('[data-d1-ref]'),x.person_id||'');if(!x.person_id)set(g('[data-b-name]'),x.nama);set(g('[data-b-role]'),x.peran);if(Object.prototype.hasOwnProperty.call(x,'jumlah_saham'))money(g('[data-b-shares]'),x.jumlah_saham);if(Object.prototype.hasOwnProperty.call(x,'penyertaan'))money(g('[data-b-money]'),x.penyertaan);}}}}
let busy=false;
async function restore(payload){if(busy)throw Error('Restoration busy');busy=true;try{const data=codec.decodePayload(payload);const keys=Object.keys(data).filter(k=>!common.has(k));if(keys.includes('permodalan')){keys.splice(keys.indexOf('permodalan'),1);keys.unshift('permodalan');}for(const k of keys){const s=one(root,'details[data-m7-section-key="'+k+'"]'),d=data[k];const b=s.querySelector('.m7-business'),land=s.querySelector('[data-land-key]'),change=s.querySelector('[data-change]'),agreement=s.querySelector('[data-agreement]');if(b){await business(b,k,d);}else if(land){const rows=await resize(land,one(land,'[data-land-rows]'),d,'[data-land-add]','.m7-land-head button');for(let i=0;i<rows.length;i++)await labels(Array.from(one(rows[i],'.m7-fields').querySelectorAll('label')),d[i]);}else if(change){const list=change.querySelector('[data-change-rows]');const rows=list?await resize(change,list,d,'[data-change-add]','[data-change-remove]'):[one(change,'.m7-change-row')];if(!Array.isArray(d)||rows.length!==d.length)throw Error('Change row mismatch');for(let i=0;i<rows.length;i++)await labels(Array.from(rows[i].querySelectorAll('label')),d[i]);}else if(agreement){await labels(Array.from(agreement.querySelectorAll('label')).filter(l=>!l.closest('[data-agreement-rows]')),d.fields);const list=agreement.querySelector('[data-agreement-rows]');if(list){const rows=await resize(agreement,list,d.para_pihak,'[data-agreement-add]','[data-agreement-remove]');for(let i=0;i<rows.length;i++)await labels(Array.from(rows[i].querySelectorAll('label')),d.para_pihak[i]);}else if(d.para_pihak.length)throw Error('Unexpected agreement parties');}else throw Error('Unsupported section: '+k);}
await sleep();const after=codec.decodePayload(codec.collectPayload());for(const k of keys)if(!equal(data[k],after[k]))throw Error('Special section roundtrip mismatch: '+k);return {verified:true,persistence_enabled:false};}finally{busy=false;}}
Object.defineProperty(root,'m7RestoreSpecial',{value:restore,writable:false,configurable:false});
})();
</script>

<script>
// M7-R1B-2D-1G-4
(function(){
'use strict';
const root=document.getElementById('m7-master-form');if(!root)return;
const codec=root.m7DraftCodec;
if(!codec||!root.m7RestoreCommon||!root.m7RestoreSpecial)throw Error('Missing restoration hooks');
let busy=false,blocked=false;
const equal=(a,b)=>JSON.stringify(a)===JSON.stringify(b);
async function apply(payload){
 await root.m7RestoreCommon(payload);
 await root.m7RestoreSpecial(payload);
 if(!equal(codec.decodePayload(payload),codec.decodePayload(codec.collectPayload())))throw Error('Full roundtrip mismatch');
}
async function restore(payload){
 if(busy||blocked)throw Error('Restoration unavailable');
 codec.decodePayload(payload);
 const before=codec.collectPayload();
 busy=true;
 try{await apply(payload);return {verified:true,persistence_enabled:false};}
 catch(error){try{await apply(before);}catch(rollback){blocked=true;throw Error('Rollback failed; reload test page before continuing');}throw Error('Restoration failed; original payload restored: '+error.message);}
 finally{busy=false;}
}
Object.defineProperty(root,'m7DraftRestore',{value:Object.freeze({restore,status:()=>({busy,blocked,persistence_enabled:false}),roundtrip:()=>restore(codec.collectPayload())}),writable:false,configurable:false});
})();
</script>

<script>
(function(){
 const root=document.getElementById('m7-master-form'); if(!root)return;
 const button=root.querySelector('[data-m7-save]'), status=root.querySelector('[data-m7-save-status]');
 const editId=new URLSearchParams(location.search).get('edit_draft');
 if(editId!==null){
  button.disabled=true;button.textContent='Simpan Perubahan (tahap berikutnya)';
  root.inert=true;status.textContent='Memulihkan draft...';
  const notice=document.createElement('div');notice.setAttribute('role','status');notice.style.cssText='padding:14px;margin:12px 0;background:#eef2ff;color:#25344d';
  root.before(notice);notice.textContent='Memulihkan draft tersimpan...';
  const back=document.createElement('a');back.href=@json(route('layanan.akta-drafts.index',['layanan_id'=>$layananId]));back.textContent='Kembali ke Daftar Draft';notice.after(back);
  (async()=>{try{
   if(!/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i.test(editId))throw Error('Referensi draft tidak valid.');
   const url=@json(route('layanan.akta-drafts.index'))+'/'+encodeURIComponent(editId)+'/edit';
   const response=await fetch(url,{credentials:'same-origin',headers:{Accept:'application/json'},cache:'no-store'});
   if(!response.ok)throw Error('Draft tidak tersedia atau akses ditolak.');
   const d=await response.json();const current=root.m7DraftCodec.collectPayload();
   if(d.uuid!==editId||d.layanan_id!==current.layanan_id||d.schema_version!==current.schema_version||!Number.isSafeInteger(d.version)||d.version<1)throw Error('Jenis layanan atau versi draft tidak cocok.');
   const payload={layanan_id:d.layanan_id,schema_version:d.schema_version,data_formulir:d.data_formulir};
   const result=await root.m7DraftRestore.restore(payload);
   if(!result.verified)throw Error('Pemulihan belum terverifikasi.');
   root.dataset.editDraft=editId;root.dataset.editVersion=String(d.version);
   notice.textContent='Mode Edit - data draft berhasil dipulihkan.';status.textContent='Siap menyimpan perubahan.';root.inert=false;
   button.textContent='Simpan Perubahan';button.disabled=false;
   button.addEventListener('click',async()=>{
    if(button.disabled)return;
    button.disabled=true;root.inert=true;status.textContent='Menyimpan perubahan...';
    let reload=false;
    try{
     if(root.m7DraftRestore.status().busy||root.m7DraftRestore.status().blocked)throw Error('Formulir belum siap.');
     const changed=root.m7DraftCodec.collectPayload();
     if(changed.layanan_id!==d.layanan_id||changed.schema_version!==d.schema_version)throw Error('Kontrak draft berubah.');
     const response=await fetch(@json(route('layanan.akta-drafts.index'))+'/'+encodeURIComponent(editId),{method:'PUT',credentials:'same-origin',headers:{Accept:'application/json','Content-Type':'application/json','X-CSRF-TOKEN':@json(csrf_token())},body:JSON.stringify({...changed,version:d.version})});
     reload=response.status===409||response.status===404||response.status===403||response.status===419||response.ok;
     const result=await response.json();
     if(!response.ok)throw Error(result.message||'Penyimpanan gagal.');
     if(result.version!==d.version+1||!result.preview_url)throw Error('Respons tidak sesuai. Periksa draft tersimpan.');
     status.textContent='Perubahan tersimpan.';location.assign(result.preview_url);
    }catch(e){status.textContent=(e.message||'Penyimpanan gagal.')+(reload?' Muat ulang dari daftar draft.':'');root.inert=false;button.disabled=reload;}
   });
  }catch(e){notice.textContent='Pemulihan gagal: '+e.message+'. Kembali ke daftar atau muat ulang halaman.';status.textContent='Pemulihan gagal.';}})();
  return;
 }
 let uuid=null;
 button.addEventListener('click',async()=>{
  if(button.disabled)return; button.disabled=true; status.textContent='Menyimpan...';
  try{
   if(!root.m7DraftCodec || root.m7DraftRestore?.status().busy || root.m7DraftRestore?.status().blocked)throw Error('Formulir belum siap.');
   if(!uuid){const b=crypto.getRandomValues(new Uint8Array(16));b[6]=(b[6]&15)|64;b[8]=(b[8]&63)|128;const h=Array.from(b,x=>x.toString(16).padStart(2,'0')).join('');uuid=h.slice(0,8)+'-'+h.slice(8,12)+'-'+h.slice(12,16)+'-'+h.slice(16,20)+'-'+h.slice(20);}
   const payload=root.m7DraftCodec.collectPayload();
   const response=await fetch(@json(route('layanan.akta-drafts.store')),{method:'POST',credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':@json(csrf_token())},body:JSON.stringify({...payload,uuid})});
   const result=await response.json();
   if(!response.ok)throw Error(result.message||'Penyimpanan gagal.');
   if(!result.preview_url)throw Error('Alamat preview tidak tersedia.');
   status.textContent='Draft tersimpan.'; window.location.assign(result.preview_url);
  }catch(e){status.textContent=e.message||'Penyimpanan gagal.';button.disabled=false;}
 });
})();
</script>
<script>
(function(){
 const root=document.getElementById('m7-master-form');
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

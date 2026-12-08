<div class="m7-agreement" data-agreement>
<p>Isian sementara untuk pengujian. Isi sesuai substansi akta; tidak membentuk redaksi hukum otomatis.</p>
<div class="m7-fields">
<label>Pokok / tujuan akta<textarea rows="4" maxlength="20000"></textarea></label>
<label>Uraian substansi / objek<textarea rows="4" maxlength="20000"></textarea></label>
</div>
@if(in_array((int)$descriptor['layanan_id'], [222, 223, 224, 225, 226, 227, 228, 229, 232, 233, 234, 235, 236, 237, 238, 239, 240, 241, 242, 243, 244, 245, 246, 265, 266, 267, 268, 269, 274, 293, 298], true))
<details><summary>Para pihak, hak dan kewajiban</summary>
<div data-agreement-rows></div>
<template data-agreement-template><div class="m7-change-row"><div class="m7-fields">
<label>Nama pihak (sesuai penghadap)<input type="text" maxlength="255"></label>
<label>Kedudukan / peran<input type="text" maxlength="255"></label>
<label>Hak<textarea rows="4" maxlength="20000"></textarea></label>
<label>Kewajiban<textarea rows="4" maxlength="20000"></textarea></label>
</div><button type="button" data-agreement-remove>Hapus pihak</button></div></template>
<button type="button" data-agreement-add>+ Tambah pihak</button></details>
<details><summary>Nilai dan pembayaran (jika relevan)</summary><div class="m7-fields">
<label>Mata uang<input type="text" maxlength="3" placeholder="IDR"></label>
<label>Nilai transaksi (dalam mata uang terpilih)<input type="text" inputmode="decimal" data-agreement-money maxlength="30" placeholder="0"></label>
<label>Mekanisme pembayaran<select><option value="">Tidak ditentukan</option><option>Tunai</option><option>Bertahap</option><option>Lainnya</option></select></label>
<label>Jadwal dan syarat pembayaran<textarea rows="4" maxlength="20000"></textarea></label>
</div></details>
<details><summary>Jangka waktu (jika relevan)</summary><div class="m7-fields">
<label>Tanggal mulai<input type="text" data-agreement-date data-start maxlength="10" placeholder="dd-mm-yyyy"></label>
<label>Tanggal berakhir<input type="text" data-agreement-date data-end maxlength="10" placeholder="dd-mm-yyyy"></label>
<label>Jangka waktu / perpanjangan<textarea rows="3" maxlength="20000"></textarea></label>
</div></details>
<details><summary>Ketentuan khusus (jika relevan)</summary><div class="m7-fields">
<label>Jaminan<textarea rows="4" maxlength="20000"></textarea></label>
<label>Wanprestasi dan akibatnya<textarea rows="4" maxlength="20000"></textarea></label>
<label>Penyelesaian perselisihan<textarea rows="4" maxlength="20000"></textarea></label>
<label>Pengakhiran<textarea rows="4" maxlength="20000"></textarea></label>
</div></details>
@endif
<div class="m7-fields"><label>Ketentuan / catatan tambahan<textarea rows="4" maxlength="20000"></textarea></label></div>
<p data-agreement-message role="status" style="color:#b45309"></p>
</div>
<script>
(function(){
const root=document.getElementById('m7-master-form');if(!root)return;
root.querySelectorAll('[data-agreement]').forEach(box=>{
if(box.dataset.bound)return;box.dataset.bound='1';
const rows=box.querySelector('[data-agreement-rows]'),tpl=box.querySelector('[data-agreement-template]');
function add(){if(rows&&tpl&&rows.children.length<100)rows.append(tpl.content.cloneNode(true));}
box.addEventListener('click',e=>{if(e.target.closest('[data-agreement-add]'))add();const remove=e.target.closest('[data-agreement-remove]');if(remove)remove.closest('.m7-change-row').remove();});
function date(v){const m=/^(\d{2})-(\d{2})-(\d{4})$/.exec(v);if(!m||+m[3]<1000)return null;const d=new Date(m[3]+'-'+m[2]+'-'+m[1]+'T00:00:00Z');return d.getUTCDate()===+m[1]&&d.getUTCMonth()+1===+m[2]&&d.getUTCFullYear()===+m[3]?d.getTime():null;}
function check(){const errors=[];box.querySelectorAll('[data-agreement-date]').forEach(el=>{const msg=el.value&&date(el.value)===null?'Tanggal tidak valid (dd-mm-yyyy).':'';el.setCustomValidity(msg);if(msg)errors.push(msg);});const start=box.querySelector('[data-start]'),end=box.querySelector('[data-end]');if(start&&end&&date(start.value)!==null&&date(end.value)!==null&&date(end.value)<date(start.value)){end.setCustomValidity('Tanggal berakhir sebelum tanggal mulai.');errors.push(end.validationMessage);}
box.querySelectorAll('[data-agreement-money]').forEach(el=>{const msg=el.value&&!/^(?:\d+|\d{1,3}(?:\.\d{3})+)(?:,\d{1,2})?$/.test(el.value)?'Nominal tidak valid. Gunakan titik ribuan dan koma desimal.':'';el.setCustomValidity(msg);if(msg)errors.push(msg);});box.querySelector('[data-agreement-message]').textContent=[...new Set(errors)].join(' ');}
box.addEventListener('input',check);box.addEventListener('change',check);box.addEventListener('focusout',e=>{const el=e.target;if(el.matches('[data-agreement-money]')&&el.value&&!el.validationMessage){const [n,f]=el.value.replace(/\./g,'').split(',');el.value=n.replace(/\B(?=(\d{3})+(?!\d))/g,'.')+(f===undefined?'':','+f);}});add();check();
});})();
</script>

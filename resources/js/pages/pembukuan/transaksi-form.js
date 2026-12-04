import flatpickr from 'flatpickr';
import { Indonesian } from 'flatpickr/dist/l10n/id.js';
import 'flatpickr/dist/flatpickr.min.css';
import Swal from 'sweetalert2';
document.addEventListener('DOMContentLoaded', () => {
 const form=document.getElementById('formTransaksiPembukuan'); if(!form)return;
 const manual=form.dataset.manual==='1', rows=document.getElementById('trxRows'), save=document.getElementById('trxSave');
 let busy=false;
 const parse=s=>{if(!/^\d{1,16}(?:\.\d{1,2})?$/.test(s))return null; const [a,b='']=s.split('.');return BigInt(a)*100n+BigInt(b.padEnd(2,'0'));};
 const fmt=n=>'Rp '+(n/100n).toLocaleString('id-ID')+(n%100n?','+String(n%100n).padStart(2,'0'):'');
 // Display Indonesian thousands separators, retain canonical decimal values on submit.
 function canonical(s){if(/^\d{1,3}(?:\.\d{3})+(?:,\d{1,2})?$/.test(s))return s.replace(/\./g,'').replace(',','.');return s.replace(',','.');}
 function display(s){const n=parse(s);if(n===null)return s;return fmt(n).slice(3);}
 function init(el){el.value=display(el.value);}
 form.querySelectorAll('.trx-money').forEach(init);
 function refresh(){let d=0n,k=0n,ok=true; if(manual){for(const row of rows.children){const a=parse(canonical(row.querySelector('[data-key=debit]').value)),b=parse(canonical(row.querySelector('[data-key=kredit]').value));if(a===null||b===null||((a>0n)===(b>0n)))ok=false;d+=a??0n;k+=b??0n;}ok=ok&&rows.children.length>=2;}else{d=k=parse(canonical(form.elements.nominal.value))??0n;ok=form.elements.akun_debit.value!==form.elements.akun_kredit.value;}
 const kreditOtomatis = document.getElementById('trxKreditOtomatis');
 if(kreditOtomatis){
     kreditOtomatis.value = fmt(k).slice(3);
 }
ok=ok&&d===k&&d>0n&&d<=999999999999999999n&&form.checkValidity();document.getElementById('trxDebit').textContent=fmt(d);document.getElementById('trxKredit').textContent=fmt(k);document.getElementById('trxStatus').textContent=ok?'Seimbang dan lengkap':'Belum lengkap / tidak seimbang';save.disabled=busy||!ok;return ok;}
 function renumber(){Array.from(rows.children).forEach((row,i)=>row.querySelectorAll('[data-key]').forEach(el=>el.name=`jurnal[${i}][${el.dataset.key}]`));refresh();}
 /* =========================================
   FORMAT NOMINAL RUPIAH REAL-TIME
========================================= */

function formatNominalRealtime(el) {

    const posisi = el.selectionStart ?? el.value.length;

    const jumlahKarakter = el.value
        .slice(0, posisi)
        .replace(/\./g, '').length;

    const nilai = el.value.replace(/\./g, '');

    if (!/^\d*(?:,\d{0,2})?$/.test(nilai)) {
        return;
    }

    const bagian = nilai.split(',');

    const bulat = bagian[0];

    const hasil = bulat.replace(
        /\B(?=(\d{3})+(?!\d))/g,
        '.'
    ) + (bagian.length > 1 ? ',' + bagian[1] : '');

    el.value = hasil;

    let posisiBaru = 0;
    let jumlah = 0;

    while (
        posisiBaru < hasil.length &&
        jumlah < jumlahKarakter
    ) {
        if (hasil[posisiBaru] !== '.') {
            jumlah++;
        }

        posisiBaru++;
    }

    if (typeof el.setSelectionRange === 'function') {
        el.setSelectionRange(posisiBaru, posisiBaru);
    }
}

form.addEventListener('input', function (e) {

    if (e.target.matches('.trx-money')) {
        formatNominalRealtime(e.target);
    }

    refresh();

});form.addEventListener('change',refresh);form.addEventListener('focusout',e=>{if(e.target.matches('.trx-money')){e.target.value=display(canonical(e.target.value));refresh();}});
 if(manual){document.getElementById('trxAdd').addEventListener('click',()=>{if(rows.children.length>=100)return;const row=rows.firstElementChild.cloneNode(true);row.querySelector('select').value='';row.querySelectorAll('input').forEach(x=>x.value='0');rows.append(row);renumber();});rows.addEventListener('click',e=>{if(e.target.matches('.trx-remove')&&rows.children.length>2){e.target.closest('.trx-line').remove();renumber();}});}
 form.addEventListener('submit',async e=>{e.preventDefault();if(busy||!refresh())return;busy=true;refresh();try{const result=await Swal.fire({title:'Simpan transaksi?',text:'Jurnal akan dicatat ke database.',icon:'question',showCancelButton:true,confirmButtonText:'Simpan',cancelButtonText:'Batal'});if(!result.isConfirmed||!refresh())return;form.querySelectorAll('.trx-money').forEach(x=>x.value=canonical(x.value));HTMLFormElement.prototype.submit.call(form);}finally{busy=false;refresh();}});refresh();
});

/* =========================================
   11. KALENDER TANGGAL TRANSAKSI
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const tanggal = document.querySelector(
        'input[name="tanggal_transaksi"]'
    );

    if (!tanggal || tanggal._flatpickr) {
        return;
    }

    const kalender = flatpickr(tanggal, {

        locale: Indonesian,

        dateFormat: 'Y-m-d',

        altInput: true,

        altFormat: 'd-m-Y',

        allowInput: false,

        disableMobile: true,

        minDate: '1900-01-01',

        maxDate: '9999-12-31',

    });

    kalender.altInput.placeholder = 'dd-mm-yyyy';

    kalender.altInput.id = 'trxTanggalTampilan';

    if (tanggal.id) {

        const label = Array.from(
            document.querySelectorAll('label')
        ).find(item => item.htmlFor === tanggal.id);

        if (label) {
            label.htmlFor = kalender.altInput.id;
        }

    }

});

// Konfirmasi pembatalan, terpisah dari formulir pencatatan.
document.addEventListener('submit', async (e) => {
    const form = e.target;
    if (!form.matches('.trx-batal-form')) return;
    e.preventDefault();
    if (form.dataset.busy) return;
    form.dataset.busy = '1';
    const button = form.querySelector('button');
    button.disabled = true;
    try {
        const result = await Swal.fire({
            title: 'Batalkan transaksi?',
            text: 'Jurnal pembalik akan dibuat. Transaksi asli tetap tersimpan.',
            icon: 'warning', input: 'textarea', inputLabel: 'Alasan pembatalan',
            inputAttributes: { maxlength: 1000 }, showCancelButton: true,
            confirmButtonText: 'Batalkan transaksi', cancelButtonText: 'Kembali',
            inputValidator: value => !value.trim() ? 'Alasan wajib diisi.' : undefined
        });
        if (result.isConfirmed) {
            form.elements.alasan.value = result.value.trim();
            HTMLFormElement.prototype.submit.call(form);
            return;
        }
    } catch (error) { console.error(error); }
    delete form.dataset.busy;
    button.disabled = false;
});

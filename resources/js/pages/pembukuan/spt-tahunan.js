import flatpickr from 'flatpickr';
import { Indonesian } from 'flatpickr/dist/l10n/id.js';

import Swal from 'sweetalert2';

function initSptTahunan() {

    /* =========================================
       NOTIFIKASI PENOLAKAN
    ========================================= */

    const notifikasiError = document.getElementById(
        'sptNotifikasiError'
    );

    if (notifikasiError) {
        Swal.fire({
            icon: 'warning',
            title: 'Pembuatan SPT Ditolak',
            text: notifikasiError.textContent.trim(),
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#30416b',
            allowOutsideClick: false
        });

        notifikasiError.hidden = true;
    }

    /* =========================================
       NOTIFIKASI KEBERHASILAN
    ========================================= */

    const notifikasiSuccess = document.getElementById(
        'sptNotifikasiSuccess'
    );

    if (notifikasiSuccess) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: notifikasiSuccess.textContent.trim(),
            confirmButtonText: 'OK',
            confirmButtonColor: '#30416b',
            allowOutsideClick: false
        });

        notifikasiSuccess.hidden = true;
    }

    /* =========================================
       FORM EDIT SPT
    ========================================= */

    const form = document.getElementById(
        'formEditSptTahunan'
    );

    if (!form) return;

    let sedangKonfirmasi = false;
    let sedangMenyimpan = false;

    /* =========================================
       FORMAT NOMINAL RUPIAH
    ========================================= */

    const daftarNominal = [
        'biaya_fiskal',
        'koreksi_neto',
        'omzet_lain',
        'neto_lain'
    ];

    const formatRibuan = (nilai) => {
        return nilai.replace(
            /\B(?=(\d{3})+(?!\d))/g,
            '.'
        );
    };

    daftarNominal.forEach((nama) => {

        const input = form.querySelector(
            `[name="${nama}"]`
        );

        if (!input) return;

        const bolehNegatif = nama === 'koreksi_neto';

        const nilaiAwal = input.value;

        // Input asli tetap menjadi sumber data backend.
        input.type = 'hidden';

        const tampilan = document.createElement('input');

        tampilan.type = 'text';
        tampilan.inputMode = bolehNegatif
            ? 'text'
            : 'numeric';

        tampilan.autocomplete = 'off';
        tampilan.className = input.className;
        tampilan.required = input.required;

        input.insertAdjacentElement('afterend', tampilan);

        function sinkronkan(nilai) {

            const negatif =
                bolehNegatif && nilai.startsWith('-');

            const angka = nilai
                .replace(/\D/g, '')
                .replace(/^0+(?=\d)/, '');

            const tanda = negatif ? '-' : '';

            tampilan.value =
                tanda + formatRibuan(angka);

            input.value = angka
                ? tanda + angka
                : '';

            tampilan.setCustomValidity(
                negatif && !angka
                    ? 'Masukkan nominal koreksi.'
                    : ''
            );
        }

        // Nilai awal dari database berupa angka murni.
        const awal = /^-?\d+(?:\.0+)?$/.test(nilaiAwal)
            ? nilaiAwal.split('.')[0]
            : nilaiAwal;

        sinkronkan(awal);

        tampilan.addEventListener('input', function () {
            sinkronkan(this.value);
        });

        tampilan.addEventListener('blur', function () {
            if (this.value === '' || this.value === '-') {
                sinkronkan('0');
            }
        });
    });

    /* =========================================
       KONFIRMASI HITUNG DAN SIMPAN
    ========================================= */

    form.addEventListener('submit', async function (event) {

        if (sedangMenyimpan) return;

        event.preventDefault();

        if (sedangKonfirmasi) return;

        sedangKonfirmasi = true;

        try {

            const hasil = await Swal.fire({
                icon: 'question',
                title: 'Hitung dan Simpan Draft?',
                text: 'Sistem akan menghitung pajak berdasarkan data yang telah diisi dan menyimpan hasilnya sebagai Draft SPT Tahunan.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hitung dan Simpan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#30416b',
                cancelButtonColor: '#64748b',
                reverseButtons: true,
                allowOutsideClick: false
            });

            if (!hasil.isConfirmed) return;

            if (!form.reportValidity()) return;

            sedangMenyimpan = true;

            const tombol = form.querySelector(
                'button[type="submit"]'
            );

            if (tombol) {
                tombol.disabled = true;
                tombol.textContent = 'Sedang Menghitung...';
            }

            Swal.fire({
                title: 'Sedang Menghitung',
                text: 'Mohon tunggu, sistem sedang memproses Draft SPT Tahunan.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading()
            });

            HTMLFormElement.prototype.submit.call(form);

        } finally {
            sedangKonfirmasi = false;
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener(
        'DOMContentLoaded',
        initSptTahunan
    );
} else {
    initSptTahunan();
}

// Tahap 11.3A: independent forms, no changes to existing SPT handlers.
function initBuktiPotongSpt() {
 document.querySelectorAll('form[data-bupot-confirm]').forEach(form => {
  const fields = [...form.querySelectorAll('[data-bupot-money]')];
  const digits = v => v.replace(/[^0-9]/g,'');
  const format = v => digits(v).replace(/\B(?=(\d{3})+(?!\d))/g,'.');
  fields.forEach(f => { f.value=format(f.value); f.addEventListener('input',()=>{f.value=format(f.value);}); });
  const date = form.querySelector('[data-bupot-date]');
  if (date) flatpickr(date, {dateFormat:'Y-m-d',altInput:true,altFormat:'d-m-Y',locale:Indonesian,maxDate:date.getAttribute('max'),disableMobile:true});
  const dpp=form.querySelector('[name="dpp"]');
  const tarif=form.querySelector('[name="tarif"]');
  const potongan=form.querySelector('[name="potongan"]');
  if(dpp && tarif && potongan){
   const hitung=()=>{
    if(!dpp.value || tarif.value==='' || !tarif.validity.valid)return;
    const parts=tarif.value.split('.');
    if(!/^\d+(?:\.\d{1,4})?$/.test(tarif.value))return;
    const rate=BigInt(parts[0])*10000n+BigInt((parts[1]||'').padEnd(4,'0'));
    const amount=(BigInt(digits(dpp.value)||'0')*rate+500000n)/1000000n;
    potongan.value=format(amount.toString());
   };
   dpp.addEventListener('input',hitung); tarif.addEventListener('input',hitung);
  }
  let busy=false;
  form.addEventListener('submit',async e=>{
   e.preventDefault(); if(busy)return; busy=true;
   try { const result=await Swal.fire({icon:'question',title:form.dataset.bupotConfirm,showCancelButton:true,confirmButtonText:'Ya, lanjutkan',cancelButtonText:'Batal',confirmButtonColor:'#30416b'});
    if(result.isConfirmed){fields.forEach(f=>{f.value=digits(f.value);}); HTMLFormElement.prototype.submit.call(form); return;}
   } finally {busy=false;}
  });
 });
}
if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',initBuktiPotongSpt); else initBuktiPotongSpt();

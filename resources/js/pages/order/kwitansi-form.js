
import Swal from 'sweetalert2';

import flatpickr from 'flatpickr';

import { Indonesian } from 'flatpickr/dist/l10n/id.js';

import 'flatpickr/dist/flatpickr.min.css';


/* =========================================
   FORMULIR BUAT KWITANSI
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formBuatKwitansi');

    if (!form) return;


    /* =====================================
       01. FORMAT TANGGAL KWITANSI
    ===================================== */

    const tanggalKwitansi =
        document.getElementById('kwitansiTanggal');

    if (tanggalKwitansi) {

        flatpickr(tanggalKwitansi, {

            locale: Indonesian,

            dateFormat: 'Y-m-d',

            altInput: true,

            altFormat: 'd-m-Y',

            allowInput: false,

            disableMobile: true,

            clickOpens: true,

            onReady: function (
                selectedDates,
                dateStr,
                instance
            ) {

                instance.altInput.id =
                    'kwitansiTanggalTampilan';

                const label = form.querySelector(
                    'label[for="kwitansiTanggal"]'
                );

                if (label) {

                    label.htmlFor =
                        'kwitansiTanggalTampilan';

                }

            }

        });

    }


    /* =====================================
       02. ELEMEN PEMBAYARAN
    ===================================== */

    const jumlahPembayaran =
        document.getElementById(
            'kwitansiJumlahPembayaran'
        );

    const jumlahPembayaranAsli =
        document.getElementById(
            'kwitansiJumlahPembayaranAsli'
        );

    const pesanPembayaran =
        document.getElementById(
            'kwitansiPesanPembayaran'
        );

    const ringkasanPembayaran =
        document.getElementById(
            'kwitansiRingkasanPembayaran'
        );

    const ringkasanTotalDibayar =
        document.getElementById(
            'kwitansiRingkasanTotalDibayar'
        );

    const ringkasanSisaTagihan =
        document.getElementById(
            'kwitansiRingkasanSisaTagihan'
        );

    const ringkasanStatus =
        document.getElementById(
            'kwitansiRingkasanStatus'
        );

    const tombolSimpan =
        document.getElementById(
            'kwitansiSimpan'
        );


    /* =====================================
       03. PEMERIKSAAN ELEMEN
    ===================================== */

    if (
        !jumlahPembayaran ||
        !jumlahPembayaranAsli ||
        !pesanPembayaran ||
        !ringkasanPembayaran ||
        !ringkasanTotalDibayar ||
        !ringkasanSisaTagihan ||
        !ringkasanStatus ||
        !tombolSimpan
    ) {

        return;

    }

    // STATUS PROSES PENYIMPANAN

let sedangMenyimpan = false;

let penyimpananSelesai = false;

let hasilBelumPasti = false;

let dataPengirimanTerakhir = null;

tombolSimpan.disabled = true;


    /* =====================================
       04. KONVERSI NOMINAL KE SATUAN SEN
    ===================================== */

    function nominalKeSen(nilai) {

        const teks = String(nilai).trim();

        const hasil = teks.match(
            /^(\d{1,16})(?:\.(\d{1,2}))?$/
        );

        if (!hasil) {

            throw new Error('Nominal tidak valid.');

        }

        const rupiah = BigInt(hasil[1]);

        const sen = BigInt(
            (hasil[2] || '').padEnd(2, '0')
        );

        return (rupiah * 100n) + sen;

    }


    /* =====================================
       05. KONVERSI SEN KE NOMINAL DATABASE
    ===================================== */

    function senKeNominal(nilaiSen) {

        const rupiah = nilaiSen / 100n;

        const sen = (nilaiSen % 100n)
            .toString()
            .padStart(2, '0');

        return rupiah.toString() + '.' + sen;

    }


    /* =====================================
       06. FORMAT NOMINAL RUPIAH
    ===================================== */

    function formatNominal(nilaiSen) {

        const rupiah = (nilaiSen / 100n)
            .toString()
            .replace(
                /\B(?=(\d{3})+(?!\d))/g,
                '.'
            );

        const sen = (nilaiSen % 100n)
            .toString()
            .padStart(2, '0')
            .replace(/0+$/, '');

        return rupiah + (
            sen !== '' ? ',' + sen : ''
        );

    }


    /* =====================================
       07. DATA TAGIHAN INVOICE
    ===================================== */

    let totalTagihan;

    let totalDibayarSebelumnya;

    let sisaTagihan;

    try {

        totalTagihan = nominalKeSen(
            form.dataset.totalTagihan
        );

        totalDibayarSebelumnya = nominalKeSen(
            form.dataset.totalDibayar
        );

        sisaTagihan = nominalKeSen(
            form.dataset.sisaTagihan
        );

        if (
            totalTagihan <= 0n ||
            sisaTagihan <= 0n ||
            totalDibayarSebelumnya > totalTagihan ||
            totalTagihan - totalDibayarSebelumnya
                !== sisaTagihan
        ) {

            throw new Error(
                'Data tagihan tidak konsisten.'
            );

        }

    } catch (error) {

        jumlahPembayaran.disabled = true;

        tombolSimpan.disabled = true;

        pesanPembayaran.textContent =
            'Data tagihan tidak valid. Muat ulang halaman.';

        console.error(error);

        return;

    }


    /* =====================================
       08. PESAN VALIDASI PEMBAYARAN
    ===================================== */

    function tampilkanPesan(pesan) {

        pesanPembayaran.textContent = pesan;

        jumlahPembayaran.classList.add(
            'kwitansi-input-error'
        );

        jumlahPembayaran.setAttribute(
            'aria-invalid',
            'true'
        );

        jumlahPembayaran.setCustomValidity(pesan);

    }

    function hapusPesan() {

        pesanPembayaran.textContent = '';

        jumlahPembayaran.classList.remove(
            'kwitansi-input-error'
        );

        jumlahPembayaran.removeAttribute(
            'aria-invalid'
        );

        jumlahPembayaran.setCustomValidity('');

    }


    /* =====================================
       09. STATUS INVOICE
    ===================================== */

    function tampilkanStatus(status) {

        const daftarStatus = {

            belum_dibayar: 'Belum Dibayar',

            dibayar_sebagian: 'Dibayar Sebagian',

            lunas: 'Lunas',

            tidak_valid: 'Pembayaran Tidak Valid'

        };

        ringkasanStatus.dataset.status = status;

        ringkasanStatus.textContent =
            daftarStatus[status];

    }


    /* =====================================
       10. RINGKASAN PEMBAYARAN
    ===================================== */

    function tampilkanRingkasan(pembayaranSaatIni) {

        const totalDibayar =
            totalDibayarSebelumnya +
            pembayaranSaatIni;

        const sisaSetelahPembayaran =
            totalTagihan - totalDibayar;

        ringkasanPembayaran.textContent =
            formatNominal(pembayaranSaatIni);

        ringkasanTotalDibayar.textContent =
            formatNominal(totalDibayar);

        ringkasanSisaTagihan.textContent =
            formatNominal(sisaSetelahPembayaran);


        // STATUS INVOICE

        let status = 'belum_dibayar';

        if (sisaSetelahPembayaran === 0n) {

            status = 'lunas';

        } else if (totalDibayar > 0n) {

            status = 'dibayar_sebagian';

        }

        tampilkanStatus(status);


        // WARNA SISA TAGIHAN

        ringkasanSisaTagihan.classList.toggle(

            'kwitansi-sisa-lunas',

            sisaSetelahPembayaran === 0n

        );

    }


    /* =====================================
       11. RINGKASAN NOMINAL TIDAK VALID
    ===================================== */

    function ringkasanTidakValid(pembayaran = null) {

        jumlahPembayaranAsli.value = '';

        ringkasanPembayaran.textContent =
            pembayaran === null
                ? '—'
                : formatNominal(pembayaran);

        ringkasanTotalDibayar.textContent = '—';

        ringkasanSisaTagihan.textContent = '—';

        ringkasanSisaTagihan.classList.remove(
            'kwitansi-sisa-lunas'
        );

        tampilkanStatus('tidak_valid');

    }


    /* =====================================
       12. FORMAT INPUT PEMBAYARAN
    ===================================== */

    function bacaInputPembayaran() {

        const nilai = jumlahPembayaran.value.trim();

        if (nilai === '') {

            return {

                kosong: true,

                valid: true,

                sen: 0n

            };

        }

        // Hanya angka, titik ribuan dan koma desimal.
        if (!/^[\d.,]+$/.test(nilai)) {

            return { valid: false };

        }

        const bagian = nilai.split(',');

        if (bagian.length > 2) {

            return { valid: false };

        }

        const bagianRupiah = bagian[0];

        const bagianSen = bagian[1] || '';

        if (
            !/^[\d.]*$/.test(bagianRupiah) ||
            !/^\d{0,2}$/.test(bagianSen)
        ) {

            return { valid: false };

        }

        let rupiah = bagianRupiah.replace(/\./g, '');

        if (rupiah === '' && bagian.length === 1) {

            return { valid: false };

        }

        rupiah = (rupiah || '0')
            .replace(/^0+(?=\d)/, '');

        if (rupiah.length > 16) {

            return { valid: false };

        }

        const rupiahTampilan = rupiah.replace(
            /\B(?=(\d{3})+(?!\d))/g,
            '.'
        );

        const nilaiTampilan =
            rupiahTampilan +
            (
                bagian.length === 2
                    ? ',' + bagianSen
                    : ''
            );

        const nilaiSen =
            (BigInt(rupiah) * 100n) +
            BigInt(bagianSen.padEnd(2, '0'));

        return {

            kosong: false,

            valid: true,

            sen: nilaiSen,

            tampilan: nilaiTampilan

        };

    }


    /* =====================================
       13. HITUNG PEMBAYARAN OTOMATIS
    ===================================== */

    function hitungPembayaran() {

        const hasil = bacaInputPembayaran();

        hapusPesan();

        jumlahPembayaranAsli.value = '';


        // INPUT TIDAK VALID

        if (!hasil.valid) {

            tampilkanPesan(
                'Masukkan nominal yang valid, maksimal dua angka desimal.'
            );

            ringkasanTidakValid();

            return;

        }


        // INPUT KOSONG

        if (hasil.kosong) {

            tampilkanRingkasan(0n);

            return;

        }


        // FORMAT INPUT

        jumlahPembayaran.value = hasil.tampilan;

        const pembayaranSaatIni = hasil.sen;


        // PEMBAYARAN NOL

        if (pembayaranSaatIni <= 0n) {

            tampilkanPesan(
                'Jumlah pembayaran harus lebih dari nol.'
            );

            tampilkanRingkasan(0n);

            return;

        }


        // PEMBAYARAN MELEBIHI SISA TAGIHAN

        if (pembayaranSaatIni > sisaTagihan) {

            tampilkanPesan(
                'Jumlah pembayaran tidak boleh melebihi sisa tagihan Invoice.'
            );

            ringkasanTidakValid(
                pembayaranSaatIni
            );

            return;

        }


        // SIMPAN NILAI ASLI TANPA PEMISAH RIBUAN

        jumlahPembayaranAsli.value =
            senKeNominal(pembayaranSaatIni);


        // PERBARUI RINGKASAN

        tampilkanRingkasan(
            pembayaranSaatIni
        );

    }


    /* =====================================
       14. EVENT INPUT PEMBAYARAN
    ===================================== */

    jumlahPembayaran.addEventListener(
        'input',
        hitungPembayaran
    );

    jumlahPembayaran.addEventListener(
        'blur',
        function () {

            hitungPembayaran();

            if (jumlahPembayaranAsli.value !== '') {

                jumlahPembayaran.value =
                    formatNominal(
                        nominalKeSen(
                            jumlahPembayaranAsli.value
                        )
                    );

            }

        }
    );


    
    /* =====================================
       15. VALIDASI KELENGKAPAN FORM
    ===================================== */

    const diterimaDari =
        document.getElementById(
            'kwitansiDiterimaDari'
        );

    const metodePembayaran =
        document.getElementById(
            'kwitansiMetodePembayaran'
        );

    const keterangan =
        document.getElementById(
            'kwitansiKeterangan'
        );

    const validasiForm =
        document.getElementById(
            'kwitansiValidasiForm'
        );
        const requestId =
    document.getElementById(
        'kwitansiRequestId'
    );



    // Allocation preview uses integer cents, matching the server calculator.
    let metodeSebelumLunas = 'prioritas_titipan';
    function validasiAlokasi() {
        const panel = document.getElementById('kwitansiAlokasi');
        const payload = document.getElementById('kwitansiAlokasiPayload');
        const metode = document.getElementById('kwitansiMetodeAlokasi');
        const status = document.getElementById('kwitansiAlokasiStatus');
        if (!panel || !payload || !metode || !status) return false;
        payload.value = '';
        const rows = [...panel.querySelectorAll('tr[data-id]')].map(tr => ({tr,id:tr.dataset.id,sisa:nominalKeSen(tr.dataset.sisa),flag:tr.querySelector('.alokasi-klasifikasi').value,input:tr.querySelector('.alokasi-nominal'),nilai:0n}));
        const total = rows.reduce((a,r)=>a+r.sisa,0n);
        const fmt = n => `${n/100n}.${(n%100n).toString().padStart(2,'0')}`;
        // Display only: canonical decimal strings remain in the request payload.
        const tampil = n => fmt(n).replace(/\.(\d{2})$/, ',$1').replace(/\B(?=(\d{3})+(?!\d))(?=\d*,)/g, '.');
        const bacaAlokasi = v => {
            const t = String(v).trim();
            if (!/^(?:\d{1,16}|\d{1,3}(?:\.\d{3}){1,5})(?:,\d{1,2})?$/.test(t)) throw new Error('Gunakan format Rupiah, misalnya 1.000.000,50.');
            return nominalKeSen(t.replace(/\./g, '').replace(',', '.'));
        };
        const bagi = (list,bayar) => {
            const t=list.reduce((a,r)=>a+r.sisa,0n);
            let left=bayar;
            const ranked=list.map(r=>{r.nilai=t?bayar*r.sisa/t:0n;left-=r.nilai;return {r,rem:t?bayar*r.sisa%t:0n};});
            ranked.sort((a,b)=>a.rem===b.rem?(BigInt(a.r.id)<BigInt(b.r.id)?-1:1):(a.rem>b.rem?-1:1));
            for(const x of ranked) if(left>0n && x.r.nilai<x.r.sisa){x.r.nilai++;left--;}
        };
        try {
            const bayar=nominalKeSen(jumlahPembayaranAsli.value);
            if(bayar===total && total>0n){if(metode.value!=='pelunasan')metodeSebelumLunas=metode.value;metode.value='pelunasan';metode.disabled=true;}
            else {metode.disabled=false;if(metode.value==='pelunasan')metode.value=metodeSebelumLunas;}
            const m=metode.value;
            for(const r of rows) r.input.readOnly=m!=='khusus';
            if(bayar<=0n || bayar>total) throw new Error('Isi jumlah pembayaran yang valid.');
            if(rows.some(r=>!r.flag)) throw new Error('Konfirmasi klasifikasi seluruh rincian.');
            if(m==='pelunasan') rows.forEach(r=>r.nilai=r.sisa);
            else if(m==='khusus') rows.forEach(r=>{r.nilai=bacaAlokasi(r.input.value);});
            else if(m==='proporsional') bagi(rows,bayar);
            else {const t=rows.filter(r=>r.flag==='titipan'), l=rows.filter(r=>r.flag!=='titipan');const cap=t.reduce((a,r)=>a+r.sisa,0n);const p=bayar<cap?bayar:cap;bagi(t,p);bagi(l,bayar-p);}
            const sum=rows.reduce((a,r)=>a+r.nilai,0n);
            for(const r of rows){if(m!=='khusus')r.input.value=tampil(r.nilai);r.tr.querySelector('.alokasi-sisa').textContent=r.nilai<=r.sisa?tampil(r.sisa-r.nilai):'Melebihi sisa';}
            if(sum!==bayar || rows.some(r=>r.nilai<0n||r.nilai>r.sisa)) throw new Error('Total alokasi harus sama dengan pembayaran dan tidak melebihi sisa rincian.');
            payload.value=JSON.stringify({versi:payload.dataset.versi,metode:m,klasifikasi:Object.fromEntries(rows.map(r=>[r.id,r.flag])),khusus:m==='khusus'?Object.fromEntries(rows.map(r=>[r.id,fmt(r.nilai)])): {}});
            status.textContent='Alokasi seimbang. Total Rp'+tampil(sum)+'; sisa Rp'+tampil(total-sum)+'.';
            return true;
        } catch(e){status.textContent=e.message||'Alokasi belum lengkap.';return false;}
    }

    function validasiKelengkapanForm() {

        if (
    !tanggalKwitansi ||
    !diterimaDari ||
    !metodePembayaran ||
    !keterangan ||
    !validasiForm ||
    !requestId
) {

            tombolSimpan.disabled = true;

            return false;

        }

        const daftarKesalahan = [];

// VALIDASI IDENTITAS PERMINTAAN

if (
    !/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i
        .test(requestId.value)
) {

    daftarKesalahan.push(
        'Identitas permintaan penyimpanan tidak valid'
    );

}
        // VALIDASI TANGGAL

        if (
            !tanggalKwitansi.value ||
            !/^\d{4}-\d{2}-\d{2}$/.test(
                tanggalKwitansi.value
            )
        ) {

            daftarKesalahan.push(
                'Tanggal Kwitansi wajib diisi'
            );

        }


        // VALIDASI NAMA PEMBAYAR

        const namaPembayar =
            diterimaDari.value.trim();

        if (
            namaPembayar === '' ||
            namaPembayar.length > 255
        ) {

            daftarKesalahan.push(
                'Diterima Dari wajib diisi dan maksimal 255 karakter'
            );

        }


        // VALIDASI JUMLAH PEMBAYARAN

        let pembayaranValid = false;

        try {

            const nominal =
                nominalKeSen(
                    jumlahPembayaranAsli.value
                );

            pembayaranValid =
                nominal > 0n &&
                nominal <= sisaTagihan &&
                jumlahPembayaran.validity.valid;

        } catch (error) {

            pembayaranValid = false;

        }

        if (!pembayaranValid) {

            daftarKesalahan.push(
                'Jumlah pembayaran belum valid'
            );

        }


        // VALIDASI METODE PEMBAYARAN

        if (
            !metodePembayaran.value ||
            !metodePembayaran.validity.valid
        ) {

            daftarKesalahan.push(
                'Metode Pembayaran wajib dipilih'
            );

        }


        // VALIDASI KETERANGAN

        if (keterangan.value.length > 10000) {

            daftarKesalahan.push(
                'Keterangan maksimal 10.000 karakter'
            );

        }


        if (!validasiAlokasi()) daftarKesalahan.push("Alokasi pembayaran belum lengkap atau perlu rekonsiliasi");

        // HASIL VALIDASI

        const dataValid =
            daftarKesalahan.length === 0;

        if (dataValid) {

            validasiForm.dataset.status =
                'lengkap';

            validasiForm.textContent =
                'Data pembayaran sudah lengkap.';

        } else {

            validasiForm.dataset.status =
                'belum_lengkap';

            validasiForm.textContent =
                daftarKesalahan.join('. ') + '.';

        }


        // STATUS TOMBOL SIMPAN KWITANSI

tombolSimpan.disabled =

    sedangMenyimpan ||

    penyimpananSelesai ||

    (!hasilBelumPasti && !dataValid);

return dataValid;

    }


    /* =====================================
       16. EVENT VALIDASI FORM
    ===================================== */

    form.addEventListener(
        'input',
        validasiKelengkapanForm
    );

    form.addEventListener(
        'change',
        validasiKelengkapanForm
    );

    jumlahPembayaran.addEventListener(
        'blur',
        validasiKelengkapanForm
    );

/* =====================================
   17. PENYIMPANAN KWITANSI
===================================== */

form.addEventListener('submit', async function (event) {

    event.preventDefault();

    if (sedangMenyimpan || penyimpananSelesai) {

        return;

    }


    // VALIDASI DATA SEBELUM PENYIMPANAN

    if (!hasilBelumPasti) {

        hitungPembayaran();

        if (!validasiKelengkapanForm()) {

            await Swal.fire({

                icon: 'warning',

                title: 'Data Belum Lengkap',

                text: 'Periksa kembali data pembayaran Kwitansi.',

                confirmButtonText: 'OK'

            });

            return;

        }

    }


    // KUNCI PROSES PENYIMPANAN

    sedangMenyimpan = true;

    tombolSimpan.disabled = true;


    try {

        // KONFIRMASI PENYIMPANAN

        const konfirmasi = await Swal.fire({

            icon: 'question',

            title: hasilBelumPasti

                ? 'Periksa Ulang Penyimpanan?'

                : 'Simpan Kwitansi?',

            text: hasilBelumPasti

                ? 'Sistem akan mengirim ulang data pembayaran sebelumnya dengan identitas permintaan yang sama.'

                : 'Pembayaran akan dicatat dan sisa tagihan Invoice akan diperbarui.',

            showCancelButton: true,

            confirmButtonText: 'Ya, Lanjutkan',

            cancelButtonText: 'Batal',

            reverseButtons: true,

            allowOutsideClick: false

        });


        if (!konfirmasi.isConfirmed) {

            return;

        }


        // AMBIL DATA FORM

        if (!hasilBelumPasti) {

            hitungPembayaran();

            if (!validasiKelengkapanForm()) {

                return;

            }

            dataPengirimanTerakhir = new FormData(form);

        }


        // TAMPILKAN LOADING

        Swal.fire({

            title: 'Menyimpan Kwitansi...',

            text: 'Mohon tunggu hingga proses selesai.',

            allowOutsideClick: false,

            allowEscapeKey: false,

            showConfirmButton: false,

            didOpen: function () {

                Swal.showLoading();

            }

        });


        // KIRIM DATA KE BACKEND

        hasilBelumPasti = true;

        const response = await fetch(form.action, {

            method: 'POST',

            headers: {

                'Accept': 'application/json',

                'X-Requested-With': 'XMLHttpRequest'

            },

            credentials: 'same-origin',

            body: dataPengirimanTerakhir

        });


        // BACA RESPONSE BACKEND

        const hasil = await response.json();


        // VALIDASI BACKEND

        if (response.status === 422) {

            hasilBelumPasti = false;

            dataPengirimanTerakhir = null;

            const pesanKesalahan = Object.values(

                hasil.errors || {}

            ).flat().join('\n');


            await Swal.fire({

                icon: 'warning',

                title: 'Penyimpanan Ditolak',

                text: pesanKesalahan ||

                    hasil.message ||

                    'Periksa kembali data pembayaran.',

                confirmButtonText: 'OK'

            });

            return;

        }


        // PEMERIKSAAN RESPONSE PENYIMPANAN

        if (

            !response.ok ||

            hasil.success !== true ||

            !hasil.redirect

        ) {

            throw new Error(

                hasil.message ||

                'Hasil penyimpanan belum dapat dipastikan.'

            );

        }


        // PENYIMPANAN BERHASIL

        penyimpananSelesai = true;

        hasilBelumPasti = false;

        dataPengirimanTerakhir = null;


        await Swal.fire({

            icon: 'success',

            title: 'Berhasil',

            text: hasil.message ||

                'Kwitansi berhasil disimpan.',

            confirmButtonText: 'OK',

            allowOutsideClick: false,

            allowEscapeKey: false

        });


        // KEMBALI KE DASHBOARD KWITANSI

        window.location.href = hasil.redirect;


    } catch (error) {

        console.error(error);


        await Swal.fire({

            icon: 'warning',

            title: 'Hasil Penyimpanan Belum Pasti',

            text: 'Jangan membuat pembayaran baru atau memuat ulang halaman. Gunakan tombol Simpan kembali untuk mengirim ulang data permintaan yang sama, atau periksa riwayat pembayaran Invoice terlebih dahulu.',

            confirmButtonText: 'OK'

        });


    } finally {

        sedangMenyimpan = false;

        validasiKelengkapanForm();

    }

});


    /* =====================================
       18. INISIALISASI FORM
    ===================================== */

    hitungPembayaran();

    validasiKelengkapanForm();

});


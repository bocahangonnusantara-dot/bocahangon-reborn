import Swal from 'sweetalert2';

import flatpickr from 'flatpickr';
import { Indonesian } from 'flatpickr/dist/l10n/id.js';

import 'flatpickr/dist/flatpickr.min.css';

/* =========================================
   FORMULIR INVOICE
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formBuatInvoice');

    if (!form) return;


    /* =====================================
       FORMAT TANGGAL INVOICE
    ===================================== */

    const tanggalInvoice =
        document.getElementById('invoiceTanggal');

    if (tanggalInvoice) {

        flatpickr(tanggalInvoice, {

            locale: Indonesian,

            dateFormat: 'Y-m-d',

            altInput: true,

            altFormat: 'd-m-Y',

            allowInput: false,

            disableMobile: true,

            clickOpens: true,

            onReady: function (selectedDates, dateStr, instance) {

                instance.altInput.id = 'invoiceTanggalTampilan';

                const label = form.querySelector(
                    'label[for="invoiceTanggal"]'
                );

                if (label) {
                    label.htmlFor = 'invoiceTanggalTampilan';
                }
            }

        });

       }


    /* =====================================
       BAGIAN 6 - REKENING PEMBAYARAN
    ===================================== */

    const namaBank =
        document.getElementById('invoiceNamaBank');

    const nomorRekening =
        document.getElementById('invoiceNomorRekening');

    const atasNama =
        document.getElementById('invoiceAtasNama');

    const tombolTambahRekening =
        document.getElementById('invoiceTambahRekening');

    const tombolBatalRekening =
        document.getElementById('invoiceBatalRekening');

    const tabelRekening =
        document.getElementById('invoiceDaftarRekening');

    const dataRekening =
        document.getElementById('invoiceDataRekening');

    const jumlahRekening =
        document.getElementById('invoiceJumlahRekening');

    const pesanRekening =
        document.getElementById('invoicePesanRekening');

    const judulRekening =
        document.getElementById('invoiceJudulRekening');

    const labelTambahRekening =
        document.getElementById('invoiceLabelTambahRekening');

    const ikonTambahRekening =
        document.getElementById('invoiceIkonTambahRekening');


    /* =====================================
       PEMERIKSAAN ELEMEN
    ===================================== */

    if (
        !namaBank ||
        !nomorRekening ||
        !atasNama ||
        !tombolTambahRekening ||
        !tombolBatalRekening ||
        !tabelRekening ||
        !dataRekening ||
        !jumlahRekening ||
        !pesanRekening ||
        !judulRekening ||
        !labelTambahRekening ||
        !ikonTambahRekening
    ) {
        return;
    }


    /* =====================================
       PENAMPUNG DATA REKENING
    ===================================== */

    let daftarRekening = [];

    let indexEditRekening = null;

    const tampilanRekeningKosong =
        tabelRekening.innerHTML;


    /* =====================================
       PESAN VALIDASI
    ===================================== */

    function tampilkanPesanRekening(pesan) {

        pesanRekening.textContent = pesan;

        pesanRekening.hidden = false;

    }


    function hapusPesanRekening() {

        pesanRekening.textContent = '';

        pesanRekening.hidden = true;

    }


    /* =====================================
       RESET FORM REKENING
    ===================================== */

    function resetFormRekening() {

        namaBank.value = '';

        nomorRekening.value = '';

        atasNama.value = '';

        indexEditRekening = null;

        judulRekening.textContent =
            'Tambah Rekening Pembayaran';

        labelTambahRekening.textContent =
            'Tambah Rekening';

        ikonTambahRekening.textContent = '+';

        tombolBatalRekening.hidden = true;

        hapusPesanRekening();

    }


    /* =====================================
       SINKRONISASI DATA REKENING
    ===================================== */

    function sinkronisasiRekening() {

        dataRekening.value = JSON.stringify(

            daftarRekening.map(function (rekening, index) {

                return {

                    nama_bank: rekening.nama_bank,

                    nomor_rekening: rekening.nomor_rekening,

                    atas_nama: rekening.atas_nama,

                    urutan: index + 1

                };

            })

        );

        jumlahRekening.textContent =
            daftarRekening.length + ' rekening';

    }


    /* =====================================
       RENDER TABEL REKENING
    ===================================== */

    function renderTabelRekening() {

        tabelRekening.innerHTML = '';

        if (daftarRekening.length === 0) {

            tabelRekening.innerHTML =
                tampilanRekeningKosong;

            sinkronisasiRekening();

            return;

        }


        daftarRekening.forEach(function (rekening, index) {

            const baris = document.createElement('tr');


            // NOMOR URUT

            const kolomNo = document.createElement('td');

            kolomNo.textContent = index + 1;


            // NAMA BANK

            const kolomBank = document.createElement('td');

            kolomBank.textContent = rekening.nama_bank;


            // NOMOR REKENING

            const kolomNomor = document.createElement('td');

            kolomNomor.textContent =
                rekening.nomor_rekening;


            // ATAS NAMA

            const kolomNama = document.createElement('td');

            kolomNama.textContent = rekening.atas_nama;


            // KOLOM AKSI

            const kolomAksi = document.createElement('td');

            const aksi = document.createElement('div');

            aksi.className =
                'invoice-rekening-row-actions';


            // TOMBOL EDIT

            const tombolEdit = document.createElement('button');

            tombolEdit.type = 'button';

            tombolEdit.className =
                'invoice-btn-edit-rekening';

            tombolEdit.innerHTML = `
    <svg xmlns="http://www.w3.org/2000/svg"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.8"
         stroke-linecap="round"
         stroke-linejoin="round"
         aria-hidden="true">

        <path d="m16 3 5 5"/>
        <path d="M4 20l4-1 13-13-4-4L4 15z"/>

    </svg>

    <span>Edit</span>
`;

            tombolEdit.addEventListener('click', function () {

                editRekening(index);

            });


            // TOMBOL HAPUS

            const tombolHapus = document.createElement('button');

            tombolHapus.type = 'button';

            tombolHapus.className =
                'invoice-btn-hapus-rekening';

            tombolHapus.innerHTML = `
    <svg xmlns="http://www.w3.org/2000/svg"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.8"
         stroke-linecap="round"
         stroke-linejoin="round"
         aria-hidden="true">

        <path d="M3 6h18"/>
        <path d="M8 6V4h8v2"/>
        <path d="M5 6l1 14h12l1-14"/>
        <path d="M10 10v6"/>
        <path d="M14 10v6"/>

    </svg>

    <span>Hapus</span>
`;

            tombolHapus.addEventListener('click', function () {

                hapusRekening(index);

            });


            aksi.appendChild(tombolEdit);

            aksi.appendChild(tombolHapus);

            kolomAksi.appendChild(aksi);


            baris.appendChild(kolomNo);

            baris.appendChild(kolomBank);

            baris.appendChild(kolomNomor);

            baris.appendChild(kolomNama);

            baris.appendChild(kolomAksi);


            tabelRekening.appendChild(baris);

        });


        sinkronisasiRekening();

    }


    /* =====================================
       TAMBAH DAN SIMPAN PERUBAHAN REKENING
    ===================================== */

    tombolTambahRekening.addEventListener('click', function () {

        hapusPesanRekening();


        const bank = namaBank.value.trim();

        const nomor = nomorRekening.value.trim();

        const pemilik = atasNama.value.trim();


        // VALIDASI NAMA BANK

        if (!bank) {

            tampilkanPesanRekening(
                'Nama Bank wajib diisi.'
            );

            namaBank.focus();

            return;

        }


        // VALIDASI NOMOR REKENING

        if (!nomor) {

            tampilkanPesanRekening(
                'Nomor Rekening wajib diisi.'
            );

            nomorRekening.focus();

            return;

        }


        // VALIDASI FORMAT NOMOR REKENING

        if (!/^[0-9]+$/.test(nomor)) {

            tampilkanPesanRekening(
                'Nomor Rekening hanya boleh berisi angka.'
            );

            nomorRekening.focus();

            return;

        }


        // VALIDASI ATAS NAMA

        if (!pemilik) {

            tampilkanPesanRekening(
                'Atas Nama wajib diisi.'
            );

            atasNama.focus();

            return;

        }


        // CEGAH REKENING DUPLIKAT

        const rekeningDuplikat = daftarRekening.some(

            function (rekening, index) {

                return (

                    index !== indexEditRekening &&

                    rekening.nama_bank.toLowerCase() ===
                        bank.toLowerCase() &&

                    rekening.nomor_rekening === nomor

                );

            }

        );


        if (rekeningDuplikat) {

            tampilkanPesanRekening(
                'Rekening tersebut sudah ada dalam daftar.'
            );

            nomorRekening.focus();

            return;

        }


        const rekeningBaru = {

            nama_bank: bank,

            nomor_rekening: nomor,

            atas_nama: pemilik

        };


        // TAMBAH ATAU SIMPAN PERUBAHAN

        if (indexEditRekening === null) {

            daftarRekening.push(rekeningBaru);

        } else {

            daftarRekening[indexEditRekening] =
                rekeningBaru;

        }


        renderTabelRekening();

        resetFormRekening();

        namaBank.focus();

    });


    /* =====================================
       EDIT REKENING
    ===================================== */

    function editRekening(index) {

        const rekening = daftarRekening[index];

        if (!rekening) return;


        indexEditRekening = index;


        namaBank.value = rekening.nama_bank;

        nomorRekening.value = rekening.nomor_rekening;

        atasNama.value = rekening.atas_nama;


        judulRekening.textContent =
            'Edit Rekening Pembayaran';

        labelTambahRekening.textContent =
            'Simpan Perubahan';

        ikonTambahRekening.textContent = '✓';

        tombolBatalRekening.hidden = false;


        hapusPesanRekening();

        namaBank.focus();

    }


    /* =====================================
       BATAL EDIT REKENING
    ===================================== */

    tombolBatalRekening.addEventListener('click', function () {

        resetFormRekening();

    });


    /* =====================================
   HAPUS REKENING
===================================== */

async function hapusRekening(index) {

    const rekening = daftarRekening[index];

    if (!rekening) return;


    /* =====================================
       KONFIRMASI HAPUS
    ===================================== */

    const konfirmasi = await Swal.fire({

        title: 'Hapus Rekening?',

        text:
            'Apakah Anda yakin ingin menghapus rekening ' +
            rekening.nama_bank +
            ' dari daftar pembayaran?',

        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#dc2626',

        cancelButtonColor: '#64748b',

        confirmButtonText: 'Ya, Hapus',

        cancelButtonText: 'Batal',

        reverseButtons: true,

        focusCancel: true,

        allowOutsideClick: false,

        allowEscapeKey: true

    });


    if (!konfirmasi.isConfirmed) return;


    /* =====================================
       PROSES HAPUS REKENING
    ===================================== */

    daftarRekening.splice(index, 1);

    resetFormRekening();

    renderTabelRekening();


    /* =====================================
       NOTIFIKASI BERHASIL
    ===================================== */

    await Swal.fire({

        icon: 'success',

        title: 'Berhasil!',

        text: 'Rekening berhasil dihapus dari daftar pembayaran.',

        showConfirmButton: false,

        timer: 1500,

        timerProgressBar: true

    });

}


    /* =====================================
       INISIALISASI REKENING
    ===================================== */

    renderTabelRekening();

});
import Swal from 'sweetalert2';
import flatpickr from 'flatpickr';
import { Indonesian } from 'flatpickr/dist/l10n/id.js';
import 'flatpickr/dist/flatpickr.min.css';
/* =========================================
   FORM ASET PEMBUKUAN
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formTambahAset') || document.getElementById('formEditAset');
    const modeEdit = form?.id === 'formEditAset';

    if (!form) {
        return;
    }

    const akun = document.getElementById('asetAkun');

    const kelompok = document.getElementById(
        'asetKelompokTampilan'
    );

    const tanggal = document.getElementById(
        'asetTanggalPerolehan'
    );

    const tahun = document.getElementById(
        'asetTahunPerolehan'
    );

    const nilai = document.getElementById(
        'asetNilaiPerolehan'
    );


    /* =========================================
       KELOMPOK ASET OTOMATIS
    ========================================= */

    const labelKelompok = {
        kas: 'Kas',
        bank: 'Bank',
        setara_kas: 'Setara Kas',
        investasi: 'Investasi',
        tanah_bangunan: 'Tanah dan Bangunan',
        kendaraan: 'Kendaraan',
        peralatan: 'Peralatan dan Inventaris',
        lainnya: 'Aset Lainnya'
    };

    function perbaruiKelompok() {

        const pilihan = akun.options[akun.selectedIndex];

        const kode = pilihan?.dataset.kelompok || '';

        kelompok.value = labelKelompok[kode] || '';

    }

    akun.addEventListener('change', perbaruiKelompok);

    perbaruiKelompok();


    /* =========================================
   FORMAT TANGGAL DAN TAHUN PEROLEHAN
========================================= */

const tanggalISO = document.getElementById(
    'asetTanggalPerolehanISO'
);

function perbaruiTanggalPerolehan() {

    const angka = tanggal.value
        .replace(/\D/g, '')
        .slice(0, 8);

    const bagian = [
        angka.slice(0, 2),
        angka.slice(2, 4),
        angka.slice(4, 8)
    ].filter(Boolean);

    tanggal.value = bagian.join('-');

    tanggalISO.value = '';

    tanggal.setCustomValidity('');

    if (!angka) {

        tahun.readOnly = false;

        return;

    }

    tahun.value = '';
    tahun.readOnly = true;

    if (angka.length !== 8) {

        tanggal.setCustomValidity(
            'Masukkan tanggal dengan format dd-mm-yyyy.'
        );

        return;

    }

    const hari = Number(angka.slice(0, 2));
    const bulan = Number(angka.slice(2, 4));
    const tahunInput = Number(angka.slice(4, 8));

    const pemeriksaan = new Date(0);

    pemeriksaan.setFullYear(
        tahunInput,
        bulan - 1,
        hari
    );

    const tanggalValid =
        tahunInput >= 1 &&
        pemeriksaan.getFullYear() === tahunInput &&
        pemeriksaan.getMonth() === bulan - 1 &&
        pemeriksaan.getDate() === hari;

    if (!tanggalValid) {

        tanggal.setCustomValidity(
            'Tanggal perolehan tidak valid.'
        );

        return;

    }

    const formatISO =
        angka.slice(4, 8) + '-' +
        angka.slice(2, 4) + '-' +
        angka.slice(0, 2);

    if (formatISO > tanggal.dataset.max) {

        tanggal.setCustomValidity(
            'Tanggal perolehan tidak boleh melebihi hari ini.'
        );

        return;

    }

    tanggalISO.value = formatISO;

    tahun.value = tahunInput;

}

tanggal.addEventListener('input', function () {

    perbaruiTanggalPerolehan();

    if (!tanggal.value) {

        tahun.value = '';
        tahun.readOnly = false;

    }

});

tanggal.addEventListener('blur', function () {
    tanggal.reportValidity();
});

flatpickr(tanggal, {
    locale: Indonesian,
    dateFormat: 'd-m-Y',
    allowInput: true,
    disableMobile: true,
    maxDate: new Date(),

    onChange: function () {
        perbaruiTanggalPerolehan();
    },

    onClose: function () {
        perbaruiTanggalPerolehan();
    }
});

perbaruiTanggalPerolehan();




    /* =========================================
       FORMAT NOMINAL RUPIAH
    ========================================= */

    nilai.addEventListener('input', function () {

        const bersih = nilai.value.replace(/[^\d,]/g, '');

        const bagian = bersih.split(',');

        const angka = bagian[0].slice(0, 18);

        const desimal = bagian.slice(1).join('').slice(0, 2);

        const format = angka.replace(
            /\B(?=(\d{3})+(?!\d))/g,
            '.'
        );

        nilai.value = bagian.length > 1
            ? (format || '0') + ',' + desimal
            : format;

    });


    /* =========================================
   PENYIMPANAN ASET
========================================= */

const tombolSimpan = document.getElementById(
    'asetSimpan'
);

const kodeAset = document.getElementById(
    'asetKode'
);

const namaAset = document.getElementById(
    'asetNama'
);

if (modeEdit) nilai.dispatchEvent(new Event('input'));
const snapshot = () => JSON.stringify(Array.from(new FormData(form)).filter(([k]) => k !== 'alasan'));
const dataAwal = snapshot();
let sedangKonfirmasi = false;

let sedangMenyimpan = false;

let perluMuatUlang = false;


/* =========================================
   STATUS TOMBOL SIMPAN
========================================= */

function perbaruiStatusForm() {

    const peruntukan = form.querySelector(
        'input[name="peruntukan"]:checked'
    );

    tombolSimpan.disabled =

        sedangKonfirmasi ||

        sedangMenyimpan ||

        perluMuatUlang ||

        !kodeAset.value.trim() ||

        !namaAset.value.trim() ||

        !akun.value ||

        !peruntukan ||

        (modeEdit && (!form.elements.alasan.value.trim() || snapshot() === dataAwal)) ||
        !form.checkValidity();

}

form.addEventListener(
    'input',
    perbaruiStatusForm
);

form.addEventListener(
    'change',
    perbaruiStatusForm
);

perbaruiStatusForm();


/* =========================================
   PROSES SUBMIT
========================================= */

form.addEventListener('submit', async function (event) {

    event.preventDefault();

    if (
        sedangKonfirmasi ||
        sedangMenyimpan ||
        perluMuatUlang
    ) {
        return;
    }

    perbaruiTanggalPerolehan();

    if (!form.reportValidity()) {
        return;
    }

    if (
        !kodeAset.value.trim() ||
        !namaAset.value.trim()
    ) {
        return;
    }

    sedangKonfirmasi = true;

    perbaruiStatusForm();

    let konfirmasi;

    try {

        konfirmasi = await Swal.fire({

            title: modeEdit ? 'Simpan Perubahan?' : 'Simpan Aset?',

            text: modeEdit ? 'Perubahan akan dicatat dalam riwayat aset.' : 'Data aset akan didaftarkan ke Pembukuan.',

            icon: 'question',

            showCancelButton: true,

            confirmButtonText: 'Ya, Simpan',

            cancelButtonText: 'Batal',

            confirmButtonColor: '#1e293b',

            reverseButtons: true

        });

    } finally {

        sedangKonfirmasi = false;

        perbaruiStatusForm();

    }

    if (!konfirmasi?.isConfirmed) {
        return;
    }

    perbaruiTanggalPerolehan();

    if (!form.reportValidity()) {
        return;
    }


    // DATA FORMULIR

    const formData = new FormData(form);

    const kodeDikirim = kodeAset.value.trim();

    const tujuan = new URL(
        form.action,
        window.location.origin
    );

    if (tujuan.origin !== window.location.origin) {
        return;
    }

    sedangMenyimpan = true;

    perbaruiStatusForm();

    tombolSimpan.textContent = 'Menyimpan...';

    const kontrolForm = Array.from(
        form.elements
    ).filter(function (elemen) {

        return elemen !== tombolSimpan &&
            !elemen.disabled;

    });

    kontrolForm.forEach(function (elemen) {

        elemen.disabled = true;

    });


    try {

        const response = await fetch(tujuan.href, {

            method: 'POST',

            headers: {

                'Accept': 'application/json',

                'X-Requested-With': 'XMLHttpRequest'

            },

            credentials: 'same-origin',

            redirect: 'error',

            body: formData

        });


        const hasil = await response.json();


        if (response.status === 409) {
            perluMuatUlang = true;
            await Swal.fire('Data Telah Berubah', 'Muat ulang halaman sebelum mengedit kembali.', 'warning');
            return;
        }
        // VALIDASI BACKEND

        if (response.status === 422) {

            const pesan = Object.values(
                hasil.errors || {}
            ).flat().join('\n');

            await Swal.fire({

                title: 'Data Belum Valid',

                text: pesan ||
                    'Periksa kembali data aset.',

                icon: 'warning'

            });

            return;

        }


        // VERIFIKASI PENYIMPANAN

        if (

            response.status !== (modeEdit ? 200 : 201) ||
            (modeEdit && hasil.data?.id !== Number(document.getElementById('asetEditId').value)) ||

            hasil.success !== true ||

            !Number.isInteger(hasil.data?.id) ||

            hasil.data.id <= 0 ||

            hasil.data.kode_aset !== kodeDikirim ||

            typeof hasil.redirect !== 'string'

        ) {

            throw new Error(
                'Penyimpanan belum terverifikasi.'
            );

        }

        const redirect = new URL(
            hasil.redirect,
            window.location.origin
        );

        if (
            redirect.origin !== window.location.origin ||
            redirect.pathname !== (modeEdit ? tujuan.pathname.replace(/\/\d+$/, '') : tujuan.pathname)
        ) {

            throw new Error(
                'Tujuan pengalihan tidak valid.'
            );

        }

        perluMuatUlang = true;


        // NOTIFIKASI BERHASIL

        await Swal.fire({

            title: 'Berhasil',

            text: modeEdit ? 'Perubahan aset berhasil disimpan.' : 'Aset berhasil disimpan.',

            icon: 'success',

            confirmButtonText: 'OK',

            confirmButtonColor: '#1e293b',

            allowOutsideClick: false,

            allowEscapeKey: false

        });

        window.location.assign(redirect.href);


    } catch (error) {

        perluMuatUlang = true;

        await Swal.fire({

            title: 'Penyimpanan Belum Terverifikasi',

            text: 'Periksa Daftar Aset sebelum mencoba menyimpan kembali untuk menghindari pencatatan ganda.',

            icon: 'warning',

            confirmButtonText: 'OK'

        });

    } finally {

        sedangMenyimpan = false;

        kontrolForm.forEach(function (elemen) {

            elemen.disabled = false;

        });

        tombolSimpan.textContent = modeEdit ? 'Simpan Perubahan' : 'Simpan Aset';

        perbaruiStatusForm();

    }

});

});
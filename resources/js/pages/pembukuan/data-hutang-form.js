import Swal from 'sweetalert2';

import flatpickr from 'flatpickr';

import { Indonesian } from 'flatpickr/dist/l10n/id.js';

import 'flatpickr/dist/flatpickr.min.css';


document.addEventListener('DOMContentLoaded', function () {


    /* =========================================
       01. NOTIFIKASI DASHBOARD
    ========================================= */

    const notifikasiSukses = document.querySelector(
        '.data-hutang-notifikasi-sukses'
    );

    if (notifikasiSukses) {

        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: notifikasiSukses.textContent.trim(),
            confirmButtonColor: '#294b78',
            confirmButtonText: 'OK'
        });

    }


    /* =========================================
       02. REFERENSI FORMULIR
    ========================================= */

    const form = document.getElementById(
        'formTambahDataHutang'
    );

    if (!form) {
        return;
    }

    const tanggal = document.getElementById(
        'dataHutangTanggal'
    );

    const akun = document.getElementById(
        'dataHutangAkun'
    );

    const kreditur = document.getElementById(
        'dataHutangKreditur'
    );

    const uraian = document.getElementById(
        'dataHutangUraian'
    );

    const jatuhTempo = document.getElementById(
        'dataHutangJatuhTempo'
    );

    const nominalTampilan = document.getElementById(
        'dataHutangNominalTampilan'
    );

    const nominal = document.getElementById(
        'dataHutangNominal'
    );

    const ringkasan = document.getElementById(
        'dataHutangRingkasan'
    );

    const tombolSimpan = document.getElementById(
        'dataHutangBtnSimpan'
    );

    const notifikasiError = document.getElementById(
        'dataHutangFormNotifikasiError'
    );


    let sedangKonfirmasi = false;

    let sedangMenyimpan = false;
    /* =========================================
       02A. INISIALISASI KALENDER FLATPICKR
    ========================================= */

    const kalenderTanggal = flatpickr(tanggal, {

        locale: Indonesian,

        dateFormat: 'Y-m-d',

        altInput: true,

        altFormat: 'd-m-Y',

        altInputClass: 'data-hutang-form-input-tanggal',

        allowInput: false,

        disableMobile: true,

        minDate: '1900-01-01',

        maxDate: '9999-12-31',

    });


    const kalenderJatuhTempo = flatpickr(jatuhTempo, {

        locale: Indonesian,

        dateFormat: 'Y-m-d',

        altInput: true,

        altFormat: 'd-m-Y',

        altInputClass: 'data-hutang-form-input-tanggal',

        allowInput: false,

        disableMobile: true,

        minDate: '1900-01-01',

        maxDate: '9999-12-31',

    });


    kalenderTanggal.altInput.id =
        'dataHutangTanggalTampilan';

    kalenderJatuhTempo.altInput.id =
        'dataHutangJatuhTempoTampilan';


    form.querySelector(
        'label[for="dataHutangTanggal"]'
    ).htmlFor = 'dataHutangTanggalTampilan';


    form.querySelector(
        'label[for="dataHutangJatuhTempo"]'
    ).htmlFor = 'dataHutangJatuhTempoTampilan';


    kalenderTanggal.altInput.placeholder =
        'dd-mm-yyyy';

    kalenderJatuhTempo.altInput.placeholder =
        'dd-mm-yyyy';

    /* =========================================
       03. FORMAT NOMINAL RUPIAH
    ========================================= */
function formatRibuan(nilai) {

    return nilai.replace(
        /\B(?=(\d{3})+(?!\d))/g,
        '.'
    );

}
    function formatNominalAwal(nilai) {

    if (!/^\d{1,16}(?:\.\d{1,2})?$/.test(nilai)) {

        return '';

    }

    const bagian = nilai.split('.');

    const angka = formatRibuan(bagian[0]);

    return bagian.length > 1
        ? angka + ',' + bagian[1]
        : angka;

}


    /* =========================================
       04. NORMALISASI NOMINAL
    ========================================= */

    function perbaruiNominal() {

        nominalTampilan.setCustomValidity('');

        const nilai = nominalTampilan.value.trim();

        const nilaiBersih = nilai.replace(/\./g, '');

        if (nilaiBersih === '') {

            nominal.value = '';

            ringkasan.textContent = 'Rp 0';

            return;

        }


        if (!/^\d{1,16}(?:,\d{0,2})?$/.test(nilaiBersih)) {

            nominal.value = '';

            ringkasan.textContent = 'Rp 0';

            nominalTampilan.setCustomValidity(
                'Masukkan nominal yang valid, maksimal 16 digit dan 2 angka desimal.'
            );

            return;

        }


        const bagian = nilaiBersih.split(',');

        const angkaUtuh = bagian[0].replace(
            /^0+(?=\d)/,
            ''
        );

        const desimal = bagian[1] ?? '';

        const angkaTampilan = formatRibuan(angkaUtuh);


        nominalTampilan.value = bagian.length > 1

            ? angkaTampilan + ',' + desimal

            : angkaTampilan;


        nominal.value = desimal !== ''

            ? angkaUtuh + '.' + desimal

            : angkaUtuh;


       ringkasan.textContent =
    'Rp ' + nominalTampilan.value;


        if (bagian.length > 1 && desimal === '') {

            nominalTampilan.setCustomValidity(
                'Lengkapi angka desimal setelah koma.'
            );

            return;

        }


        if (!/[1-9]/.test(angkaUtuh + desimal)) {

            nominalTampilan.setCustomValidity(
                'Nominal hutang harus lebih besar dari nol.'
            );

        }

    }


    /* =========================================
       05. VALIDASI TANGGAL
    ========================================= */

        function perbaruiTanggal() {

        const tanggalMinimum =
            tanggal.value || '1900-01-01';


        if (
            tanggal.value &&
            jatuhTempo.value &&
            jatuhTempo.value < tanggal.value
        ) {

            kalenderJatuhTempo.clear(false);

        }


        kalenderJatuhTempo.set(
            'minDate',
            tanggalMinimum
        );

    }


    /* =========================================
       06. STATUS TOMBOL SIMPAN
    ========================================= */

    function perbaruiStatusForm() {

        kreditur.setCustomValidity(

            kreditur.value.trim() === ''

                ? 'Nama kreditur wajib diisi.'

                : ''

        );

        uraian.setCustomValidity(

            uraian.value.trim() === ''

                ? 'Uraian hutang wajib diisi.'

                : ''

        );


        tombolSimpan.disabled =

    sedangKonfirmasi ||

    sedangMenyimpan ||

    !form.checkValidity() ||

    tanggal.value === '' ||

    nominal.value === '';
    }


    /* =========================================
       07. EVENT FORMULIR
    ========================================= */

    nominalTampilan.addEventListener(
        'input',
        function () {

            perbaruiNominal();

            perbaruiStatusForm();

        }
    );


    tanggal.addEventListener(
        'change',
        function () {

            perbaruiTanggal();

            perbaruiStatusForm();

        }
    );


    jatuhTempo.addEventListener(
        'change',
        function () {

            perbaruiTanggal();

            perbaruiStatusForm();

        }
    );


    form.addEventListener(
        'input',
        perbaruiStatusForm
    );

    form.addEventListener(
        'change',
        perbaruiStatusForm
    );


    /* =========================================
       08. KONFIRMASI PENYIMPANAN
    ========================================= */

    form.addEventListener(
        'submit',
        async function (event) {

            event.preventDefault();


            if (sedangKonfirmasi || sedangMenyimpan) {

                return;

            }


            perbaruiNominal();

            perbaruiTanggal();

            perbaruiStatusForm();


            if (
    !form.reportValidity() ||
    tanggal.value === '' ||
    nominal.value === ''
) {

    return;

}


            sedangKonfirmasi = true;

            perbaruiStatusForm();


            try {

                const namaAkun = akun.options[
                    akun.selectedIndex
                ].textContent.trim();


                const hasil = await Swal.fire({

                    icon: 'question',

                    title: 'Simpan Data Hutang?',

                    text:
                        'Akun: ' + namaAkun +
                        '\nKreditur: ' + kreditur.value.trim() +
                        '\nNominal: ' + ringkasan.textContent.trim(),

                    showCancelButton: true,

                    confirmButtonText: 'Ya, Simpan',

                    cancelButtonText: 'Batal',

                    confirmButtonColor: '#294b78',

                    cancelButtonColor: '#64748b',

                    reverseButtons: true,

                    focusCancel: true

                });


                if (!hasil.isConfirmed) {

                    return;

                }


                sedangMenyimpan = true;

                perbaruiStatusForm();

                tombolSimpan.textContent = 'Menyimpan...';


                Swal.fire({

                    title: 'Menyimpan Data Hutang',

                    text: 'Mohon tunggu sebentar.',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    showConfirmButton: false,

                    didOpen: function () {

                        Swal.showLoading();

                    }

                });


                HTMLFormElement.prototype.submit.call(form);


            } catch (error) {

                sedangMenyimpan = false;

                tombolSimpan.textContent =
                    'Simpan Data Hutang';


                Swal.fire({

                    icon: 'warning',

                    title: 'Penyimpanan Belum Terverifikasi',

                    text: 'Periksa kembali daftar Data Hutang sebelum mencoba menyimpan ulang.',

                    confirmButtonColor: '#294b78'

                });


            } finally {

                sedangKonfirmasi = false;

                perbaruiStatusForm();

            }

        }
    );


    /* =========================================
       09. INISIALISASI FORMULIR
    ========================================= */

    nominalTampilan.value = formatNominalAwal(
        nominal.value
    );

    perbaruiNominal();

    perbaruiTanggal();

    perbaruiStatusForm();


    /* =========================================
       10. NOTIFIKASI VALIDASI BACKEND
    ========================================= */

    if (notifikasiError) {

        Swal.fire({

            icon: 'warning',

            title: 'Data Belum Valid',

            text: 'Periksa kembali data yang ditandai pada formulir.',

            confirmButtonColor: '#294b78',

            confirmButtonText: 'OK'

        });

    }


    /* =========================================
       11. PEMULIHAN HALAMAN DARI BROWSER CACHE
    ========================================= */

    window.addEventListener(
        'pageshow',
        function (event) {

            if (!event.persisted) {

                return;

            }

            sedangKonfirmasi = false;

            sedangMenyimpan = false;

            tombolSimpan.textContent =
                'Simpan Data Hutang';

            Swal.close();

            perbaruiNominal();

            perbaruiTanggal();

            perbaruiStatusForm();

        }
    );

});
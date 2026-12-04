import Swal from 'sweetalert2';

import flatpickr from 'flatpickr';

import { Indonesian } from 'flatpickr/dist/l10n/id.js';

import 'flatpickr/dist/flatpickr.min.css';


document.addEventListener('DOMContentLoaded', function () {


    /* =========================================
       01. NOTIFIKASI DASHBOARD
    ========================================= */

    const notifikasiSukses = document.querySelector(
        '.data-piutang-notifikasi-sukses'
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
        'formTambahDataPiutang'
    );

    if (!form) {
        return;
    }

    const tanggal = document.getElementById(
        'dataPiutangTanggal'
    );

    const akun = document.getElementById(
        'dataPiutangAkun'
    );

    const debitur = document.getElementById(
        'dataPiutangDebitur'
    );

    const uraian = document.getElementById(
        'dataPiutangUraian'
    );

    const jatuhTempo = document.getElementById(
        'dataPiutangJatuhTempo'
    );

    const nominalTampilan = document.getElementById(
        'dataPiutangNominalTampilan'
    );

    const nominal = document.getElementById(
        'dataPiutangNominal'
    );

    const ringkasan = document.getElementById(
        'dataPiutangRingkasan'
    );

    const tombolSimpan = document.getElementById(
        'dataPiutangBtnSimpan'
    );

    const notifikasiError = document.getElementById(
        'dataPiutangFormNotifikasiError'
    );


    const employee = document.getElementById('kasbonEmployee');
    const employeeField = document.getElementById('kasbonEmployeeField');
    const lawan = document.getElementById('akun_lawan_id');
    if (employee && employeeField && lawan) {
        let sebelumnyaKasbon = false;
        function sinkronKasbon() {
            const kasbon = akun.selectedOptions[0]?.dataset.kode === '1850';
            employeeField.hidden = !kasbon;
            employeeField.style.display = kasbon ? '' : 'none';
            employee.disabled = !kasbon;
            employee.required = kasbon;
            debitur.readOnly = kasbon;
            if (kasbon) {
                debitur.value = employee.selectedOptions[0]?.dataset.nama || '';
            } else if (sebelumnyaKasbon) {
                debitur.value = '';
                employee.value = '';
            }
            for (const option of lawan.options) {
                option.disabled = kasbon && !!option.value && !['1110','1120'].includes(option.dataset.kode);
            }
            if (lawan.selectedOptions[0]?.disabled) lawan.value = '';
            sebelumnyaKasbon = kasbon;
        }
        akun.addEventListener('change', sinkronKasbon);
        employee.addEventListener('change', () => {
            sinkronKasbon();
            debitur.dispatchEvent(new Event('input', {bubbles:true}));
        });
        sinkronKasbon();
    }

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

        altInputClass: 'data-piutang-form-input-tanggal',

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

        altInputClass: 'data-piutang-form-input-tanggal',

        allowInput: false,

        disableMobile: true,

        minDate: '1900-01-01',

        maxDate: '9999-12-31',

    });


    kalenderTanggal.altInput.id =
        'dataPiutangTanggalTampilan';

    kalenderJatuhTempo.altInput.id =
        'dataPiutangJatuhTempoTampilan';


    form.querySelector(
        'label[for="dataPiutangTanggal"]'
    ).htmlFor = 'dataPiutangTanggalTampilan';


    form.querySelector(
        'label[for="dataPiutangJatuhTempo"]'
    ).htmlFor = 'dataPiutangJatuhTempoTampilan';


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
                'Nominal piutang harus lebih besar dari nol.'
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

        debitur.setCustomValidity(

            debitur.value.trim() === ''

                ? 'Nama debitur wajib diisi.'

                : ''

        );

        uraian.setCustomValidity(

            uraian.value.trim() === ''

                ? 'Uraian piutang wajib diisi.'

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

                    title: 'Simpan Data Piutang?',

                    text:
                        'Akun: ' + namaAkun +
                        '\nDebitur: ' + debitur.value.trim() +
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

                    title: 'Menyimpan Data Piutang',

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
                    'Simpan Data Piutang';


                Swal.fire({

                    icon: 'warning',

                    title: 'Penyimpanan Belum Terverifikasi',

                    text: 'Periksa kembali daftar Data Piutang sebelum mencoba menyimpan ulang.',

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
                'Simpan Data Piutang';

            Swal.close();

            perbaruiNominal();

            perbaruiTanggal();

            perbaruiStatusForm();

        }
    );

});
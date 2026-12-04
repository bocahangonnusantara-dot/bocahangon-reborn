
import Swal from 'sweetalert2';

import flatpickr from 'flatpickr';

import { Indonesian } from 'flatpickr/dist/l10n/id.js';

import 'flatpickr/dist/flatpickr.min.css';


document.addEventListener('DOMContentLoaded', function () {

    /* =========================================
       01. REFERENSI FORMULIR
    ========================================= */

    const form = document.getElementById(
        'formPembayaranDataHutang'
    );

    if (!form) {
        return;
    }

    const tanggal = document.getElementById(
        'dataHutangPembayaranTanggal'
    );

    const nominalTampilan = document.getElementById(
        'dataHutangPembayaranNominalTampilan'
    );

    const nominal = document.getElementById(
        'dataHutangPembayaranNominal'
    );

    const ringkasanNominal = document.getElementById(
        'dataHutangPembayaranRingkasanNominal'
    );

    const ringkasanSesudah = document.getElementById(
        'dataHutangPembayaranRingkasanSesudah'
    );

    const progress = document.getElementById(
        'dataHutangPembayaranProgress'
    );

    const persentase = document.getElementById(
        'dataHutangPembayaranPersentase'
    );

    const statusForm = document.getElementById(
        'dataHutangPembayaranStatusForm'
    );

    const tombolSimpan = document.getElementById(
        'dataHutangPembayaranBtnSimpan'
    );

    const notifikasiError = document.getElementById(
        'dataHutangPembayaranNotifikasiError'
    );


    /* =========================================
       02. KONFIGURASI DATA AWAL
    ========================================= */

    const tanggalHutang =
        form.dataset.tanggalHutang;

    const tanggalHariIni =
        form.dataset.tanggalHariIni;

    // Penyimpanan pembayaran hutang diaktifkan.

const penyimpananAktif = true;

    let sedangKonfirmasi = false;

    let sedangMenyimpan = false;


    /* =========================================
       03. FORMAT DAN PRESISI NOMINAL
    ========================================= */

    function formatRibuan(angka) {

        return angka.replace(
            /\B(?=(\d{3})+(?!\d))/g,
            '.'
        );

    }


    function normalisasiNominal(nilai) {

        const teks = String(nilai ?? '').trim();

        if (!/^\d{1,16}(?:\.\d{1,2})?$/.test(teks)) {

            return null;

        }

        const bagian = teks.split('.');

        const angkaUtuh = bagian[0].replace(
            /^0+(?=\d)/,
            ''
        );

        const desimal = (bagian[1] ?? '')
            .padEnd(2, '0');

        return angkaUtuh + '.' + desimal;

    }


    function nominalKeSatuanTerkecil(nilai) {

        const hasil = normalisasiNominal(nilai);

        if (hasil === null) {

            return null;

        }

        const bagian = hasil.split('.');

        return (

            BigInt(bagian[0]) * 100n

            + BigInt(bagian[1])

        );

    }


    function formatRupiah(nilai) {

    if (nilai === null) {

        return '—';

    }

    const negatif = nilai < 0n;

    const absolut = negatif
        ? -nilai
        : nilai;

    const angkaUtuh = (
        absolut / 100n
    ).toString();

    const desimal = (
        absolut % 100n
    ).toString().padStart(2, '0');

    return (

        (negatif ? '-Rp ' : 'Rp ')

        + formatRibuan(angkaUtuh)

        + (desimal === '00'
            ? ''
            : ',' + desimal)

    );

}


    function formatNominalAwal(nilai) {

    const hasil = normalisasiNominal(nilai);

    if (hasil === null) {

        return '';

    }

    const bagian = hasil.split('.');

    return (

        formatRibuan(bagian[0])

        + (bagian[1] === '00'
            ? ''
            : ',' + bagian[1])

    );

}

    /* =========================================
       04. DATA HUTANG PRESISI
    ========================================= */

    const nominalHutang =
        nominalKeSatuanTerkecil(
            form.dataset.nominalHutang
        );

    const totalPembayaran =
        nominalKeSatuanTerkecil(
            form.dataset.totalPembayaran
        );

    const sisaHutang =
        nominalKeSatuanTerkecil(
            form.dataset.sisaHutang
        );


    const dataHutangValid =

        nominalHutang !== null

        && totalPembayaran !== null

        && sisaHutang !== null

        && nominalHutang > 0n

        && totalPembayaran >= 0n

        && sisaHutang > 0n

        && nominalHutang - totalPembayaran
            === sisaHutang;


    /* =========================================
       05. INISIALISASI KALENDER
    ========================================= */

    const kalenderPembayaran = flatpickr(
        tanggal,
        {

            locale: Indonesian,

            dateFormat: 'Y-m-d',

            altInput: true,

            altFormat: 'd-m-Y',

            altInputClass:
                'data-hutang-form-input-tanggal',

            allowInput: false,

            disableMobile: true,

            minDate: tanggalHutang,

            maxDate: tanggalHariIni,

            onChange: function () {

                perbaruiStatusForm();

            },

        }
    );


    kalenderPembayaran.altInput.id =
        'dataHutangPembayaranTanggalTampilan';

    kalenderPembayaran.altInput.placeholder =
        'dd-mm-yyyy';

    form.querySelector(
        'label[for="dataHutangPembayaranTanggal"]'
    ).htmlFor =
        'dataHutangPembayaranTanggalTampilan';


    /* =========================================
       06. NORMALISASI INPUT PEMBAYARAN
    ========================================= */

    function perbaruiNominal() {

        nominalTampilan.setCustomValidity('');

        const nilaiBersih = nominalTampilan.value

            .trim()

            .replace(/\./g, '');


        if (nilaiBersih === '') {

            nominal.value = '';

            return;

        }


        if (!/^\d{1,16}(?:,\d{0,2})?$/.test(nilaiBersih)) {

            nominal.value = '';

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


        nominalTampilan.value = bagian.length > 1

            ? formatRibuan(angkaUtuh) + ',' + desimal

            : formatRibuan(angkaUtuh);


        if (bagian.length > 1 && desimal === '') {

            nominal.value = '';

            nominalTampilan.setCustomValidity(
                'Lengkapi angka desimal setelah koma.'
            );

            return;

        }


        nominal.value = normalisasiNominal(

            desimal !== ''

                ? angkaUtuh + '.' + desimal

                : angkaUtuh

        ) ?? '';


        const nilaiPembayaran =
            nominalKeSatuanTerkecil(
                nominal.value
            );


        if (

            nilaiPembayaran === null

            || nilaiPembayaran <= 0n

        ) {

            nominalTampilan.setCustomValidity(
                'Nominal pembayaran harus lebih besar dari nol.'
            );

            return;

        }


        if (

            !dataHutangValid

            || nilaiPembayaran > sisaHutang

        ) {

            nominalTampilan.setCustomValidity(
                'Nominal pembayaran tidak boleh melebihi sisa hutang.'
            );

        }

    }


    /* =========================================
       07. HITUNG PROGRES PELUNASAN
    ========================================= */

    function perbaruiProgress(total) {

        if (!dataHutangValid) {

            progress.value = 0;

            persentase.textContent = '—';

            return;

        }


        const basisPoin =

            total * 10000n

            / nominalHutang;


        const persen = Math.min(

            100,

            Number(basisPoin) / 100

        );


        progress.value = persen;

        persentase.textContent =

            persen.toLocaleString('id-ID', {

                maximumFractionDigits: 2,

            })

            + '%';


        progress.style.accentColor =

            persen === 100

                ? '#16a34a'

                : '#294b78';

    }


    /* =========================================
       08. RINGKASAN PEMBAYARAN
    ========================================= */

    function perbaruiRingkasan() {

        const nilaiPembayaran =
            nominalKeSatuanTerkecil(
                nominal.value
            );


        if (!dataHutangValid) {

            ringkasanNominal.textContent = '—';

            ringkasanSesudah.textContent = '—';

            perbaruiProgress(0n);

            return;

        }


        if (nominalTampilan.value.trim() === '') {

            ringkasanNominal.textContent =
                formatRupiah(0n);

            ringkasanSesudah.textContent =
                formatRupiah(sisaHutang);

            perbaruiProgress(totalPembayaran);

            return;

        }


        if (

            nilaiPembayaran === null

            || nilaiPembayaran <= 0n

            || nilaiPembayaran > sisaHutang

        ) {

            ringkasanNominal.textContent = '—';

            ringkasanSesudah.textContent = '—';

            perbaruiProgress(totalPembayaran);

            return;

        }


        const sisaSesudah =

            sisaHutang - nilaiPembayaran;


        const totalSesudah =

            totalPembayaran + nilaiPembayaran;


        ringkasanNominal.textContent =
            formatRupiah(nilaiPembayaran);

        ringkasanSesudah.textContent =
            formatRupiah(sisaSesudah);

        perbaruiProgress(totalSesudah);

    }


    /* =========================================
       09. VALIDASI FORMULIR
    ========================================= */

    function validasiFormulir() {

        const nilaiPembayaran =
            nominalKeSatuanTerkecil(
                nominal.value
            );


        const tanggalValid =

            /^\d{4}-\d{2}-\d{2}$/.test(
                tanggal.value
            )

            && tanggal.value >= tanggalHutang

            && tanggal.value <= tanggalHariIni;


        return (

            dataHutangValid

            && form.checkValidity()

            && tanggalValid

            && nilaiPembayaran !== null

            && nilaiPembayaran > 0n

            && nilaiPembayaran <= sisaHutang

        );

    }


    /* =========================================
       10. STATUS FORMULIR
    ========================================= */

    function perbaruiStatusForm() {

        perbaruiRingkasan();


        const nilaiPembayaran =
            nominalKeSatuanTerkecil(
                nominal.value
            );


        const dataValid =
            validasiFormulir();


        statusForm.style.color = '';

        statusForm.style.backgroundColor = '';

        statusForm.style.borderColor = '';


        if (!dataHutangValid) {

            statusForm.textContent =
                'Data hutang tidak valid. Muat ulang halaman.';

        } else if (nominalTampilan.value.trim() === '') {

            statusForm.textContent =
                'Masukkan nominal pembayaran untuk menghitung hasil pelunasan hutang.';

        } else if (!dataValid) {

            statusForm.textContent =

                nominalTampilan.validationMessage

                || 'Periksa kembali kelengkapan data pembayaran.';

            statusForm.style.color = '#b91c1c';

            statusForm.style.backgroundColor = '#fef2f2';

            statusForm.style.borderColor = '#fecaca';

        } else if (nilaiPembayaran === sisaHutang) {

            statusForm.textContent =
                'Status setelah pembayaran: Lunas.';

            statusForm.style.color = '#166534';

            statusForm.style.backgroundColor = '#f0fdf4';

            statusForm.style.borderColor = '#bbf7d0';

        } else {

            statusForm.textContent =
                'Status setelah pembayaran: Dibayar Sebagian.';

            statusForm.style.color = '#294b78';

            statusForm.style.backgroundColor = '#eff6ff';

            statusForm.style.borderColor = '#bfdbfe';

        }


        tombolSimpan.disabled =

            !penyimpananAktif

            || !dataValid

            || sedangKonfirmasi

            || sedangMenyimpan;

    }


    /* =========================================
       11. EVENT FORMULIR
    ========================================= */

    nominalTampilan.addEventListener(

        'input',

        function () {

            perbaruiNominal();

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
       12. SNAPSHOT FORMULIR
    ========================================= */

    function ambilSnapshotFormulir() {

        return JSON.stringify(

            Array.from(
                new FormData(form).entries()
            )

        );

    }


    /* =========================================
       13. KONFIRMASI PENYIMPANAN
    ========================================= */

    form.addEventListener(

        'submit',

        async function (event) {

            event.preventDefault();


            if (

                !penyimpananAktif

                || sedangKonfirmasi

                || sedangMenyimpan

            ) {

                return;

            }


            perbaruiNominal();

            perbaruiStatusForm();


            if (

                !validasiFormulir()

                || !form.reportValidity()

            ) {

                return;

            }


            sedangKonfirmasi = true;

            perbaruiStatusForm();


            try {

                const snapshot =
                    ambilSnapshotFormulir();

                const nilaiPembayaran =
                    nominalKeSatuanTerkecil(
                        nominal.value
                    );

                const sisaSesudah =
                    sisaHutang - nilaiPembayaran;


                const hasil = await Swal.fire({

                    icon: 'question',

                    title: 'Simpan Pembayaran Hutang?',

                    text:

                        'Pembayaran sebesar '

                        + formatRupiah(nilaiPembayaran)

                        + '. Sisa hutang setelah pembayaran: '

                        + formatRupiah(sisaSesudah)

                        + '. Pembayaran akan dicatat dalam riwayat aktivitas.',

                    showCancelButton: true,

                    confirmButtonText: 'Ya, Simpan',

                    cancelButtonText: 'Batal',

                    confirmButtonColor: '#294b78',

                    cancelButtonColor: '#64748b',

                    reverseButtons: true,

                    focusCancel: true,

                });


                if (!hasil.isConfirmed) {

                    return;

                }


                perbaruiNominal();


                if (

                    !validasiFormulir()

                    || ambilSnapshotFormulir() !== snapshot

                ) {

                    return;

                }


                sedangMenyimpan = true;

                perbaruiStatusForm();

                tombolSimpan.textContent =
                    'Menyimpan...';


                Swal.fire({

                    title: 'Menyimpan Pembayaran',

                    text: 'Mohon tunggu sebentar.',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    showConfirmButton: false,

                    didOpen: function () {

                        Swal.showLoading();

                    },

                });


                HTMLFormElement.prototype.submit.call(
                    form
                );


            } catch (error) {

                sedangMenyimpan = false;

                tombolSimpan.textContent =
                    'Simpan Pembayaran';


                Swal.fire({

                    icon: 'warning',

                    title: 'Penyimpanan Belum Terverifikasi',

                    text: 'Periksa kembali Detail Hutang sebelum mencoba menyimpan ulang.',

                    confirmButtonColor: '#294b78',

                });


            } finally {

                sedangKonfirmasi = false;

                perbaruiStatusForm();

            }

        }

    );


    /* =========================================
       14. INISIALISASI FORMULIR
    ========================================= */

    nominalTampilan.value = formatNominalAwal(
        nominal.value
    );

    perbaruiNominal();

    perbaruiStatusForm();


    /* =========================================
       15. NOTIFIKASI VALIDASI BACKEND
    ========================================= */

    if (notifikasiError) {

        Swal.fire({

            icon: 'warning',

            title: 'Data Pembayaran Belum Valid',

            text: 'Periksa kembali pesan validasi pada formulir pembayaran.',

            confirmButtonColor: '#294b78',

            confirmButtonText: 'OK',

        });

    }


    /* =========================================
       16. PEMULIHAN BROWSER CACHE
    ========================================= */

    window.addEventListener(

        'pageshow',

        function (event) {

            if (!event.persisted) {

                return;

            }


            if (sedangMenyimpan) {

                window.location.reload();

                return;

            }


            sedangKonfirmasi = false;

            sedangMenyimpan = false;

            tombolSimpan.textContent =
                'Simpan Pembayaran';

            Swal.close();

            perbaruiNominal();

            perbaruiStatusForm();

        }

    );

});

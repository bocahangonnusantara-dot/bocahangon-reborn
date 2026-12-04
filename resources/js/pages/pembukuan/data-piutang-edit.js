import Swal from 'sweetalert2';

import flatpickr from 'flatpickr';

import { Indonesian } from 'flatpickr/dist/l10n/id.js';

import 'flatpickr/dist/flatpickr.min.css';


document.addEventListener('DOMContentLoaded', function () {

    /* =========================================
       01. REFERENSI FORMULIR
    ========================================= */

    const form = document.getElementById(
        'formEditDataPiutang'
    );

    if (!form) {
        return;
    }

    const akun = document.getElementById(
        'dataPiutangEditAkun'
    );

    const debitur = document.getElementById(
        'dataPiutangEditDebitur'
    );

    const uraian = document.getElementById(
        'dataPiutangEditUraian'
    );

    const alasan = document.getElementById(
        'dataPiutangEditAlasan'
    );

    const jatuhTempo = document.getElementById(
        'dataPiutangEditJatuhTempo'
    );

    const tombolKosongkan = document.getElementById(
        'dataPiutangEditHapusJatuhTempo'
    );

    const nominalTampilan = document.getElementById(
        'dataPiutangEditNominalTampilan'
    );

    const nominal = document.getElementById(
        'dataPiutangEditNominal'
    );

    const ringkasanNominal = document.getElementById(
        'dataPiutangEditRingkasanNominal'
    );

    const ringkasanPenerimaan = document.getElementById(
        'dataPiutangEditRingkasanPenerimaan'
    );

    const ringkasanSisa = document.getElementById(
        'dataPiutangEditRingkasanSisa'
    );

    const statusPerubahan = document.getElementById(
        'dataPiutangEditStatusPerubahan'
    );

    const tombolSimpan = document.getElementById(
        'dataPiutangEditBtnSimpan'
    );

    const notifikasiError = document.getElementById(
        'dataPiutangEditNotifikasiError'
    );


    /* =========================================
       02. KONFIGURASI DAN DATA AWAL
    ========================================= */

    const dataAwal = JSON.parse(
        form.dataset.awal
    );

    const sudahAdaPenerimaan =
        form.dataset.sudahAdaPenerimaan === '1';

    const tanggalPiutang =
        form.dataset.tanggalPiutang;

    const totalPenerimaan =
        form.dataset.totalPenerimaan || '0.00';


    // Backend update Data Piutang sudah tersedia.


const penyimpananAktif = true;

    let sedangKonfirmasi = false;

    let sedangMenyimpan = false;


    /* =========================================
       03. INISIALISASI KALENDER
    ========================================= */

    const kalenderJatuhTempo = flatpickr(
        jatuhTempo,
        {
            locale: Indonesian,

            dateFormat: 'Y-m-d',

            altInput: true,

            altFormat: 'd-m-Y',

            altInputClass:
                'data-piutang-form-input-tanggal',

            allowInput: false,

            disableMobile: true,

            minDate: tanggalPiutang,

            maxDate: '9999-12-31',
        }
    );


    kalenderJatuhTempo.altInput.id =
        'dataPiutangEditJatuhTempoTampilan';

    kalenderJatuhTempo.altInput.placeholder =
        'dd-mm-yyyy';

    form.querySelector(
        'label[for="dataPiutangEditJatuhTempo"]'
    ).htmlFor =
        'dataPiutangEditJatuhTempoTampilan';


    /* =========================================
       04. FORMAT DAN PRESISI NOMINAL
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


    const penerimaanPresisi =
        nominalKeSatuanTerkecil(totalPenerimaan);


    /* =========================================
       05. NORMALISASI INPUT NOMINAL
    ========================================= */

    function perbaruiNominal() {

        nominalTampilan.setCustomValidity('');

        if (sudahAdaPenerimaan) {

            nominal.value = normalisasiNominal(
                dataAwal.nominal_piutang
            ) ?? '';

            nominalTampilan.value =
                formatNominalAwal(nominal.value);

            return;

        }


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


        const nilaiPresisi =
            nominalKeSatuanTerkecil(nominal.value);


        if (nilaiPresisi === null || nilaiPresisi <= 0n) {

            nominalTampilan.setCustomValidity(
                'Nominal piutang harus lebih besar dari nol.'
            );

        }

    }


    /* =========================================
       06. RINGKASAN PIUTANG
    ========================================= */

    function perbaruiRingkasan() {

        const nilaiNominal =
            nominalKeSatuanTerkecil(nominal.value);


        ringkasanNominal.textContent =
            formatRupiah(nilaiNominal);


        ringkasanPenerimaan.textContent =
            formatRupiah(penerimaanPresisi);


        if (

            nilaiNominal === null

            || penerimaanPresisi === null

            || nilaiNominal < penerimaanPresisi

        ) {

            ringkasanSisa.textContent = '—';

            return;

        }


        const sisaPiutang =
            nilaiNominal - penerimaanPresisi;


        ringkasanSisa.textContent =
            formatRupiah(sisaPiutang);

    }


    /* =========================================
       07. DETEKSI PERUBAHAN DATA
    ========================================= */

    function normalisasiTeks(nilai) {

        return String(nilai ?? '')

            .replace(/\r\n?/g, '\n')

            .trim();

    }


    function ambilDataFormulir() {

        const dataForm = new FormData(form);

        return {

            akun_id: normalisasiTeks(
                dataForm.get('akun_id')
            ),

            nama_debitur: normalisasiTeks(
                dataForm.get('nama_debitur')
            ),

            kontak_debitur: normalisasiTeks(
                dataForm.get('kontak_debitur')
            ),

            alamat_debitur: normalisasiTeks(
                dataForm.get('alamat_debitur')
            ),

            uraian: normalisasiTeks(
                dataForm.get('uraian')
            ),

            nomor_referensi: normalisasiTeks(
                dataForm.get('nomor_referensi')
            ),

            tanggal_jatuh_tempo: normalisasiTeks(
                dataForm.get('tanggal_jatuh_tempo')
            ),

            nominal_piutang: normalisasiNominal(
                dataForm.get('nominal_piutang')
            ),

            keterangan: normalisasiTeks(
                dataForm.get('keterangan')
            ),

        };

    }


    const labelPerubahan = {

        akun_id: 'Akun Piutang',

        nama_debitur: 'Nama Debitur',

        kontak_debitur: 'Kontak',

        alamat_debitur: 'Alamat',

        uraian: 'Uraian Piutang',

        nomor_referensi: 'Nomor Referensi',

        tanggal_jatuh_tempo: 'Tanggal Jatuh Tempo',

        nominal_piutang: 'Nominal Piutang',

        keterangan: 'Keterangan',

    };


    function ambilDaftarPerubahan() {

        const dataSekarang = ambilDataFormulir();

        return Object.keys(labelPerubahan).filter(

            function (field) {

                if (field === 'nominal_piutang') {

                    return (

                        normalisasiNominal(
                            dataAwal[field]
                        )

                        !== dataSekarang[field]

                    );

                }

                return (

                    normalisasiTeks(dataAwal[field])

                    !== dataSekarang[field]

                );

            }

        );

    }


    /* =========================================
       08. VALIDASI FORMULIR
    ========================================= */

    function validasiFormulir() {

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


        alasan.setCustomValidity(

            alasan.value.trim() === ''

                ? 'Alasan perubahan wajib diisi.'

                : ''

        );


        const nilaiNominal =
            nominalKeSatuanTerkecil(nominal.value);


        const tanggalValid =

            jatuhTempo.value === ''

            || (

                /^\d{4}-\d{2}-\d{2}$/.test(
                    jatuhTempo.value
                )

                && jatuhTempo.value >= tanggalPiutang

                && jatuhTempo.value <= '9999-12-31'

            );


        return (

            form.checkValidity()

            && akun.value !== ''

            && tanggalValid

            && nilaiNominal !== null

            && nilaiNominal > 0n

            && penerimaanPresisi !== null

            && nilaiNominal >= penerimaanPresisi

        );

    }


    /* =========================================
       09. STATUS PERUBAHAN DAN TOMBOL
    ========================================= */

    function perbaruiStatusForm() {

        perbaruiRingkasan();

        const perubahan =
            ambilDaftarPerubahan();

        const adaPerubahan =
            perubahan.length > 0;

        const dataValid =
            validasiFormulir();


        tombolKosongkan.disabled =

            jatuhTempo.value === ''

            || sedangKonfirmasi

            || sedangMenyimpan;


        statusPerubahan.classList.remove(

            'is-berubah',

            'is-belum-valid'

        );


        if (!adaPerubahan) {

            statusPerubahan.textContent =
                'Belum ada perubahan data.';

        } else {

            statusPerubahan.classList.add(
                'is-berubah'
            );

            statusPerubahan.textContent =

                perubahan.length

                + ' bagian data berubah: '

                + perubahan.map(

                    field => labelPerubahan[field]

                ).join(', ')

                + '.';


            if (alasan.value.trim() === '') {

                statusPerubahan.classList.add(
                    'is-belum-valid'
                );

                statusPerubahan.textContent +=
                    ' Alasan perubahan wajib diisi.';

            } else if (!dataValid) {

                statusPerubahan.classList.add(
                    'is-belum-valid'
                );

                statusPerubahan.textContent +=
                    ' Periksa kembali kelengkapan data.';

            } else if (!penyimpananAktif) {

                statusPerubahan.textContent +=
                    ' Penyimpanan belum diaktifkan.';

            }

        }


        tombolSimpan.disabled =

            !penyimpananAktif

            || !adaPerubahan

            || !dataValid

            || sedangKonfirmasi

            || sedangMenyimpan;

    }


    /* =========================================
       10. EVENT FORMULIR
    ========================================= */

    nominalTampilan.addEventListener(

        'input',

        function () {

            perbaruiNominal();

            perbaruiStatusForm();

        }

    );


    tombolKosongkan.addEventListener(

        'click',

        function () {

            kalenderJatuhTempo.clear();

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
       11. KONFIRMASI PENYIMPANAN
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

                || ambilDaftarPerubahan().length === 0

            ) {

                return;

            }


            sedangKonfirmasi = true;

            perbaruiStatusForm();


            try {

                const perubahan =
                    ambilDaftarPerubahan();

                const snapshotKonfirmasi =
                    JSON.stringify(ambilDataFormulir());

                const alasanKonfirmasi =
                    alasan.value.trim();


                const hasil = await Swal.fire({

                    icon: 'question',

                    title: 'Simpan Perubahan Piutang?',

                    text:

                        'Data yang berubah: '

                        + perubahan.map(

                            field => labelPerubahan[field]

                        ).join(', ')

                        + '. Perubahan akan dicatat dalam riwayat aktivitas.',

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

                    || JSON.stringify(
                        ambilDataFormulir()
                    ) !== snapshotKonfirmasi

                    || alasan.value.trim() !== alasanKonfirmasi

                ) {

                    return;

                }


                sedangMenyimpan = true;

                perbaruiStatusForm();

                tombolSimpan.textContent =
                    'Menyimpan...';


                Swal.fire({

                    title: 'Menyimpan Perubahan',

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
                    'Simpan Perubahan';


                Swal.fire({

                    icon: 'warning',

                    title: 'Penyimpanan Belum Terverifikasi',

                    text: 'Periksa kembali Detail Piutang sebelum mencoba menyimpan ulang.',

                    confirmButtonColor: '#294b78',

                });


            } finally {

                sedangKonfirmasi = false;

                perbaruiStatusForm();

            }

        }

    );


    /* =========================================
       12. INISIALISASI FORMULIR
    ========================================= */

    nominalTampilan.value = formatNominalAwal(
        nominal.value
    );

    perbaruiNominal();

    perbaruiStatusForm();


    /* =========================================
       13. NOTIFIKASI VALIDASI BACKEND
    ========================================= */

    if (notifikasiError) {

        Swal.fire({

            icon: 'warning',

            title: 'Data Belum Valid',

            text: 'Periksa kembali data yang ditandai pada formulir.',

            confirmButtonColor: '#294b78',

            confirmButtonText: 'OK',

        });

    }


    /* =========================================
       14. PEMULIHAN BROWSER CACHE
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
                'Simpan Perubahan';


            Swal.close();

            perbaruiNominal();

            perbaruiStatusForm();

        }

    );

});

import flatpickr from 'flatpickr';
import 'flatpickr/dist/flatpickr.min.css';
import Swal from 'sweetalert2';


/* =========================================
   FORMULIR EDIT KWITANSI
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formEditKwitansi');

    if (!form) return;


    /* =====================================
       BAGIAN A.1 - REFERENSI ELEMEN
    ===================================== */

    const inputTanggal =
        document.getElementById('kwitansiEditTanggal');

    const inputDiterimaDari =
        document.getElementById('kwitansiEditDiterimaDari');

    const inputMetode =
        document.getElementById('kwitansiEditMetodePembayaran');

    const inputKeterangan =
        document.getElementById('kwitansiEditKeterangan');

    const inputAlasan =
        document.getElementById('kwitansiEditAlasan');

    const inputVersiData =
        document.getElementById('kwitansiEditVersiData');

    const tombolSimpan =
        document.getElementById('kwitansiEditSimpan');

    const validasiForm =
        document.getElementById('kwitansiEditValidasiForm');


    /* =====================================
       BAGIAN A.2 - ELEMEN PESAN VALIDASI
    ===================================== */

    const pesanTanggal =
        document.getElementById('kwitansiEditPesanTanggal');

    const pesanDiterimaDari =
        document.getElementById('kwitansiEditPesanDiterimaDari');

    const pesanMetode =
        document.getElementById('kwitansiEditPesanMetode');

    const pesanKeterangan =
        document.getElementById('kwitansiEditPesanKeterangan');

    const pesanAlasan =
        document.getElementById('kwitansiEditPesanAlasan');


    /* =====================================
       BAGIAN A.3 - PEMERIKSAAN ELEMEN
    ===================================== */

    const elemenWajib = [
        inputTanggal,
        inputDiterimaDari,
        inputMetode,
        inputKeterangan,
        inputAlasan,
        inputVersiData,
        tombolSimpan,
        validasiForm,
        pesanTanggal,
        pesanDiterimaDari,
        pesanMetode,
        pesanKeterangan,
        pesanAlasan
    ];

    if (elemenWajib.some(elemen => !elemen)) {

        console.error(
            'Elemen formulir Edit Kwitansi tidak lengkap.'
        );

        return;

    }


    /* =====================================
       BAGIAN A.4 - BATAS TANGGAL
    ===================================== */

    const tanggalMinimum =
        inputTanggal.getAttribute('min');

    const tanggalMaksimum =
        inputTanggal.getAttribute('max');


    /* =====================================
       BAGIAN A.5 - DATA AWAL KWITANSI
    ===================================== */

    const dataAwal = Object.freeze({

        tanggal_kwitansi:
            inputTanggal.value,

        diterima_dari:
            inputDiterimaDari.value.trim(),

        metode_pembayaran:
            inputMetode.value,

        keterangan:
            inputKeterangan.value.trim()

    });


    /* =====================================
       BAGIAN A.6 - STATUS PENYIMPANAN
    ===================================== */

    let sedangMenyimpan = false;


    /* =====================================
       BAGIAN A.7 - INISIALISASI FLATPICKR
    ===================================== */

    const kalenderTanggal = flatpickr(inputTanggal, {

        dateFormat: 'Y-m-d',

        altInput: true,

        altFormat: 'd-m-Y',

        defaultDate: dataAwal.tanggal_kwitansi,

        minDate: tanggalMinimum,

        maxDate: tanggalMaksimum,

        allowInput: false,

        disableMobile: true

    });


   
    /* =====================================
       BAGIAN B.1 - AMBIL DATA FORMULIR
    ===================================== */

    function ambilDataFormulir() {

        return {

            tanggal_kwitansi:
                inputTanggal.value,

            diterima_dari:
                inputDiterimaDari.value.trim(),

            metode_pembayaran:
                inputMetode.value,

            keterangan:
                inputKeterangan.value.trim(),

            alasan:
                inputAlasan.value.trim(),

            versi_data:
                inputVersiData.value

        };

    }


    /* =====================================
       BAGIAN B.2 - DETEKSI PERUBAHAN
    ===================================== */

    function deteksiPerubahan(data) {

        return (

            data.tanggal_kwitansi !==
                dataAwal.tanggal_kwitansi ||

            data.diterima_dari !==
                dataAwal.diterima_dari ||

            data.metode_pembayaran !==
                dataAwal.metode_pembayaran ||

            data.keterangan !==
                dataAwal.keterangan

        );

    }


    /* =====================================
       BAGIAN B.3 - PESAN VALIDASI INPUT
    ===================================== */

    function tampilkanPesanValidasi(
        input,
        elemenPesan,
        pesan = ''
    ) {

        elemenPesan.textContent = pesan;

        elemenPesan.dataset.status =
            pesan ? 'invalid' : '';

        if (pesan) {

            input.setAttribute(
                'aria-invalid',
                'true'
            );

        } else {

            input.removeAttribute(
                'aria-invalid'
            );

        }


        /* INPUT TAMPILAN FLATPICKR */

        if (
            input === inputTanggal &&
            kalenderTanggal.altInput
        ) {

            if (pesan) {

                kalenderTanggal.altInput.setAttribute(
                    'aria-invalid',
                    'true'
                );

            } else {

                kalenderTanggal.altInput.removeAttribute(
                    'aria-invalid'
                );

            }

        }

    }


    /* =====================================
       BAGIAN B.4 - RESET PESAN VALIDASI
    ===================================== */

    function resetPesanValidasi() {

        tampilkanPesanValidasi(
            inputTanggal,
            pesanTanggal
        );

        tampilkanPesanValidasi(
            inputDiterimaDari,
            pesanDiterimaDari
        );

        tampilkanPesanValidasi(
            inputMetode,
            pesanMetode
        );

        tampilkanPesanValidasi(
            inputKeterangan,
            pesanKeterangan
        );

        tampilkanPesanValidasi(
            inputAlasan,
            pesanAlasan
        );

    }


    /* =====================================
       BAGIAN B.5 - VALIDASI FORMULIR
    ===================================== */

    function validasiData(
        tampilkanPesan = false
    ) {

        const data = ambilDataFormulir();

        const errors = {};


        /* VALIDASI TANGGAL */

        if (!data.tanggal_kwitansi) {

            errors.tanggal_kwitansi =
                'Tanggal Kwitansi wajib diisi.';

        } else if (
            !/^\d{4}-\d{2}-\d{2}$/.test(
                data.tanggal_kwitansi
            )
        ) {

            errors.tanggal_kwitansi =
                'Format tanggal Kwitansi tidak valid.';

        } else if (
            data.tanggal_kwitansi < tanggalMinimum ||
            data.tanggal_kwitansi > tanggalMaksimum
        ) {

            errors.tanggal_kwitansi =
                'Tanggal harus berada dalam periode nomor Kwitansi.';

        }


        /* VALIDASI DITERIMA DARI */

        if (!data.diterima_dari) {

            errors.diterima_dari =
                'Diterima Dari wajib diisi.';

        } else if (
            data.diterima_dari.length > 255
        ) {

            errors.diterima_dari =
                'Diterima Dari maksimal 255 karakter.';

        }


        /* VALIDASI METODE PEMBAYARAN */

        if (
            !['tunai', 'transfer'].includes(
                data.metode_pembayaran
            )
        ) {

            errors.metode_pembayaran =
                'Metode pembayaran tidak valid.';

        }


        /* VALIDASI KETERANGAN */

        if (
            data.keterangan.length > 10000
        ) {

            errors.keterangan =
                'Keterangan maksimal 10.000 karakter.';

        }


        /* VALIDASI ALASAN PERUBAHAN */

        if (!data.alasan) {

            errors.alasan =
                'Alasan perubahan Kwitansi wajib diisi.';

        } else if (
            data.alasan.length > 10000
        ) {

            errors.alasan =
                'Alasan perubahan maksimal 10.000 karakter.';

        }


        /* VALIDASI VERSI DATA */

        if (
            !/^[a-f0-9]{64}$/.test(
                data.versi_data
            )
        ) {

            errors.versi_data =
                'Versi data Kwitansi tidak valid. Silakan buka kembali halaman Edit Kwitansi.';

        }


        /* TAMPILKAN PESAN VALIDASI */

        if (tampilkanPesan) {

            resetPesanValidasi();

            tampilkanPesanValidasi(
                inputTanggal,
                pesanTanggal,
                errors.tanggal_kwitansi
            );

            tampilkanPesanValidasi(
                inputDiterimaDari,
                pesanDiterimaDari,
                errors.diterima_dari
            );

            tampilkanPesanValidasi(
                inputMetode,
                pesanMetode,
                errors.metode_pembayaran
            );

            tampilkanPesanValidasi(
                inputKeterangan,
                pesanKeterangan,
                errors.keterangan
            );

            tampilkanPesanValidasi(
                inputAlasan,
                pesanAlasan,
                errors.alasan
            );

        }


        /* HASIL VALIDASI */

        const adaPerubahan =
            deteksiPerubahan(data);

        const dataValid =
            Object.keys(errors).length === 0;

        return {

            data,

            errors,

            adaPerubahan,

            dataValid,

            siapDisimpan:
                adaPerubahan && dataValid

        };

    }


    /* =====================================
       BAGIAN B.6 - PERBARUI STATUS FORM
    ===================================== */

    function perbaruiStatusForm(
        tampilkanPesan = false
    ) {

        const hasil =
            validasiData(tampilkanPesan);

        /* STATUS FORMULIR TERKUNCI */

        if (formulirTerkunci) {

            tombolSimpan.disabled = true;

            validasiForm.dataset.status =
                'belum_lengkap';

            validasiForm.textContent =
                'Silakan buka kembali halaman Edit Kwitansi sebelum melanjutkan.';

            return hasil;

        }


        /* STATUS SEDANG KONFIRMASI */

        if (sedangKonfirmasi) {

            tombolSimpan.disabled = true;

            return hasil;

        }

        /* STATUS SEDANG MENYIMPAN */

        if (sedangMenyimpan) {

            tombolSimpan.disabled = true;

            validasiForm.dataset.status =
                'belum_lengkap';

            validasiForm.textContent =
                'Sedang menyimpan perubahan Kwitansi...';

            return hasil;

        }


        /* STATUS TOMBOL SIMPAN */

        tombolSimpan.disabled =
            !hasil.siapDisimpan;


        /* VERSI DATA TIDAK VALID */

        if (hasil.errors.versi_data) {

            validasiForm.dataset.status =
                'belum_lengkap';

            validasiForm.textContent =
                hasil.errors.versi_data;

        }


        /* BELUM ADA PERUBAHAN */

        else if (!hasil.adaPerubahan) {

            validasiForm.dataset.status =
                'belum_lengkap';

            validasiForm.textContent =
                'Belum terdapat perubahan administratif Kwitansi.';

        }


        /* DATA BELUM VALID */

        else if (!hasil.dataValid) {

            validasiForm.dataset.status =
                'belum_lengkap';

            validasiForm.textContent =
                Object.values(hasil.errors)[0];

        }


        /* DATA SIAP DISIMPAN */

        else {

            validasiForm.dataset.status =
                'lengkap';

            validasiForm.textContent =
                'Data perubahan Kwitansi siap disimpan.';

        }

        return hasil;

    }


    /* =====================================
       BAGIAN B.7 - EVENT LISTENER
    ===================================== */

    inputTanggal.addEventListener(
        'change',
        function () {

            perbaruiStatusForm();

        }
    );


    inputDiterimaDari.addEventListener(
        'input',
        function () {

            perbaruiStatusForm();

        }
    );


    inputMetode.addEventListener(
        'change',
        function () {

            perbaruiStatusForm();

        }
    );


    inputKeterangan.addEventListener(
        'input',
        function () {

            perbaruiStatusForm();

        }
    );


    inputAlasan.addEventListener(
        'input',
        function () {

            perbaruiStatusForm();

        }
    );


    
    /* =====================================
       BAGIAN C.1 - STATUS KONFIRMASI
    ===================================== */

    let sedangKonfirmasi = false;
    let formulirTerkunci = false;


    /* =====================================
       BAGIAN C.2 - KONFIRMASI PENYIMPANAN
    ===================================== */

    async function konfirmasiPenyimpanan() {

        const hasilKonfirmasi = await Swal.fire({

            title: 'Simpan Perubahan Kwitansi?',

            text:
                'Perubahan administratif akan disimpan dan dicatat dalam riwayat Kwitansi. Nominal pembayaran, saldo Invoice, dan nomor Kwitansi tidak akan berubah.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonText:
                'Ya, Simpan Perubahan',

            cancelButtonText:
                'Batal',

            confirmButtonColor:
                '#303658',

            cancelButtonColor:
                '#6b7280',

            focusCancel: true,

            allowOutsideClick: false

        });

        return hasilKonfirmasi.isConfirmed;

    }


    /* =====================================
       BAGIAN C.3 - INDIKATOR PENYIMPANAN
    ===================================== */

    function tampilkanLoadingPenyimpanan() {

        Swal.fire({

            title: 'Menyimpan Perubahan...',

            text:
                'Mohon tunggu, sistem sedang menyimpan perubahan Kwitansi.',

            allowOutsideClick: false,

            allowEscapeKey: false,

            showConfirmButton: false,

            didOpen: function () {

                Swal.showLoading();

            }

        });

    }


    /* =====================================
       BAGIAN C.4 - PENGIRIMAN DATA AJAX
    ===================================== */

    async function kirimPerubahanKwitansi(data) {

        const formData = new FormData(form);


        /* DATA ADMINISTRATIF */

        formData.set(
            'tanggal_kwitansi',
            data.tanggal_kwitansi
        );

        formData.set(
            'diterima_dari',
            data.diterima_dari
        );

        formData.set(
            'metode_pembayaran',
            data.metode_pembayaran
        );

        formData.set(
            'keterangan',
            data.keterangan
        );

        formData.set(
            'alasan',
            data.alasan
        );

        formData.set(
            'versi_data',
            data.versi_data
        );


        /* REQUEST AJAX */

        const response = await fetch(form.action, {

            method: 'POST',

            headers: {

                'Accept':
                    'application/json',

                'X-Requested-With':
                    'XMLHttpRequest'

            },

            credentials: 'same-origin',

            body: formData

        });

        return response;

    }


    
    /* =====================================
       BAGIAN D.1 - KUNCI FORMULIR
    ===================================== */

    function kunciFormulir() {

        formulirTerkunci = true;

        tombolSimpan.disabled = true;

    }


    /* =====================================
       BAGIAN D.2 - VALIDASI BACKEND
    ===================================== */

    async function tanganiValidasiBackend(payload) {

        const errors = payload.errors || {};

        const daftarInput = {

            tanggal_kwitansi: [
                inputTanggal,
                pesanTanggal
            ],

            diterima_dari: [
                inputDiterimaDari,
                pesanDiterimaDari
            ],

            metode_pembayaran: [
                inputMetode,
                pesanMetode
            ],

            keterangan: [
                inputKeterangan,
                pesanKeterangan
            ],

            alasan: [
                inputAlasan,
                pesanAlasan
            ]

        };

        resetPesanValidasi();


        /* TAMPILKAN PESAN PADA INPUT */

        Object.entries(daftarInput).forEach(
            function ([nama, elemen]) {

                const pesan = errors[nama];

                if (pesan) {

                    tampilkanPesanValidasi(
                        elemen[0],
                        elemen[1],
                        Array.isArray(pesan)
                            ? pesan[0]
                            : String(pesan)
                    );

                }

            }
        );


        /* FORMULIR KEDALUWARSA */

        if (errors.versi_data) {

            kunciFormulir();

            await Swal.fire({

                icon: 'warning',

                title: 'Data Kwitansi Telah Berubah',

                text:
                    'Silakan buka kembali halaman Edit Kwitansi untuk memperoleh data terbaru.',

                confirmButtonText:
                    'Mengerti',

                confirmButtonColor:
                    '#303658'

            });

            return;

        }


        /* VALIDASI UMUM */

        const daftarPesan =
            Object.values(errors).flat();

        const pesan =
            daftarPesan.length > 0
                ? daftarPesan.join('\n')
                : payload.message ||
                  'Data perubahan Kwitansi tidak valid.';

        await Swal.fire({

            icon: 'warning',

            title: 'Validasi Gagal',

            text: pesan,

            confirmButtonColor:
                '#303658'

        });

    }


    /* =====================================
       BAGIAN D.3 - RESPONSE BERHASIL
    ===================================== */

    async function tanganiResponseBerhasil(payload) {

        kunciFormulir();

        const adaPerubahan =
            payload.data?.ada_perubahan === true;

        await Swal.fire({

            icon:
                adaPerubahan ? 'success' : 'info',

            title:
                adaPerubahan
                    ? 'Perubahan Berhasil Disimpan'
                    : 'Tidak Ada Perubahan',

            text:
                payload.message ||
                'Permintaan Edit Kwitansi telah diproses.',

            confirmButtonText:
                'OK',

            confirmButtonColor:
                '#303658',

            allowOutsideClick: false,

            allowEscapeKey: false

        });


        /* REDIRECT KE DAFTAR KWITANSI */

        const linkKembali =
            form.querySelector(
                '.kwitansi-btn-batal-simpan'
            );

        const tujuan = new URL(
            payload.redirect ||
            linkKembali.href,
            window.location.href
        );

        if (
            tujuan.origin ===
            window.location.origin
        ) {

            window.location.assign(tujuan.href);

        } else {

            window.location.assign(
                linkKembali.href
            );

        }

    }


    /* =====================================
       BAGIAN D.4 - PENANGANAN RESPONSE
    ===================================== */

    async function tanganiResponseBackend(response) {

        let payload = {};

        try {

            payload = await response.json();

        } catch {

            payload = {};

        }

        if (
            !payload ||
            typeof payload !== 'object'
        ) {

            payload = {};

        }


        /* RESPONSE BERHASIL */

        if (
            response.ok &&
            payload.success === true
        ) {

            await tanganiResponseBerhasil(
                payload
            );

            return;

        }


        /* VALIDASI BACKEND */

        if (response.status === 422) {

            await tanganiValidasiBackend(
                payload
            );

            return;

        }


        /* SESI LOGIN DAN CSRF */

        if (
            response.status === 401 ||
            response.status === 419
        ) {

            kunciFormulir();

            await Swal.fire({

                icon: 'warning',

                title: 'Sesi Telah Berakhir',

                text:
                    'Silakan periksa sesi login dan buka kembali halaman Edit Kwitansi.',

                confirmButtonColor:
                    '#303658'

            });

            return;

        }


        /* AKSES DITOLAK */

        if (response.status === 403) {

            kunciFormulir();

            await Swal.fire({

                icon: 'error',

                title: 'Akses Ditolak',

                text:
                    'Anda tidak memiliki izin untuk mengubah Kwitansi ini.',

                confirmButtonColor:
                    '#303658'

            });

            return;

        }


        /* KWITANSI TIDAK DITEMUKAN */

        if (response.status === 404) {

            kunciFormulir();

            await Swal.fire({

                icon: 'warning',

                title: 'Kwitansi Tidak Tersedia',

                text:
                    'Kwitansi tidak ditemukan atau sudah tidak dapat diubah.',

                confirmButtonColor:
                    '#303658'

            });

            return;

        }


        /* RESPONSE TIDAK TERDUGA */

        kunciFormulir();

        await Swal.fire({

            icon: 'error',

            title: 'Hasil Penyimpanan Belum Terverifikasi',

            text:
                'Sistem menerima response yang tidak sesuai. Periksa kembali data Kwitansi sebelum mencoba menyimpan ulang.',

            confirmButtonColor:
                '#303658'

        });

    }


    /* =====================================
       BAGIAN D.5 - EVENT SUBMIT FINAL
    ===================================== */

    form.addEventListener(
        'submit',
        async function (event) {

            event.preventDefault();


            /* PENCEGAHAN SUBMIT BERULANG */

            if (
                sedangMenyimpan ||
                sedangKonfirmasi ||
                formulirTerkunci
            ) {

                return;

            }


            /* VALIDASI FORMULIR */

            const hasil =
                perbaruiStatusForm(true);

            if (!hasil.siapDisimpan) {

                return;

            }


            /* KONFIRMASI PENYIMPANAN */

            sedangKonfirmasi = true;

            tombolSimpan.disabled = true;

            try {

                const dikonfirmasi =
                    await konfirmasiPenyimpanan();

                if (!dikonfirmasi) {

                    return;

                }

                sedangKonfirmasi = false;


                /* VALIDASI ULANG */

                const hasilTerakhir =
                    perbaruiStatusForm(true);

                if (!hasilTerakhir.siapDisimpan) {

                    return;

                }


                /* STATUS PENYIMPANAN */

                sedangMenyimpan = true;

                perbaruiStatusForm();

                tampilkanLoadingPenyimpanan();


                /* KIRIM DATA KE BACKEND */

                const response =
                    await kirimPerubahanKwitansi(
                        hasilTerakhir.data
                    );


                /* TANGANI RESPONSE */

                await tanganiResponseBackend(
                    response
                );

            } catch (error) {

                console.error(
                    'Kesalahan Edit Kwitansi:',
                    error
                );

                kunciFormulir();

                await Swal.fire({

                    icon: 'error',

                    title: 'Penyimpanan Belum Terverifikasi',

                    text:
                        'Terjadi gangguan koneksi atau kesalahan sistem. Periksa kembali data Kwitansi sebelum melakukan penyimpanan ulang.',

                    confirmButtonColor:
                        '#303658'

                });

            } finally {

                sedangKonfirmasi = false;

                sedangMenyimpan = false;

                perbaruiStatusForm();

            }

        }
    );


    /* =====================================
       BAGIAN B.9 - KONDISI AWAL FORMULIR
    ===================================== */

    resetPesanValidasi();

    perbaruiStatusForm();

});


import Swal from 'sweetalert2';

/* =========================================
   BUAT ORDER - PENYIMPANAN ORDER PEKERJAAN
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formBuatOrder');

    if (!form) return;

    const tombolSimpan =
        document.getElementById('orderSimpanOrder');

    if (!tombolSimpan) return;
    const modeEdit = form.dataset.mode === 'edit';


    /* =========================================
       01. DATA SEMENTARA ORDER
    ========================================= */

    let daftarLayanan = [];
    let daftarObjek = [];
    let daftarBiaya = [];
    let daftarPajak = [];

    let sedangMenyimpan = false;
    let sudahTersimpan = false;


    /* =========================================
       02. PENGUMPUL DATA LAYANAN
    ========================================= */

    document.addEventListener(
        'estimasi:layanan-berubah',
        function (event) {

            daftarLayanan =
                event.detail?.layanan || [];

        }
    );


    /* =========================================
       03. PENGUMPUL DATA OBJEK
    ========================================= */

    document.addEventListener(
        'estimasi:objek-berubah',
        function (event) {

            daftarObjek =
                event.detail?.objek || [];

        }
    );


    /* =========================================
       04. PENGUMPUL RINCIAN BIAYA
    ========================================= */

    document.addEventListener(
        'estimasi:biaya-berubah',
        function (event) {

            daftarBiaya =
                event.detail?.biaya || [];

        }
    );


    /* =========================================
       05. PENGUMPUL DATA PAJAK
    ========================================= */

    document.addEventListener(
        'estimasi:pajak-berubah',
        function (event) {

            daftarPajak =
                event.detail?.pajak || [];

        }
    );


    /* =========================================
       06. AMBIL NILAI FORMULIR
    ========================================= */

    function ambilNilai(id) {

        return form.querySelector(`#${id}`)?.value || '';

    }


    /* =========================================
       07. PROSES SIMPAN ORDER
    ========================================= */

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (
            sedangMenyimpan ||
            sudahTersimpan ||
            tombolSimpan.disabled
        ) return;


        // SUMBER DATA KLIEN

        const sumberKlien = form.querySelector(
            'input[name="sumber_klien"]:checked'
        )?.value || '';

        const klienManual = sumberKlien === 'manual';


        /* =====================================
           A. SUSUN DATA ORDER
        ===================================== */

        const dataOrder = {

            // INFORMASI ORDER

            tanggal_order:
                ambilNilai('tanggal_order'),

            estimasi_biaya_id:
                ambilNilai('estimasi_biaya_id') || null,

            dibuat_oleh:
                ambilNilai('dibuat_oleh'),


            // IDENTITAS KLIEN

            sumber_klien: sumberKlien,

            jenis_klien:
                ambilNilai('jenis_klien'),

            klien_id: klienManual
                ? null
                : ambilNilai('klien_id') || null,

            nama_klien: klienManual
                ? ambilNilai('nama_klien_manual').trim()
                : null,

            kontak_klien: klienManual
                ? ambilNilai('kontak_klien_manual')
                : null,

            email_klien: klienManual
                ? ambilNilai('email_klien_manual')
                : null,

            alamat_klien: klienManual
                ? ambilNilai('alamat_klien_manual')
                : null,


            // DATA PEKERJAAN

            layanan: daftarLayanan,

            objek: daftarObjek,

            rincian: daftarBiaya,

            pajak: daftarPajak,


            // CATATAN ORDER

            catatan:
                ambilNilai('catatan'),

        };


        /* =====================================
           B. VALIDASI AWAL FORMULIR
        ===================================== */

        let pesanValidasi = '';

        if (!dataOrder.tanggal_order) {

            pesanValidasi =
                'Tanggal Order wajib diisi.';

        } else if (
            sumberKlien === 'terdaftar' &&
            !dataOrder.klien_id
        ) {

            pesanValidasi =
                'Silakan pilih klien terdaftar.';

        } else if (
            klienManual &&
            !dataOrder.nama_klien
        ) {

            pesanValidasi =
                'Nama calon klien wajib diisi.';

        } else if (daftarLayanan.length === 0) {

            pesanValidasi =
                'Tambahkan minimal satu layanan.';

        } else if (daftarBiaya.length === 0) {

            pesanValidasi =
                'Lengkapi rincian biaya layanan.';

        }

        if (pesanValidasi) {

            await Swal.fire({

                icon: 'warning',

                title: 'Data Order Belum Lengkap',

                text: pesanValidasi,

                confirmButtonColor: '#30365f',

            });

            return;

        }


        /* =====================================
           C. KIRIM DATA KE CONTROLLER
        ===================================== */

        sedangMenyimpan = true;

        tombolSimpan.disabled = true;

        tombolSimpan.textContent = modeEdit
    ? 'Menyimpan Perubahan...'
    : 'Menyimpan Order...';

        try {

            const response = await fetch(
    modeEdit
        ? form.dataset.updateUrl
        : form.dataset.storeUrl,
    {
        method: modeEdit ? 'PUT' : 'POST',

                    headers: {

                        'Content-Type': 'application/json',

                        'Accept': 'application/json',

                        'X-CSRF-TOKEN':
                            form.querySelector(
                                'input[name="_token"]'
                            )?.value || '',

                    },

                    credentials: 'same-origin',

                    body: JSON.stringify(dataOrder),

                }
            );


            /* =================================
               D. PERIKSA RESPONS CONTROLLER
            ================================= */

            const hasil = await response.json()
                .catch(() => null);

            if (response.status === 422) {

                const daftarError = Object.values(
                    hasil?.errors || {}
                ).flat();

                throw new Error(

                    daftarError.length
                        ? daftarError.join('\n')
                        : hasil?.message ||
                          'Validasi data Order gagal.'

                );

            }

            if (response.status === 419) {

                throw new Error(
                    'Sesi telah berakhir. Silakan login kembali.'
                );

            }

            if (
                !response.ok ||
                !hasil?.success
            ) {

                throw new Error(
                    hasil?.message && response.status < 500
                        ? hasil.message
                        : 'Penyimpanan belum dapat dikonfirmasi. Periksa dashboard sebelum mencoba kembali.'
                );

            }


            /* =================================
               E. PENYIMPANAN BERHASIL
            ================================= */

            sudahTersimpan = true;

            tombolSimpan.textContent = 'Order Tersimpan';

            ambilNomorOrder(hasil.nomor_order);

            await Swal.fire({

                icon: 'success',

                title: modeEdit
    ? 'Perubahan Order Berhasil Disimpan'
    : 'Order Berhasil Disimpan',

                text:
                    'Nomor Order: ' +
                    hasil.nomor_order,

                confirmButtonText: 'OK',

                confirmButtonColor: '#30365f',

                allowOutsideClick: false,

                allowEscapeKey: false,

            });


            /* =================================
               F. KEMBALI KE DASHBOARD
            ================================= */

            window.location.assign(
                hasil.redirect_url ||
                form.dataset.indexUrl
            );


        } catch (error) {

            console.error(
                'Gagal mengonfirmasi penyimpanan Order:',
                error
            );

            await Swal.fire({

                icon: 'error',

                title: 'Penyimpanan Order Bermasalah',

                text: error.message,

                confirmButtonText: 'OK',

                confirmButtonColor: '#30365f',

            });

        } finally {

            sedangMenyimpan = false;

            if (!sudahTersimpan) {

                tombolSimpan.disabled = false;

                tombolSimpan.textContent = modeEdit
    ? 'Simpan Perubahan'
    : 'Simpan Order';

            }

        }

    });


    /* =========================================
       08. TAMPILKAN NOMOR ORDER
    ========================================= */

    function ambilNomorOrder(nomor) {

        const inputNomor =
            form.querySelector('#nomor_order');

        if (inputNomor) {

            inputNomor.value = nomor || '';

        }

    }

});
import Swal from 'sweetalert2';

/* =========================================
   HAPUS ASET PEMBUKUAN
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    let sedangKonfirmasi = false;
    let sedangMenghapus = false;


    /* =========================================
       PENGAMANAN TAMPILAN HTML
    ========================================= */

    function escapeHtml(nilai) {

        const elemen = document.createElement('div');

        elemen.textContent = String(nilai ?? '');

        return elemen.innerHTML;

    }


    /* =========================================
       TOMBOL HAPUS ASET
    ========================================= */

    document.addEventListener('click', async function (event) {

        const tombol = event.target.closest(
            '.pembukuan-aset-btn-hapus'
        );

        if (
            !tombol ||
            tombol.disabled ||
            sedangKonfirmasi ||
            sedangMenghapus
        ) {
            return;
        }


        // IDENTITAS ASET

        const id = tombol.dataset.id;
        const kode = tombol.dataset.kode;
        const nama = tombol.dataset.nama;
        const nilai = tombol.dataset.nilai;
        const versiData = tombol.dataset.versiData;
        const url = tombol.dataset.url;

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.content;


        // VALIDASI IDENTITAS DAN URL

        let urlValid = false;

        try {

            urlValid = Boolean(url) &&
                new URL(url, window.location.href).origin
                    === window.location.origin;

        } catch {

            urlValid = false;

        }

        if (
            !/^[1-9]\d*$/.test(id || '') ||
            !kode ||
            !nama ||
            !urlValid ||
            !csrfToken ||
            !/^[a-f0-9]{64}$/.test(versiData || '')
        ) {

            await Swal.fire({
                icon: 'error',
                title: 'Data Tidak Valid',
                text: 'Muat ulang halaman sebelum menghapus aset.'
            });

            return;

        }


        /* =========================================
           KONFIRMASI PENGHAPUSAN
        ========================================= */

        sedangKonfirmasi = true;

        try {

            const konfirmasi = await Swal.fire({

                icon: 'warning',

                title: 'Hapus Aset?',

                width: 620,

                customClass: {
                    popup: 'pembukuan-aset-popup-hapus'
                },

                html: `
                    <div class="aset-hapus-identitas">

                        <div>
                            <span>Kode Aset</span>
                            <strong>${escapeHtml(kode)}</strong>
                        </div>

                        <div>
                            <span>Nama Aset</span>
                            <strong>${escapeHtml(nama)}</strong>
                        </div>

                        <div>
                            <span>Nilai Perolehan</span>
                            <strong>${escapeHtml(nilai)}</strong>
                        </div>

                    </div>

                    <div class="aset-hapus-peringatan">

                        Penghapusan hanya digunakan untuk
                        memperbaiki kesalahan pencatatan aset.

                        <br><br>

                        Aset akan dikeluarkan dari daftar aset
                        aktif, tetapi riwayat pencatatan tetap
                        tersimpan.

                        <br><br>

                        Penghapusan bukan merupakan
                        pelepasan aset.

                    </div>
                `,

                input: 'textarea',

                inputLabel: 'Alasan Penghapusan *',

                inputPlaceholder:
                    'Masukkan alasan penghapusan aset...',

                inputAttributes: {
                    maxlength: '5000'
                },

                inputValidator: function (value) {

                    if (!value || !value.trim()) {

                        return 'Alasan penghapusan wajib diisi.';

                    }

                    if (value.trim().length > 5000) {

                        return 'Alasan maksimal 5000 karakter.';

                    }

                },

                showCancelButton: true,

                confirmButtonText: 'Ya, Hapus Aset',

                cancelButtonText: 'Batal',

                confirmButtonColor: '#b91c1c',

                cancelButtonColor: '#64748b',

                reverseButtons: true,

                focusCancel: true,

                allowOutsideClick: false

            });

            if (!konfirmasi.isConfirmed) {
                return;
            }

            const alasan = konfirmasi.value.trim();


            /* =========================================
               PROSES PENGHAPUSAN
            ========================================= */

            sedangMenghapus = true;

            tombol.disabled = true;

            tombol.textContent = 'Menghapus...';

            Swal.fire({

                title: 'Menghapus Aset...',

                text: 'Mohon tunggu sebentar.',

                allowOutsideClick: false,

                allowEscapeKey: false,

                showConfirmButton: false,

                didOpen: function () {
                    Swal.showLoading();
                }

            });


            const response = await fetch(url, {

                method: 'DELETE',

                credentials: 'same-origin',

                redirect: 'error',

                headers: {

                    'Accept': 'application/json',

                    'Content-Type': 'application/json',

                    'X-Requested-With': 'XMLHttpRequest',

                    'X-CSRF-TOKEN': csrfToken

                },

                body: JSON.stringify({

                    alasan: alasan,

                    versi_data: versiData

                })

            });


            /* =========================================
               BACA RESPONSE BACKEND
            ========================================= */

            let hasil = null;

            try {

                hasil = await response.json();

            } catch {

                hasil = null;

            }


            /* =========================================
               PENGHAPUSAN BERHASIL
            ========================================= */

            if (
                response.status === 200 &&
                hasil?.success === true &&
                String(hasil?.data?.id) === id &&
                hasil?.data?.kode_aset === kode
            ) {

                await Swal.fire({

                    icon: 'success',

                    title: 'Aset Berhasil Dihapus',

                    text: `${kode} — ${nama}`,

                    confirmButtonText: 'OK'

                });

                window.location.reload();

                return;

            }


            /* =========================================
               DATA SUDAH BERUBAH ATAU TERHAPUS
            ========================================= */

            if ([404, 409].includes(response.status)) {

                await Swal.fire({

                    icon: 'warning',

                    title: 'Data Aset Telah Berubah',

                    text: hasil?.message ||
                        'Muat ulang halaman untuk memperoleh data terbaru.'

                });

                window.location.reload();

                return;

            }


            /* =========================================
               VALIDASI BACKEND
            ========================================= */

            if (response.status === 422) {

                const pesan = Object.values(
                    hasil?.errors || {}
                ).flat().join('\n');

                await Swal.fire({

                    icon: 'warning',

                    title: 'Penghapusan Ditolak',

                    text: pesan ||
                        hasil?.message ||
                        'Data penghapusan tidak valid.'

                });

                if (hasil?.errors?.versi_data) {

                    window.location.reload();

                }

                return;

            }


            /* =========================================
               SESI DAN AKSES
            ========================================= */

            if ([401, 403, 419].includes(response.status)) {

                await Swal.fire({

                    icon: 'warning',

                    title: 'Sesi atau Akses Tidak Valid',

                    text: 'Muat ulang halaman sebelum melanjutkan.'

                });

                window.location.reload();

                return;

            }


            // RESPONSE TIDAK DAPAT DIVERIFIKASI

            throw new Error(
                'Hasil penghapusan belum dapat diverifikasi.'
            );

        } catch (error) {

            console.error('Hapus Aset:', error);

            await Swal.fire({

                icon: 'warning',

                title: 'Penghapusan Belum Terverifikasi',

                text: 'Periksa daftar aset terbaru sebelum mencoba kembali.'

            });

            window.location.reload();

        } finally {

            sedangKonfirmasi = false;

            sedangMenghapus = false;

            tombol.disabled = false;

            tombol.textContent = 'Hapus';

        }

    });

});

import Swal from 'sweetalert2';

/* =========================================
   PERUBAHAN STATUS AKUN PENGELUARAN
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const halaman = document.querySelector(
        '.pembukuan-pengeluaran-page'
    );

    if (!halaman) {
        return;
    }

    let sedangKonfirmasi = false;
    let sedangMenyimpan = false;
    let perluMuatUlang = false;


    /* =========================================
       PENGAMANAN TEKS HTML
    ========================================= */

    function escapeHtml(value) {

        const elemen = document.createElement('div');

        elemen.textContent = String(value ?? '');

        return elemen.innerHTML;

    }


    /* =========================================
       TOMBOL PERUBAHAN STATUS
    ========================================= */

    halaman.addEventListener('click', async function (event) {

        const tombol = event.target.closest(
            '.pembukuan-pengeluaran-btn-status'
        );

        if (
            !tombol ||
            tombol.disabled ||
            sedangKonfirmasi ||
            sedangMenyimpan ||
            perluMuatUlang
        ) {
            return;
        }


        // IDENTITAS AKUN

        const id = tombol.dataset.id;
        const kode = tombol.dataset.kode;
        const nama = tombol.dataset.nama;
        const status = tombol.dataset.status;
        const versi = tombol.dataset.versi;
        const url = tombol.dataset.url;

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.content;


        // VALIDASI DATA TOMBOL

        let urlStatus;

        try {

            urlStatus = new URL(
                url,
                window.location.href
            );

        } catch {

            urlStatus = null;

        }

        if (
            !/^[1-9]\d*$/.test(id || '') ||
            !kode ||
            !nama ||
            !['0', '1'].includes(status) ||
            !/^[a-f0-9]{64}$/.test(versi || '') ||
            !url ||
            !urlStatus ||
            urlStatus.origin !== window.location.origin ||
            !csrfToken
        ) {

            await Swal.fire({

                title: 'Data Tidak Valid',

                text: 'Muat ulang halaman sebelum melanjutkan.',

                icon: 'warning',

                confirmButtonColor: '#465780'

            });

            return;

        }


        // STATUS TUJUAN

        const statusBaru = status === '0';

        const tindakan = statusBaru
            ? 'Aktifkan'
            : 'Nonaktifkan';

        const warna = statusBaru
            ? '#15803d'
            : '#b91c1c';

        sedangKonfirmasi = true;

        let konfirmasi;


        /* =========================================
           POPUP KONFIRMASI
        ========================================= */

        try {

            konfirmasi = await Swal.fire({

                title: `${tindakan} Akun Pengeluaran?`,

                icon: 'warning',

                html: `

                    <div class="pengeluaran-status-identitas">

                        <span>Kode Akun</span>
                        <strong>${escapeHtml(kode)}</strong>

                        <span>Nama Akun</span>
                        <strong>${escapeHtml(nama)}</strong>

                        <span>Status Saat Ini</span>
                        <strong>
                            ${statusBaru ? 'Nonaktif' : 'Aktif'}
                        </strong>

                        <span>Status Tujuan</span>
                        <strong style="color:${warna}">
                            ${statusBaru ? 'Aktif' : 'Nonaktif'}
                        </strong>

                    </div>

                    <div class="pengeluaran-status-informasi">

                        ${statusBaru

                            ? 'Akun akan diaktifkan kembali.'

                            : 'Akun akan dinonaktifkan tanpa menghapus data dan riwayat aktivitas.'

                        }

                    </div>

                    <div class="pengeluaran-status-alasan">

                        <label for="pengeluaranStatusAlasan">

                            Alasan Perubahan Status
                            <span>*</span>

                        </label>

                        <textarea
                            id="pengeluaranStatusAlasan"
                            maxlength="5000"
                            rows="3"
                            placeholder="Masukkan alasan perubahan status akun..."
                        ></textarea>

                    </div>

                `,

                customClass: {

                    popup: 'pembukuan-pengeluaran-popup-status'

                },

                showCancelButton: true,

                confirmButtonText: `Ya, ${tindakan}`,

                cancelButtonText: 'Batal',

                confirmButtonColor: warna,

                cancelButtonColor: '#64748b',

                reverseButtons: true,

                focusConfirm: false,

                allowOutsideClick: false,

                preConfirm: function () {

                    const alasan = document.getElementById(
                        'pengeluaranStatusAlasan'
                    )?.value.trim();

                    if (!alasan) {

                        Swal.showValidationMessage(
                            'Alasan perubahan status wajib diisi.'
                        );

                        return false;

                    }

                    if (alasan.length > 5000) {

                        Swal.showValidationMessage(
                            'Alasan maksimal 5000 karakter.'
                        );

                        return false;

                    }

                    return alasan;

                }

            });

        } finally {

            sedangKonfirmasi = false;

        }

        if (!konfirmasi?.isConfirmed) {
            return;
        }


        /* =========================================
           PROSES PENYIMPANAN
        ========================================= */

        sedangMenyimpan = true;

        tombol.disabled = true;

        const teksAwal = tombol.textContent.trim();

        tombol.textContent = 'Memproses...';

        Swal.fire({

            title: 'Memproses Perubahan',

            text: 'Mohon tunggu, status akun sedang diperbarui.',

            allowOutsideClick: false,

            allowEscapeKey: false,

            showConfirmButton: false,

            didOpen: function () {

                Swal.showLoading();

            }

        });


        try {

            const response = await fetch(urlStatus.href, {

                method: 'PATCH',

                credentials: 'same-origin',

                redirect: 'error',

                headers: {

                    'Accept': 'application/json',

                    'Content-Type': 'application/json',

                    'X-Requested-With': 'XMLHttpRequest',

                    'X-CSRF-TOKEN': csrfToken

                },

                body: JSON.stringify({

                    is_active: statusBaru,

                    alasan: konfirmasi.value,

                    versi_data: versi

                })

            });


            // BACA RESPONSE BACKEND

            const hasil = await response.json();


            // VALIDASI BACKEND

            if (response.status === 422) {

                const pesan = Object.values(
                    hasil.errors || {}
                ).flat().join('\n');

                await Swal.fire({

                    title: 'Perubahan Status Ditolak',

                    text: pesan ||
                        hasil.message ||
                        'Periksa kembali ketentuan akun.',

                    icon: 'warning',

                    confirmButtonColor: '#465780'

                });

                return;

            }


            // DATA TELAH BERUBAH ATAU TIDAK DITEMUKAN

            if (
                response.status === 409 ||
                response.status === 404
            ) {

                perluMuatUlang = true;

                await Swal.fire({

                    title: 'Data Perlu Diperbarui',

                    text: 'Muat ulang halaman untuk mendapatkan data akun terbaru.',

                    icon: 'warning',

                    confirmButtonText: 'Muat Ulang',

                    allowOutsideClick: false

                });

                window.location.reload();

                return;

            }


            // SESI DAN AKSES

            if (
                response.status === 401 ||
                response.status === 403 ||
                response.status === 419
            ) {

                perluMuatUlang = true;

                await Swal.fire({

                    title: 'Permintaan Ditolak',

                    text: hasil.message ||
                        'Periksa sesi dan ketentuan perubahan status akun.',

                    icon: 'warning',

                    confirmButtonText: 'Muat Ulang',

                    allowOutsideClick: false

                });

                window.location.reload();

                return;

            }


            /* =========================================
               VERIFIKASI HASIL PENYIMPANAN
            ========================================= */

            if (
                !response.ok ||
                hasil.success !== true ||
                String(hasil.data?.id) !== id ||
                String(hasil.data?.kode_akun) !== kode ||
                hasil.data?.is_active !== statusBaru
            ) {

                throw new Error(
                    'Response penyimpanan tidak sesuai.'
                );

            }

            perluMuatUlang = true;


            // NOTIFIKASI BERHASIL

            await Swal.fire({

                title: 'Berhasil',

                text: statusBaru
                    ? 'Akun pengeluaran berhasil diaktifkan.'
                    : 'Akun pengeluaran berhasil dinonaktifkan.',

                icon: 'success',

                confirmButtonText: 'OK',

                confirmButtonColor: '#465780',

                allowOutsideClick: false,

                allowEscapeKey: false

            });


            // PERBARUI DASHBOARD DAN STATISTIK

            window.location.reload();


        } catch (error) {

            perluMuatUlang = true;

            console.error(error);

            await Swal.fire({

                title: 'Penyimpanan Belum Terverifikasi',

                text: 'Periksa status akun terbaru sebelum mencoba kembali.',

                icon: 'warning',

                confirmButtonText: 'Muat Ulang',

                confirmButtonColor: '#465780',

                allowOutsideClick: false,

                allowEscapeKey: false

            });

            window.location.reload();


        } finally {

            sedangMenyimpan = false;

            if (!perluMuatUlang) {

                tombol.disabled = false;

                tombol.textContent = teksAwal;

            }

        }

    });

});

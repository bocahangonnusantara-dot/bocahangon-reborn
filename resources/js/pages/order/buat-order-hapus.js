import Swal from 'sweetalert2';

/* =========================================
   BUAT ORDER - HAPUS ORDER PEKERJAAN
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const daftarTombol = document.querySelectorAll(
        '.buat-order-btn-hapus'
    );

    if (!daftarTombol.length) return;

    let sedangMenghapus = false;

    daftarTombol.forEach(function (tombol) {

        tombol.addEventListener('click', async function () {

            if (sedangMenghapus || tombol.disabled) return;

            const url = tombol.dataset.url;
            const nomor = tombol.dataset.nomor;
            const token = tombol.dataset.token;

            if (!url || !token) {

                await Swal.fire({
                    icon: 'error',
                    title: 'Data Tidak Lengkap',
                    text: 'Informasi penghapusan Order tidak tersedia.',
                    confirmButtonColor: '#30365f',
                });

                return;
            }

            sedangMenghapus = true;

            try {

                /* =====================================
                   01. KONFIRMASI PENGHAPUSAN
                ===================================== */

                const konfirmasi = await Swal.fire({

                    icon: 'warning',

                    title: 'Hapus Order Pekerjaan?',

                    text:
                        'Order ' + nomor +
                        ' akan dipindahkan ke arsip dan dapat dipulihkan kembali.',

                    showCancelButton: true,

                    confirmButtonText: 'Ya, Hapus',

                    cancelButtonText: 'Batal',

                    confirmButtonColor: '#dc2626',

                    cancelButtonColor: '#6b7280',

                    reverseButtons: true,

                    focusCancel: true,

                });

                if (!konfirmasi.isConfirmed) return;


                /* =====================================
                   02. PROSES PENGHAPUSAN
                ===================================== */

                tombol.disabled = true;

                tombol.textContent = 'Menghapus...';

                const response = await fetch(url, {

                    method: 'DELETE',

                    headers: {

                        'Accept': 'application/json',

                        'X-CSRF-TOKEN': token,

                    },

                    credentials: 'same-origin',

                });

                const hasil = await response.json()
                    .catch(() => null);


                /* =====================================
                   03. PERIKSA RESPONS CONTROLLER
                ===================================== */

                if (response.status === 422) {

                    const daftarError = Object.values(
                        hasil?.errors || {}
                    ).flat();

                    throw new Error(
                        daftarError.join('\n') ||
                        hasil?.message ||
                        'Order tidak dapat dihapus.'
                    );

                }

                if (response.status === 419) {

                    throw new Error(
                        'Sesi telah berakhir. Silakan login kembali.'
                    );

                }

                if (!response.ok || !hasil?.success) {

                    throw new Error(
                        response.status < 500 && hasil?.message
                            ? hasil.message
                            : 'Penghapusan belum dapat dikonfirmasi. Muat ulang halaman sebelum mencoba kembali.'
                    );

                }


                /* =====================================
                   04. PENGHAPUSAN BERHASIL
                ===================================== */

                await Swal.fire({

                    icon: 'success',

                    title: 'Order Berhasil Dihapus',

                    text:
                        'Order ' + nomor +
                        ' berhasil dipindahkan ke arsip.',

                    confirmButtonText: 'OK',

                    confirmButtonColor: '#30365f',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                });


                /* =====================================
                   05. MUAT ULANG DASHBOARD
                ===================================== */

                window.location.reload();


            } catch (error) {

                console.error(
                    'Gagal menghapus Order:',
                    error
                );

                await Swal.fire({

                    icon: 'error',

                    title: 'Penghapusan Order Bermasalah',

                    text: error.message,

                    confirmButtonText: 'OK',

                    confirmButtonColor: '#30365f',

                });

            } finally {

                sedangMenghapus = false;

                tombol.disabled = false;

                tombol.textContent = 'Hapus';

            }

        });

    });

});
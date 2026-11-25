import Swal from 'sweetalert2';

/* =========================================
   BUAT ORDER - PULIHKAN ORDER PEKERJAAN
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const daftarTombol = document.querySelectorAll(
        '.buat-order-btn-pulihkan'
    );

    if (!daftarTombol.length) return;

    let sedangMemulihkan = false;

    daftarTombol.forEach(function (tombol) {

        tombol.addEventListener('click', async function () {

            if (sedangMemulihkan || tombol.disabled) return;

            const url = tombol.dataset.url;
            const nomor = tombol.dataset.nomor;
            const token = tombol.dataset.token;

            if (!url || !token) {

                await Swal.fire({
                    icon: 'error',
                    title: 'Data Tidak Lengkap',
                    text: 'Informasi pemulihan Order tidak tersedia.',
                    confirmButtonColor: '#30365f',
                });

                return;
            }

            sedangMemulihkan = true;

            let berhasilDipulihkan = false;

            try {

                /* =====================================
                   01. KONFIRMASI PEMULIHAN
                ===================================== */

                const konfirmasi = await Swal.fire({

                    icon: 'question',

                    title: 'Pulihkan Order Pekerjaan?',

                    text:
                        'Order ' + nomor +
                        ' akan dikembalikan ke daftar Order aktif.',

                    showCancelButton: true,

                    confirmButtonText: 'Ya, Pulihkan',

                    cancelButtonText: 'Batal',

                    confirmButtonColor: '#15803d',

                    cancelButtonColor: '#6b7280',

                    reverseButtons: true,

                    focusCancel: true,

                });

                if (!konfirmasi.isConfirmed) return;


                /* =====================================
                   02. PROSES PEMULIHAN
                ===================================== */

                tombol.disabled = true;

                tombol.textContent = 'Memulihkan...';

                const response = await fetch(url, {

                    method: 'PATCH',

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
                        'Order tidak dapat dipulihkan.'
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
                            : 'Pemulihan belum dapat dikonfirmasi. Muat ulang halaman sebelum mencoba kembali.'
                    );

                }

                berhasilDipulihkan = true;


                /* =====================================
                   04. PEMULIHAN BERHASIL
                ===================================== */

                await Swal.fire({

                    icon: 'success',

                    title: 'Order Berhasil Dipulihkan',

                    text:
                        'Order ' + nomor +
                        ' telah kembali ke daftar Order aktif.',

                    confirmButtonText: 'OK',

                    confirmButtonColor: '#30365f',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                });


                /* =====================================
                   05. MUAT ULANG HALAMAN ARSIP
                ===================================== */

                window.location.reload();


            } catch (error) {

                console.error(
                    'Gagal memulihkan Order:',
                    error
                );

                await Swal.fire({

                    icon: 'error',

                    title: 'Pemulihan Order Bermasalah',

                    text: error.message,

                    confirmButtonText: 'OK',

                    confirmButtonColor: '#30365f',

                });

            } finally {

                sedangMemulihkan = false;

                if (!berhasilDipulihkan) {

                    tombol.disabled = false;

                    tombol.textContent = 'Pulihkan';

                }

            }

        });

    });

});
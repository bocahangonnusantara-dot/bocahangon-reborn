
import Swal from 'sweetalert2';

/* =========================================
   HAPUS SEMENTARA ESTIMASI BIAYA
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const tombolHapus = document.querySelectorAll(
        '.estimasi-btn-hapus'
    );

    if (tombolHapus.length === 0) {
        return;
    }

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.getAttribute('content');

    tombolHapus.forEach(function (tombol) {

        tombol.addEventListener('click', async function () {

            const url = tombol.dataset.url;
            const nomorEstimasi = tombol.dataset.nomor;

            const konfirmasi = await Swal.fire({
                title: 'Hapus Estimasi Biaya?',
                text: `Estimasi ${nomorEstimasi} akan dipindahkan ke arsip penghapusan.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc2626',
                reverseButtons: true
            });

            if (!konfirmasi.isConfirmed) {
                return;
            }

            if (!csrfToken) {
                await Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Token keamanan CSRF tidak ditemukan.'
                });

                return;
            }

            tombol.disabled = true;

            try {

                const response = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                const hasil = await response.json();

                if (!response.ok || !hasil.success) {
                    throw new Error(
                        hasil.message || 'Gagal menghapus estimasi.'
                    );
                }

                await Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: hasil.message,
                    confirmButtonText: 'OK'
                });

                window.location.reload();

            } catch (error) {

                await Swal.fire({
                    icon: 'error',
                    title: 'Penghapusan Gagal',
                    text: error.message
                });

                tombol.disabled = false;
            }

        });

    });

});

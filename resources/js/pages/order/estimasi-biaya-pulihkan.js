
import Swal from 'sweetalert2';

/* =========================================
   PULIHKAN ESTIMASI BIAYA DARI ARSIP
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const tombolPulihkan = document.querySelectorAll(
        '.estimasi-btn-pulihkan'
    );

    if (tombolPulihkan.length === 0) {
        return;
    }

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.getAttribute('content');

    tombolPulihkan.forEach(function (tombol) {

        tombol.addEventListener('click', async function () {

            const url = tombol.dataset.url;
            const nomorEstimasi = tombol.dataset.nomor;

            const konfirmasi = await Swal.fire({
                title: 'Pulihkan Estimasi Biaya?',
                text: `Estimasi ${nomorEstimasi} akan dikembalikan ke daftar estimasi aktif.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Pulihkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb',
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
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                const hasil = await response.json();

                if (!response.ok || !hasil.success) {
                    throw new Error(
                        hasil.message || 'Gagal memulihkan estimasi.'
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
                    title: 'Pemulihan Gagal',
                    text: error.message
                });

                tombol.disabled = false;
            }

        });

    });

});

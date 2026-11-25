
import Swal from 'sweetalert2';

/*
|--------------------------------------------------------------------------
| ESTIMASI BIAYA - KEPUTUSAN KLIEN
|--------------------------------------------------------------------------
*/

document.addEventListener('DOMContentLoaded', function () {

    const container = document.querySelector(
        '.estimasi-keputusan-aksi'
    );

    if (!container) return;

    const url = container.dataset.statusUrl;

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.getAttribute('content');

    const tombolKeputusan = container.querySelectorAll(
        '[data-status]'
    );

    tombolKeputusan.forEach(function (tombol) {

        tombol.addEventListener('click', async function () {

            const status = tombol.dataset.status;

            const disetujui = status === 'disetujui';

            const hasil = await Swal.fire({
                title: disetujui
                    ? 'Setujui Estimasi Biaya?'
                    : 'Estimasi Tidak Dilanjutkan?',
                text: disetujui
                    ? 'Estimasi akan ditandai sebagai disetujui oleh klien.'
                    : 'Estimasi akan ditandai sebagai tidak dilanjutkan.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: disetujui
                    ? 'Ya, Setujui'
                    : 'Ya, Tidak Dilanjutkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: disetujui
                    ? '#16a34a'
                    : '#dc2626',
                cancelButtonColor: '#6b7280'
            });

            if (!hasil.isConfirmed) return;

            if (!csrfToken) {
                await Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Token keamanan halaman tidak ditemukan.'
                });
                return;
            }

            tombolKeputusan.forEach(function (item) {
                item.disabled = true;
            });

            try {

                const response = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        status: status
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(
                        data.message || 'Gagal memperbarui status.'
                    );
                }

                await Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: data.message,
                    confirmButtonText: 'OK'
                });

                window.location.reload();

            } catch (error) {

                await Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: error.message
                });

                tombolKeputusan.forEach(function (item) {
                    item.disabled = false;
                });

            }

        });

    });

});

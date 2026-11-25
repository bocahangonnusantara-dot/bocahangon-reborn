
import Swal from 'sweetalert2';

/**
 * KONFIRMASI HAPUS GLOBAL
 * Digunakan seluruh modul eNotarius.
 */
window.confirmDelete = async function (nama = 'data ini') {
    const result = await Swal.fire({
        title: 'Hapus Data?',
        text: `Yakin ingin menghapus ${nama}? Data yang dihapus tidak dapat dikembalikan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        reverseButtons: true,
        focusCancel: true
    });

    return result.isConfirmed;
};

/**
 * KONFIRMASI HAPUS FORM
 * Untuk form dengan data-confirm-delete.
 */
document.addEventListener('submit', async function (event) {
    const form = event.target;

    if (!form.matches('form[data-confirm-delete]')) {
        return;
    }

    if (form.dataset.confirmed === 'true') {
        return;
    }

    event.preventDefault();

    const nama = form.dataset.itemName || 'data ini';

    const confirmed = await window.confirmDelete(nama);

    if (confirmed) {
        form.dataset.confirmed = 'true';
        form.requestSubmit();
    }
});

/**
 * NOTIFIKASI GLOBAL
 * Menampilkan pesan berhasil atau error.
 */
document.addEventListener('DOMContentLoaded', function () {
    const notification = document.getElementById(
        'global-notification'
    );

    if (!notification) return;

    const message = notification.dataset.message;
    const type = notification.dataset.type || 'success';

    if (!message) return;

    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: type,
        title: message,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
});

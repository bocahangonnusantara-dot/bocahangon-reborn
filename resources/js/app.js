import './bootstrap';

import './sidebar.js';
import './notaris-ppat.js';
import './wilayah';
import './sertifikat-kegiatan';
import './riwayat-pendidikan';
import './pengalaman-kerja';
import './riwayat-rekanan-bank';
import './notaris-ppat-simpan.js';
import './karyawan-wilayah';
import './notaris-ppat-profile.js';
import './klien-perorangan.js';
import './components/notifications.js';
import './klien-badan-hukum.js';
import './rekanan-wilayah-kerja.js';
import './rekanan-detail.js';
import './rekanan-search.js';
import './rekanan-bank.js';
import '../css/layanan.css';
import '../css/pages/order/estimasi-biaya-form.css';
import './pages/order/estimasi-biaya-form.js';
import './pages/order/estimasi-klien.js';
import './pages/order/estimasi-pemilihan-layanan.js';
import './pages/order/estimasi-rincian-biaya.js';
import './pages/order/estimasi-objek-wilayah.js';
import './pages/order/estimasi-pajak.js';
import './pages/order/estimasi-ringkasan.js';
import './pages/order/estimasi-simpan.js';
import './pages/order/estimasi-edit.js';
import './pages/order/estimasi-biaya-hapus.js';
import './pages/order/estimasi-biaya-pulihkan.js';
import './pages/order/estimasi-status.js';
import './pages/order/buat-order-klien.js';
import './pages/order/buat-order-simpan.js';
import './pages/order/buat-order-estimasi.js';
import './pages/order/buat-order-hapus.js';
import './pages/order/buat-order-pulihkan.js';
import './pages/order/invoice-dashboard.js';
import './pages/order/invoice-form';
import './pages/order/kwitansi-dashboard.js';
import './pages/order/kwitansi-form.js';
import './pages/order/kwitansi-edit.js';
import './pages/order/kwitansi-batalkan.js';
import './pages/order/tanda-terima-dashboard.js';
import './pages/order/tanda-terima-form.js';
import './pages/order/master-dokumen-form';
import './pages/order/master-dokumen';
import './pages/order/tanda-terima-edit.js';
import './pages/order/tanda-terima-hapus.js';
import './pages/order/serah-terima-dashboard.js';
import './pages/order/serah-terima-form.js';
import './pages/order/serah-terima-edit.js';
import './pages/order/serah-terima-hapus.js';

/* =========================================
   PEMBUKUAN
========================================= */

import './pages/pembukuan/dashboard.js';
import './pages/pembukuan/aset-form.js';
import './pages/pembukuan/aset-hapus.js';
import './pages/pembukuan/aset-pelepasan.js';
import './pages/pembukuan/modal-form.js';
import './pages/pembukuan/modal-status.js';
import './pages/pembukuan/pemasukan-form.js';
import './pages/pembukuan/pemasukan-status.js';
import './pages/pembukuan/pengeluaran-form.js';
import './pages/pembukuan/pengeluaran-status.js';
import './pages/pembukuan/hutang-form.js';
import './pages/pembukuan/hutang-status.js';
import './pages/pembukuan/piutang-form.js';
import './pages/pembukuan/piutang-status.js';
import './pages/pembukuan/data-hutang-form.js';
import './pages/pembukuan/data-hutang-edit.js';
import './pages/pembukuan/data-hutang-pembayaran.js';
import './pages/pembukuan/data-piutang-form.js';
import './pages/pembukuan/data-piutang-edit.js';
import './pages/pembukuan/data-piutang-penerimaan.js';
import './pages/pembukuan/transaksi-form.js';
import './pages/pembukuan/laporan-jurnal.js';
import './pages/pembukuan/aset-penyusutan.js';
import './pages/pembukuan/spt-tahunan.js';
import './pages/pembukuan/slip-gaji.js';

import './pages/pembukuan/dana-titipan-form.js';

import PeraturanSwal from 'sweetalert2';
{
let pending = false;
document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.matches('#pr-live-results form[data-pr-delete]')) return;
    event.preventDefault();
    if (pending) return;
    pending = true;
    try {
        const result = await PeraturanSwal.fire({title: 'Hapus Peraturan?', text: 'Peraturan akan dihapus dari koleksi referensi eNotarius.', icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal', confirmButtonColor: '#d33', cancelButtonColor: '#64748b', focusCancel: true});
        if (result.isConfirmed && form.isConnected) {
            HTMLFormElement.prototype.submit.call(form);
            return;
        }
        pending = false;
    } catch (error) { pending = false; console.error(error); }
});
}

import './pages/kbli.js';
import './pages/laporan-bulanan.js';
import '../css/pages/proses/proses.css';
import '../css/pages/pendaftaran/pendaftaran.css';
import '../css/pages/monitoring/monitoring.css';
import '../css/pages/surat-surat/bpn.css';
import '../css/pages/surat-surat/surat-surat.css';

// eNotarius draft notifications (M3-B-3-R1)
import eNotariusAktaSwal from 'sweetalert2';
window.eNotariusAktaSwal = eNotariusAktaSwal;
import './pages/akta-minuta-calendar.js';

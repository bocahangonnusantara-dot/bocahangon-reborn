const pembukuanPath = window.location.pathname.replace(/\/+$/, '') || '/';

const pembukuanPageScripts = {
    '/pembukuan/akun/aset': () => import('./pembukuan/akun/aset.js'),
    '/pembukuan/akun/modal': () => import('./pembukuan/akun/akun-modal.js'),
    '/pembukuan/akun/pemasukan': () => import('./pembukuan/akun/akun-pemasukan.js'),
    '/pembukuan/akun/pengeluaran': () => import('./pembukuan/akun/akun-pengeluaran.js'),
    '/pembukuan/akun/hutang': () => import('./pembukuan/akun/akun-hutang.js'),
    '/pembukuan/akun/piutang': () => import('./pembukuan/akun/akun-piutang.js'),
    '/pembukuan/data/hutang': () => import('./pembukuan/data/hutang.js'),
    '/pembukuan/data/piutang': () => import('./pembukuan/data/piutang.js'),
    '/pembukuan/laporan-jurnal/buku-besar': () => import('./pembukuan/laporan-jurnal/buku-besar.js'),
    '/pembukuan/laporan-jurnal/neraca-saldo': () => import('./pembukuan/laporan-jurnal/neraca-saldo.js'),
    '/pembukuan/laporan-jurnal/neraca': () => import('./pembukuan/laporan-jurnal/neraca.js'),
    '/pembukuan/laporan-jurnal/rugi-laba': () => import('./pembukuan/laporan-jurnal/rugi-laba.js'),
    '/pembukuan/laporan-jurnal/informasi-saldo': () => import('./pembukuan/laporan-jurnal/informasi-saldo.js'),
    '/pembukuan/laporan-jurnal/bulanan': () => import('./pembukuan/laporan-jurnal/laporan-jurnal-bulanan.js'),
    '/pembukuan/laporan-jurnal/tahunan': () => import('./pembukuan/laporan-jurnal/laporan-jurnal-tahunan.js'),
    '/pembukuan/slip-gaji': () => import('./pembukuan/slip-gaji/slip-gaji.js'),
    '/pembukuan/slip-gaji/buat': () => import('./pembukuan/slip-gaji/slip-gaji.js'),
    '/pembukuan/spt-tahunan': () => import('./pembukuan/spt-tahunan/spt-tahunan.js'),
};

const pembukuanScript = pembukuanPageScripts[pembukuanPath]
    ?? (pembukuanPath.startsWith('/pembukuan/slip-gaji/')
        ? pembukuanPageScripts['/pembukuan/slip-gaji']
        : null);

if (pembukuanScript) {
    pembukuanScript().catch((error) => {
        console.error('Gagal memuat interaksi halaman Pembukuan.', error);
    });
}

const laporanBulananPath = window.location.pathname.replace(/\/+$/, '') || '/';

const laporanBulananStyles = {
    '/laporan-bulanan': () => import('../../css/pages/laporan-bulanan/dashboard.css'),
    '/laporan-bulanan/ppat': () => import('../../css/pages/laporan-bulanan/dashboard.css'),
    '/laporan-bulanan/notaris': async () => {
        await import('../../css/pages/laporan-bulanan/notaris/laporan-bulanan-notaris.css');
        await import('../../css/pages/laporan-bulanan/notaris/laporan.bulanan.css');
    },
    '/laporan-bulanan/notaris/laporan-bulanan-akta-notaris': () => import('../../css/pages/laporan-bulanan/notaris/laporan-bulanan-akta-notaris.css'),
    '/laporan-bulanan/notaris/buku-daftar-akta': () => import('../../css/pages/laporan-bulanan/notaris/buku-daftar-akta.css'),
    '/laporan-bulanan/notaris/buku-daftar-cv': () => import('../../css/pages/laporan-bulanan/notaris/buku-daftar-cv.css'),
    '/laporan-bulanan/notaris/buku-daftar-pt': () => import('../../css/pages/laporan-bulanan/notaris/buku-daftar-pt.css'),
    '/laporan-bulanan/notaris/buku-daftar-yayasan': () => import('../../css/pages/laporan-bulanan/notaris/buku-daftar-yayasan.css'),
    '/laporan-bulanan/notaris/buku-daftar-legalisasi': () => import('../../css/pages/laporan-bulanan/notaris/buku-daftar-legalisasi.css'),
    '/laporan-bulanan/notaris/buku-daftar-warmeking': () => import('../../css/pages/laporan-bulanan/notaris/buku-daftar-warmeking.css'),
    '/laporan-bulanan/notaris/buku-daftar-protes': () => import('../../css/pages/laporan-bulanan/notaris/buku-daftar-protes.css'),
    '/laporan-bulanan/notaris/copi-collantionne': () => import('../../css/pages/laporan-bulanan/notaris/copi-collantionne.css'),
    '/laporan-bulanan/notaris/klapper-buku-daftar-akta-notaris': () => import('../../css/pages/laporan-bulanan/notaris/klapper-buku-daftar-akta-notaris.css'),
    '/laporan-bulanan/notaris/klapper-buku-daftar-legalisasi': () => import('../../css/pages/laporan-bulanan/notaris/klapper-buku-daftar-legalisasi.css'),
    '/laporan-bulanan/notaris/wasiat': () => import('../../css/pages/laporan-bulanan/notaris/laporan-bulanan-wasiat.css'),
    '/laporan-bulanan/notaris/buku-daftar-keterangan-waris': () => import('../../css/pages/laporan-bulanan/notaris/buku-daftar-keterangan-waris.css'),
    '/laporan-bulanan/ppat/buku-daftar-akta-ppat': () => import('../../css/pages/laporan-bulanan/ppat/laporan-bulanan-akta-ppat.css'),
    '/laporan-bulanan/ppat/laporan-bulanan-akta-ppat': () => import('../../css/pages/laporan-bulanan/ppat/laporan-bulanan-akta-ppat.css'),
};

const loadLaporanBulananStyles = laporanBulananStyles[laporanBulananPath];

if (loadLaporanBulananStyles) {
    loadLaporanBulananStyles().catch((error) => {
        console.error('Gagal memuat stylesheet Laporan Bulanan.', error);
    });
}

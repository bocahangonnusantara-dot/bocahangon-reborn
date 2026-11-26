
const onPembukuanReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
        callback();
    }
};

onPembukuanReady(function () {
    const halaman = document.querySelector('.pembukuan-akun');

    if (!halaman) return;

    const cari = document.getElementById('cariAkunPengeluaran');
    const filterKelompok = document.getElementById('filterKelompokPengeluaran');
    const filterSaldo = document.getElementById('filterSaldoPengeluaran');
    const form = document.getElementById('formTambahAkunPengeluaran');
    const tbody = document.getElementById('daftarAkunPengeluaran');
    const inputKode = document.getElementById('kodeAkunPengeluaran');

    if (!cari || !filterKelompok || !filterSaldo || !form || !tbody || !inputKode) {
        console.warn('Elemen Akun Pengeluaran belum lengkap.');
        return;
    }

    // MENGAMBIL SEMUA BARIS AKUN
    function semuaBaris() {
        return [...tbody.querySelectorAll('[data-akun-row]')];
    }

    // KODE AKUN OTOMATIS
    function buatKodeAkunBerikutnya() {
        const nomorTerbesar = semuaBaris().reduce((terbesar, row) => {
            const cocok = row.dataset.kode.match(/^5-(\d+)$/);

            return cocok
                ? Math.max(terbesar, Number(cocok[1]))
                : terbesar;
        }, 99);

        return `5-${nomorTerbesar + 1}`;
    }

    function perbaruiKodeAkun() {
        inputKode.value = buatKodeAkunBerikutnya();
    }

    // NOMOR URUT
    function perbaruiNomor() {
        semuaBaris().forEach((row, index) => {
            row.cells[0].textContent = index + 1;
        });
    }

    // RINGKASAN
    function perbaruiRingkasan() {
        const baris = semuaBaris();

        const hitung = kelompok =>
            baris.filter(row => row.dataset.kelompok === kelompok).length;

        document.querySelector('[data-pengeluaran-total]').textContent = baris.length;
        document.querySelector('[data-pengeluaran-sdm]').textContent = hitung('Beban SDM');
        document.querySelector('[data-pengeluaran-operasional]').textContent =
            hitung('Beban Operasional');
        document.querySelector('[data-pengeluaran-lainnya]').textContent =
            hitung('Beban Lainnya');
    }

    // PENCARIAN DAN FILTER
    function filterAkun() {
        const kata = cari.value.toLowerCase().trim();
        const kelompok = filterKelompok.value;
        const saldo = filterSaldo.value;

        semuaBaris().forEach(row => {
            const cocokCari =
                row.dataset.kode.toLowerCase().includes(kata) ||
                row.dataset.nama.toLowerCase().includes(kata);

            const cocokKelompok =
                !kelompok || row.dataset.kelompok === kelompok;

            const cocokSaldo =
                !saldo || row.dataset.saldoNormal === saldo;

            row.hidden = !(cocokCari && cocokKelompok && cocokSaldo);
        });
    }

    cari.addEventListener('input', filterAkun);
    filterKelompok.addEventListener('change', filterAkun);
    filterSaldo.addEventListener('change', filterAkun);

    // TAMBAH AKUN
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const kode = inputKode.value.trim();
        const nama = document.getElementById('namaAkunPengeluaran').value.trim();
        const kelompok = document.getElementById('kelompokAkunPengeluaran').value;
        const keterangan = document.getElementById('keteranganAkunPengeluaran').value.trim();

        if (!kode || !nama || !kelompok) {
            alert('Lengkapi nama dan kelompok akun.');
            return;
        }

        // CEK KODE DUPLIKAT
        const duplikat = semuaBaris().some(row =>
            row.dataset.kode.toLowerCase() === kode.toLowerCase()
        );

        if (duplikat) {
            alert('Kode akun sudah digunakan. Silakan periksa kembali.');
            perbaruiKodeAkun();
            return;
        }

        // MEMBUAT BARIS BARU
        const row = document.createElement('tr');

        row.dataset.akunRow = '';
        row.dataset.kode = kode;
        row.dataset.nama = nama;
        row.dataset.kelompok = kelompok;
        row.dataset.saldoNormal = 'Debit';

        const nomor = document.createElement('td');
        nomor.textContent = semuaBaris().length + 1;
        row.appendChild(nomor);

        [kode, nama, kelompok, keterangan, 'Debit'].forEach(value => {
            const cell = document.createElement('td');
            cell.textContent = value;
            row.appendChild(cell);
        });

        const status = document.createElement('td');
        const badge = document.createElement('span');

        badge.className = 'akun-status';
        badge.textContent = 'Simulasi';

        status.appendChild(badge);
        row.appendChild(status);

        tbody.appendChild(row);

        // PERBARUI TAMPILAN
        perbaruiNomor();
        perbaruiRingkasan();

        // RESET FORM DAN FILTER
        form.reset();

        cari.value = '';
        filterKelompok.value = '';
        filterSaldo.value = '';

        // SIAPKAN KODE BERIKUTNYA
        perbaruiKodeAkun();

        filterAkun();

        alert('Akun Pengeluaran berhasil ditambahkan dalam simulasi browser.');
    });

    // INISIALISASI HALAMAN
    perbaruiNomor();
    perbaruiRingkasan();
    perbaruiKodeAkun();
});

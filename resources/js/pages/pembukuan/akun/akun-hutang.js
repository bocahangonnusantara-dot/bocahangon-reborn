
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

    const cari = document.getElementById('cariAkunHutang');
    const filterKelompok = document.getElementById('filterKelompokHutang');
    const filterSaldo = document.getElementById('filterSaldoHutang');
    const form = document.getElementById('formTambahAkunHutang');
    const tbody = document.getElementById('daftarAkunHutang');
    const inputKode = document.getElementById('kodeAkunHutang');

    if (!cari || !filterKelompok || !filterSaldo || !form || !tbody || !inputKode) {
        console.warn('Elemen Akun Hutang belum lengkap.');
        return;
    }

    // MENGAMBIL SEMUA BARIS AKUN
    function semuaBaris() {
        return [...tbody.querySelectorAll('[data-akun-row]')];
    }

    // MEMBUAT KODE AKUN OTOMATIS
    function buatKodeAkunBerikutnya() {
        const nomorTerbesar = semuaBaris().reduce((terbesar, row) => {
            const cocok = row.dataset.kode.match(/^2-(\d+)$/);

            return cocok
                ? Math.max(terbesar, Number(cocok[1]))
                : terbesar;
        }, 99);

        return `2-${nomorTerbesar + 1}`;
    }

    function perbaruiKodeAkun() {
        inputKode.value = buatKodeAkunBerikutnya();
    }

    // MEMPERBARUI NOMOR URUT
    function perbaruiNomor() {
        semuaBaris().forEach((row, index) => {
            row.cells[0].textContent = index + 1;
        });
    }

    // MEMPERBARUI RINGKASAN
    function perbaruiRingkasan() {
        const baris = semuaBaris();

        const hitung = kelompok =>
            baris.filter(row => row.dataset.kelompok === kelompok).length;

        document.querySelector('[data-akun-total]').textContent = baris.length;
        document.querySelector('[data-akun-usaha]').textContent = hitung('Hutang Usaha');
        document.querySelector('[data-akun-internal]').textContent = hitung('Hutang Internal');
        document.querySelector('[data-akun-lainnya]').textContent = hitung('Hutang Lainnya');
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
        const nama = document.getElementById('namaAkunHutang').value.trim();
        const kelompok = document.getElementById('kelompokAkunHutang').value;
        const keterangan = document.getElementById('keteranganAkunHutang').value.trim();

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
        row.dataset.saldoNormal = 'Kredit';

        const nomor = document.createElement('td');
        nomor.textContent = semuaBaris().length + 1;
        row.appendChild(nomor);

        [kode, nama, kelompok, keterangan, 'Kredit'].forEach(value => {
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

        // SIAPKAN KODE BERIKUTNYA SETELAH RESET
        perbaruiKodeAkun();

        filterAkun();

        alert('Akun berhasil ditambahkan dalam simulasi browser.');
    });

    // INISIALISASI HALAMAN
    perbaruiNomor();
    perbaruiRingkasan();
    perbaruiKodeAkun();
});

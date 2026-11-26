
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

    const cari = document.getElementById('cariAkunPemasukan');
    const filterJenis = document.getElementById('filterJenisPemasukan');
    const filterSaldo = document.getElementById('filterSaldoPemasukan');
    const form = document.getElementById('formTambahAkunPemasukan');
    const tbody = document.getElementById('daftarAkunPemasukan');
    const inputKode = document.getElementById('kodeAkunPemasukan');

    if (!cari || !filterJenis || !filterSaldo || !form || !tbody || !inputKode) {
        console.warn('Elemen Akun Pemasukan belum lengkap.');
        return;
    }

    function semuaBaris() {
        return [...tbody.querySelectorAll('[data-akun-row]')];
    }

    // KODE AKUN OTOMATIS
    function buatKodeAkunBerikutnya() {
        const terbesar = semuaBaris().reduce((nomor, row) => {
            const cocok = row.dataset.kode.match(/^4-(\d+)$/);

            return cocok
                ? Math.max(nomor, Number(cocok[1]))
                : nomor;
        }, 99);

        return `4-${terbesar + 1}`;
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

        const hitung = jenis =>
            baris.filter(row => row.dataset.jenis === jenis).length;

        document.querySelector('[data-pemasukan-total]').textContent = baris.length;
        document.querySelector('[data-pemasukan-notaris]').textContent = hitung('Notaris');
        document.querySelector('[data-pemasukan-ppat]').textContent = hitung('PPAT');
        document.querySelector('[data-pemasukan-lainnya]').textContent = hitung('Lainnya');
    }

    // PENCARIAN DAN FILTER
    function filterAkun() {
        const kata = cari.value.toLowerCase().trim();
        const jenis = filterJenis.value;
        const saldo = filterSaldo.value;

        semuaBaris().forEach(row => {
            const cocokCari =
                row.dataset.kode.toLowerCase().includes(kata) ||
                row.dataset.nama.toLowerCase().includes(kata);

            const cocokJenis =
                !jenis || row.dataset.jenis === jenis;

            const cocokSaldo =
                !saldo || row.dataset.saldoNormal === saldo;

            row.hidden = !(cocokCari && cocokJenis && cocokSaldo);
        });
    }

    cari.addEventListener('input', filterAkun);
    filterJenis.addEventListener('change', filterAkun);
    filterSaldo.addEventListener('change', filterAkun);

    // TAMBAH AKUN
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const kode = inputKode.value.trim();
        const nama = document.getElementById('namaAkunPemasukan').value.trim();
        const jenis = document.getElementById('jenisPendapatan').value;
        const keterangan = document.getElementById('keteranganAkunPemasukan').value.trim();

        if (!kode || !nama || !jenis) {
            alert('Lengkapi nama dan jenis pendapatan.');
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
        row.dataset.jenis = jenis;
        row.dataset.saldoNormal = 'Kredit';

        const nomor = document.createElement('td');
        nomor.textContent = semuaBaris().length + 1;
        row.appendChild(nomor);

        [kode, nama, jenis, keterangan, 'Kredit'].forEach(value => {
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
        filterJenis.value = '';
        filterSaldo.value = '';

        // SALDO NORMAL SELALU KREDIT
        document.getElementById('saldoNormalPemasukan').value = 'Kredit';

        // SIAPKAN KODE BERIKUTNYA
        perbaruiKodeAkun();

        filterAkun();

        alert('Akun Pemasukan berhasil ditambahkan dalam simulasi browser.');
    });

    // INISIALISASI
    perbaruiNomor();
    perbaruiRingkasan();
    perbaruiKodeAkun();
});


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

    const cari = document.getElementById('cariAkunModal');
    const filterJenis = document.getElementById('filterJenisModal');
    const filterSaldo = document.getElementById('filterSaldoModal');
    const form = document.getElementById('formTambahAkunModal');
    const tbody = document.getElementById('daftarAkunModal');
    const inputKode = document.getElementById('kodeAkunModal');
    const jenisInput = document.getElementById('jenisAkunModal');
    const saldoInput = document.getElementById('saldoNormalModal');

    if (!cari || !filterJenis || !filterSaldo || !form || !tbody) {
        console.warn('Elemen Akun Modal belum lengkap.');
        return;
    }

    function semuaBaris() {
        return [...tbody.querySelectorAll('[data-akun-row]')];
    }

    // KODE AKUN OTOMATIS
    function buatKodeAkunBerikutnya() {
        const terbesar = semuaBaris().reduce((nomor, row) => {
            const cocok = row.dataset.kode.match(/^3-(\d+)$/);

            return cocok
                ? Math.max(nomor, Number(cocok[1]))
                : nomor;
        }, 99);

        return `3-${terbesar + 1}`;
    }

    function perbaruiKodeAkun() {
        inputKode.value = buatKodeAkunBerikutnya();
    }

    // SALDO NORMAL BERDASARKAN JENIS AKUN
    function tentukanSaldoNormal(jenis) {
        if (jenis === 'Kontra Modal' || jenis === 'Rugi') {
            return 'Debit';
        }

        if (jenis === 'Modal' || jenis === 'Laba') {
            return 'Kredit';
        }

        return '';
    }

    jenisInput.addEventListener('change', function () {
        saldoInput.value = tentukanSaldoNormal(this.value);
    });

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

        document.querySelector('[data-modal-total]').textContent = baris.length;
        document.querySelector('[data-modal-modal]').textContent = hitung('Modal');
        document.querySelector('[data-modal-kontra]').textContent = hitung('Kontra Modal');
        document.querySelector('[data-modal-labarugi]').textContent =
            hitung('Laba') + hitung('Rugi');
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
        const nama = document.getElementById('namaAkunModal').value.trim();
        const jenis = jenisInput.value;
        const keterangan = document.getElementById('keteranganAkunModal').value.trim();
        const saldo = tentukanSaldoNormal(jenis);

        if (!nama || !jenis || !saldo) {
            alert('Lengkapi nama dan jenis akun.');
            return;
        }

        const duplikat = semuaBaris().some(row =>
            row.dataset.kode.toLowerCase() === kode.toLowerCase()
        );

        if (duplikat) {
            alert('Kode akun sudah digunakan.');
            perbaruiKodeAkun();
            return;
        }

        const row = document.createElement('tr');

        row.dataset.akunRow = '';
        row.dataset.kode = kode;
        row.dataset.nama = nama;
        row.dataset.jenis = jenis;
        row.dataset.saldoNormal = saldo;

        const nomor = document.createElement('td');
        nomor.textContent = semuaBaris().length + 1;
        row.appendChild(nomor);

        [kode, nama, jenis, keterangan, saldo].forEach(value => {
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

        perbaruiNomor();
        perbaruiRingkasan();

        form.reset();

        cari.value = '';
        filterJenis.value = '';
        filterSaldo.value = '';

        saldoInput.value = '';

        perbaruiKodeAkun();
        filterAkun();

        alert('Akun Modal berhasil ditambahkan dalam simulasi browser.');
    });

    // INISIALISASI
    perbaruiNomor();
    perbaruiRingkasan();
    perbaruiKodeAkun();
});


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

    const cari = document.getElementById('cariKlasifikasiPiutang');
    const filterKelompok = document.getElementById('filterKelompokPiutang');
    const form = document.getElementById('formTambahKlasifikasiPiutang');
    const tbody = document.getElementById('daftarKlasifikasiPiutang');
    const inputKode = document.getElementById('kodeReferensiPiutang');

    if (!cari || !filterKelompok || !form || !tbody || !inputKode) {
        console.warn('Elemen Akun Piutang belum lengkap.');
        return;
    }

    function semuaBaris() {
        return [...tbody.querySelectorAll('[data-piutang-row]')];
    }

    // KODE REFERENSI OTOMATIS
    function buatKodeBerikutnya() {
        const nomorTerbesar = semuaBaris().reduce((terbesar, row) => {
            const cocok = row.dataset.kode.match(/^PIU-(\d+)$/i);

            return cocok
                ? Math.max(terbesar, Number(cocok[1]))
                : terbesar;
        }, 0);

        return `PIU-${String(nomorTerbesar + 1).padStart(3, '0')}`;
    }

    function perbaruiKode() {
        inputKode.value = buatKodeBerikutnya();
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

        document.querySelector('[data-piutang-total]').textContent = baris.length;
        document.querySelector('[data-piutang-jasa]').textContent =
            hitung('Piutang Jasa');
        document.querySelector('[data-piutang-internal]').textContent =
            hitung('Piutang Internal');
        document.querySelector('[data-piutang-lainnya]').textContent =
            hitung('Piutang Lainnya');
    }

    // PENCARIAN DAN FILTER
    function filterPiutang() {
        const kata = cari.value.toLowerCase().trim();
        const kelompok = filterKelompok.value;

        semuaBaris().forEach(row => {
            const cocokCari =
                row.dataset.kode.toLowerCase().includes(kata) ||
                row.dataset.nama.toLowerCase().includes(kata);

            const cocokKelompok =
                !kelompok || row.dataset.kelompok === kelompok;

            row.hidden = !(cocokCari && cocokKelompok);
        });
    }

    cari.addEventListener('input', filterPiutang);
    filterKelompok.addEventListener('change', filterPiutang);

    // TAMBAH KLASIFIKASI
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const kode = inputKode.value.trim();
        const nama = document.getElementById('namaKlasifikasiPiutang').value.trim();
        const kelompok = document.getElementById('kelompokKlasifikasiPiutang').value;
        const keterangan = document.getElementById('keteranganKlasifikasiPiutang').value.trim();

        if (!kode || !nama || !kelompok) {
            alert('Lengkapi nama dan kelompok klasifikasi piutang.');
            return;
        }

        const duplikat = semuaBaris().some(row =>
            row.dataset.kode.toLowerCase() === kode.toLowerCase()
        );

        if (duplikat) {
            alert('Kode referensi sudah digunakan.');
            perbaruiKode();
            return;
        }

        const row = document.createElement('tr');

        row.dataset.piutangRow = '';
        row.dataset.kode = kode;
        row.dataset.nama = nama;
        row.dataset.kelompok = kelompok;

        [semuaBaris().length + 1, kode, nama, kelompok, keterangan].forEach(value => {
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

        // SIAPKAN KODE SELANJUTNYA
        perbaruiKode();
        filterPiutang();

        alert('Klasifikasi piutang berhasil ditambahkan dalam simulasi browser.');
    });

    // INISIALISASI
    perbaruiNomor();
    perbaruiRingkasan();
    perbaruiKode();
});

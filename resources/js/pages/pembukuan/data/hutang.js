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

    // ==================================================
    // REFERENSI ELEMEN BLADE
    // ==================================================

    const panel = halaman.querySelectorAll('.akun-panel');

    if (panel.length < 1) {
        console.warn('Struktur Data Hutang belum lengkap.');
        return;
    }

    const panelHutang = panel[0];

    const formWrapper = panelHutang.querySelector('.akun-tambah-wrapper');
    const formPanel = panelHutang.querySelector('.akun-form-panel');

    const inputForm = formPanel?.querySelectorAll(
        'input, select, textarea'
    );

    const filter = panelHutang.querySelector('.hutang-filter');

    const inputCari = filter?.querySelector('input[type="search"]');
    const selectFilter = filter?.querySelectorAll('select');

    const tabel = panelHutang.querySelector('.akun-table');
    const tbody = tabel?.querySelector('tbody');

    const cards = halaman.querySelectorAll('.akun-summary-card');

    const catatan = panelHutang.querySelector('.akun-table-note');

    if (
        !formWrapper ||
        !formPanel ||
        !inputForm ||
        inputForm.length < 7 ||
        !inputCari ||
        !selectFilter ||
        selectFilter.length < 2 ||
        !tbody ||
        cards.length < 4
    ) {
        console.warn('Elemen Data Hutang belum sesuai dengan Blade.');
        return;
    }

    // ==================================================
    // REFERENSI FORM
    // ==================================================

    const nomorHutang = inputForm[0];
    const tanggalHutang = inputForm[1];
    const pemberiHutang = inputForm[2];
    const kategoriHutang = inputForm[3];
    const jumlahHutang = inputForm[4];
    const jatuhTempo = inputForm[5];
    const keterangan = inputForm[6];

    const filterKategori = selectFilter[0];
    const filterStatus = selectFilter[1];

    // ==================================================
    // DATA HUTANG
    // ==================================================

    /*
     * Penyimpanan sementara dalam memori browser.
     * Belum menggunakan database.
     */

    let daftarHutang = [];
    let nomorUrut = 1;

    // ==================================================
    // STYLE
    // ==================================================

    const style = document.createElement('style');

    style.textContent = `
        .data-hutang-nominal {
            text-align:right !important;
            white-space:nowrap;
        }

        .data-hutang-status {
            display:inline-block;
            padding:5px 9px;
            border-radius:6px;
            font-size:12px;
            font-weight:600;
            white-space:nowrap;
        }

        .data-hutang-status.lunas {
            background:#dcfce7;
            color:#166534;
        }

        .data-hutang-status.dalam-pembayaran {
            background:#dbeafe;
            color:#1d4ed8;
        }

        .data-hutang-status.belum-dibayar {
            background:#f1f5f9;
            color:#475569;
        }

        .data-hutang-status.jatuh-tempo {
            background:#fee2e2;
            color:#991b1b;
        }

        .data-hutang-kosong {
            text-align:center;
            padding:35px 15px !important;
        }

        .data-hutang-actions {
            display:flex;
            gap:10px;
            margin-top:20px;
            flex-wrap:wrap;
        }

        .data-hutang-actions button {
            padding:10px 18px;
            border:0;
            border-radius:7px;
            cursor:pointer;
            font-weight:600;
        }

        .data-hutang-simpan {
            background:#2563eb;
            color:white;
        }

        .data-hutang-reset {
            background:#e5e7eb;
            color:#374151;
        }

        @media print {
            .data-hutang-tidak-cetak {
                display:none !important;
            }
        }
    `;

    if (!document.getElementById('style-data-hutang')) {
        style.id = 'style-data-hutang';
        document.head.appendChild(style);
    }

    // ==================================================
    // HELPER
    // ==================================================

    function rupiah(nilai) {
        return new Intl.NumberFormat('id-ID', {
            style:'currency',
            currency:'IDR',
            maximumFractionDigits:0
        }).format(Number(nilai) || 0);
    }

    function angka(nilai) {
        const hasil = Number(
            String(nilai ?? '').replace(/[^\d]/g, '')
        );

        return Number.isFinite(hasil) ? hasil : 0;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&':'&amp;',
            '<':'&lt;',
            '>':'&gt;',
            '"':'&quot;',
            "'":'&#039;'
        })[char]);
    }

    function tanggalLokal() {
        const sekarang = new Date();

        return [
            sekarang.getFullYear(),
            String(sekarang.getMonth() + 1).padStart(2, '0'),
            String(sekarang.getDate()).padStart(2, '0')
        ].join('-');
    }

    function formatTanggal(tanggal) {
        if (!tanggal) return '-';

        const date = new Date(`${tanggal}T00:00:00`);

        if (Number.isNaN(date.getTime())) return tanggal;

        return date.toLocaleDateString('id-ID', {
            day:'2-digit',
            month:'long',
            year:'numeric'
        });
    }

    function buatNomorHutang() {
        const tahun = new Date().getFullYear();

        return `HTG-${tahun}-${String(nomorUrut).padStart(4, '0')}`;
    }

    // ==================================================
    // AKTIFKAN FORM DAN FILTER
    // ==================================================

    inputForm.forEach(input => {
        input.disabled = false;
    });

    inputCari.disabled = false;

    filterKategori.disabled = false;
    filterStatus.disabled = false;

    nomorHutang.readOnly = true;

    // ==================================================
    // NOMOR HUTANG OTOMATIS
    // ==================================================

    function isiNomorHutang() {
        nomorHutang.value = buatNomorHutang();
    }

    // ==================================================
    // FORMAT INPUT NOMINAL
    // ==================================================

    jumlahHutang.addEventListener('input', function () {
        const nilai = angka(this.value);

        this.value = nilai
            ? new Intl.NumberFormat('id-ID').format(nilai)
            : '';
    });

    // ==================================================
    // TOMBOL FORM
    // ==================================================

    const tombolForm = document.createElement('div');

    tombolForm.className = 'data-hutang-actions';

    tombolForm.innerHTML = `
        <button type="button" class="data-hutang-simpan">
            Simpan Data Hutang
        </button>

        <button type="button" class="data-hutang-reset">
            Reset Form
        </button>
    `;

    formPanel.appendChild(tombolForm);

    const tombolSimpan = tombolForm.querySelector(
        '.data-hutang-simpan'
    );

    const tombolReset = tombolForm.querySelector(
        '.data-hutang-reset'
    );

    // ==================================================
    // STATUS HUTANG
    // ==================================================

    function statusHutang(item) {
        const sisa = item.jumlah - item.dibayar;

        if (sisa <= 0) return 'Lunas';

        if (item.dibayar > 0) return 'Dalam Pembayaran';

        if (item.jatuhTempo && item.jatuhTempo < tanggalLokal()) {
            return 'Jatuh Tempo';
        }

        return 'Belum Dibayar';
    }

    function classStatus(status) {
        return status.toLowerCase().replace(/\s+/g, '-');
    }

    // ==================================================
    // RESET FORM
    // ==================================================

    function resetForm() {
        tanggalHutang.value = tanggalLokal();

        pemberiHutang.value = '';
        kategoriHutang.value = '';
        jumlahHutang.value = '';
        jatuhTempo.value = '';
        keterangan.value = '';

        isiNomorHutang();
    }

    tombolReset.addEventListener('click', resetForm);

    // ==================================================
    // SIMPAN DATA HUTANG
    // ==================================================

    function simpanHutang() {
        const tanggal = tanggalHutang.value;
        const pemberi = pemberiHutang.value.trim();
        const kategori = kategoriHutang.value;
        const jumlah = angka(jumlahHutang.value);
        const tempo = jatuhTempo.value;

        if (!tanggal || !pemberi || !kategori || jumlah <= 0) {
            alert('Mohon lengkapi tanggal, pemberi hutang, kategori, dan jumlah hutang.');
            return;
        }

        if (tempo && tempo < tanggal) {
            alert('Jatuh tempo tidak boleh lebih awal dari tanggal hutang.');
            return;
        }

        const data = {
            id: nomorUrut,
            nomor: nomorHutang.value,
            tanggal,
            pemberi,
            kategori,
            jumlah,
            dibayar:0,
            jatuhTempo:tempo,
            keterangan:keterangan.value.trim()
        };

        daftarHutang.push(data);

        nomorUrut++;

        renderSemua();

        resetForm();

        formWrapper.open = false;

        alert('Data hutang berhasil dicatat.');
    }

    tombolSimpan.addEventListener('click', simpanHutang);

    // ==================================================
    // UPDATE RINGKASAN
    // ==================================================

    function updateRingkasan() {
        let totalHutang = 0;
        let totalDibayar = 0;
        let totalSisa = 0;
        let belumLunas = 0;

        daftarHutang.forEach(item => {
            const sisa = Math.max(0, item.jumlah - item.dibayar);

            totalHutang += item.jumlah;
            totalDibayar += item.dibayar;
            totalSisa += sisa;

            if (sisa > 0) belumLunas++;
        });

        const nilai = [
            rupiah(totalHutang),
            rupiah(totalDibayar),
            rupiah(totalSisa),
            String(belumLunas)
        ];

        cards.forEach((card, index) => {
            const strong = card.querySelector('strong');

            if (strong && nilai[index] !== undefined) {
                strong.textContent = nilai[index];
            }
        });
    }

    // ==================================================
    // FILTER KATEGORI
    // ==================================================

    function cocokKategori(item, pilihan) {
        if (!pilihan || pilihan === 'Semua Kategori') {
            return true;
        }

        const kategori = item.kategori.toLowerCase();
        const filter = pilihan.toLowerCase();

        if (filter.includes('rekanan')) {
            return kategori.includes('rekanan');
        }

        if (filter.includes('gaji')) {
            return kategori.includes('gaji');
        }

        if (filter.includes('operasional')) {
            return kategori.includes('operasional');
        }

        if (filter.includes('lainnya')) {
            return kategori.includes('lain-lain');
        }

        return kategori === filter;
    }

    // ==================================================
    // FILTER STATUS
    // ==================================================

    function cocokStatus(item, pilihan) {
        if (!pilihan || pilihan === 'Semua Status') {
            return true;
        }

        return statusHutang(item) === pilihan;
    }

    // ==================================================
    // RENDER TABEL
    // ==================================================

    function renderTabel() {
        tbody.innerHTML = '';

        const kataKunci = inputCari.value.trim().toLowerCase();

        const kategori = filterKategori.options[
            filterKategori.selectedIndex
        ]?.textContent;

        const status = filterStatus.options[
            filterStatus.selectedIndex
        ]?.textContent;

        const hasil = daftarHutang.filter(item => {
            const cocokCari =
                item.nomor.toLowerCase().includes(kataKunci) ||
                item.pemberi.toLowerCase().includes(kataKunci);

            return cocokCari &&
                cocokKategori(item, kategori) &&
                cocokStatus(item, status);
        });

        if (!hasil.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="10" class="data-hutang-kosong">
                        <strong>
                            ${daftarHutang.length
                                ? 'Data hutang tidak ditemukan.'
                                : 'Belum ada data hutang.'}
                        </strong>
                        <br>
                        <small>
                            ${daftarHutang.length
                                ? 'Silakan ubah pencarian atau filter.'
                                : 'Data hutang yang dicatat akan ditampilkan di sini.'}
                        </small>
                    </td>
                </tr>
            `;

            return;
        }

        hasil.forEach((item, index) => {
            const sisa = Math.max(0, item.jumlah - item.dibayar);
            const statusItem = statusHutang(item);

            const row = document.createElement('tr');

            row.innerHTML = `
                <td>${index + 1}</td>
                <td>${escapeHtml(item.nomor)}</td>
                <td>${formatTanggal(item.tanggal)}</td>
                <td>${escapeHtml(item.pemberi)}</td>
                <td>${escapeHtml(item.kategori)}</td>
                <td class="data-hutang-nominal">${rupiah(item.jumlah)}</td>
                <td class="data-hutang-nominal">${rupiah(item.dibayar)}</td>
                <td class="data-hutang-nominal">${rupiah(sisa)}</td>
                <td>${formatTanggal(item.jatuhTempo)}</td>
                <td>
                    <span class="data-hutang-status ${classStatus(statusItem)}">
                        ${statusItem}
                    </span>
                </td>
            `;

            tbody.appendChild(row);
        });
    }

    // ==================================================
    // RENDER SEMUA
    // ==================================================

    function renderSemua() {
        updateRingkasan();
        renderTabel();

        if (catatan) {
            catatan.innerHTML = `
                <span>
                    Jumlah data hutang:
                    <strong>${daftarHutang.length}</strong>
                </span>

                <span>
                    Belum terhubung ke database.
                </span>
            `;
        }
    }

    // ==================================================
    // RESET TAMPILAN
    // ==================================================

    function resetTampilan() {
        updateRingkasan();

        tbody.innerHTML = `
            <tr>
                <td colspan="10" class="data-hutang-kosong">
                    <strong>Belum ada data hutang.</strong>
                    <br>
                    <small>Data hutang yang dicatat akan ditampilkan di sini.</small>
                </td>
            </tr>
        `;

        if (catatan) {
            catatan.innerHTML = `
                <span>Daftar transaksi hutang kantor.</span>
                <span>Belum terhubung ke database.</span>
            `;
        }
    }

    // ==================================================
    // EVENT FILTER
    // ==================================================

    inputCari.addEventListener('input', renderTabel);

    filterKategori.addEventListener('change', renderTabel);

    filterStatus.addEventListener('change', renderTabel);

    // ==================================================
    // INISIALISASI
    // ==================================================

    resetForm();
    resetTampilan();

    console.log('Data Hutang aktif - mode simulasi browser.');

});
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
        console.warn('Struktur Data Piutang belum lengkap.');
        return;
    }

    const panelPiutang = panel[0];

    const formWrapper = panelPiutang.querySelector('.akun-tambah-wrapper');
    const formPanel = panelPiutang.querySelector('.akun-form-panel');

    const inputForm = formPanel?.querySelectorAll(
        'input, select, textarea'
    );

    const filter = panelPiutang.querySelector('.hutang-filter');

    const inputCari = filter?.querySelector('input[type="search"]');
    const selectFilter = filter?.querySelectorAll('select');

    const tabel = panelPiutang.querySelector('.akun-table');
    const tbody = tabel?.querySelector('tbody');

    const cards = halaman.querySelectorAll('.akun-summary-card');

    const catatan = panelPiutang.querySelector('.akun-table-note');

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
        console.warn('Elemen Data Piutang belum sesuai dengan Blade.');
        return;
    }

    // ==================================================
    // REFERENSI FORM
    // ==================================================

    const nomorPiutang = inputForm[0];
    const tanggalPiutang = inputForm[1];
    const namaKlien = inputForm[2];
    const kategoriPiutang = inputForm[3];
    const jumlahPiutang = inputForm[4];
    const jatuhTempo = inputForm[5];
    const keterangan = inputForm[6];

    const filterKategori = selectFilter[0];
    const filterStatus = selectFilter[1];

    // ==================================================
    // DATA PIUTANG
    // ==================================================

    /*
     * Penyimpanan sementara dalam memori browser.
     * Belum menggunakan database.
     */

    let daftarPiutang = [];
    let nomorUrut = 1;

    // ==================================================
    // STYLE
    // ==================================================

    if (!document.getElementById('style-data-piutang')) {

        const style = document.createElement('style');

        style.id = 'style-data-piutang';

        style.textContent = `
            .data-piutang-nominal {
                text-align:right !important;
                white-space:nowrap;
            }

            .data-piutang-status {
                display:inline-block;
                padding:5px 9px;
                border-radius:6px;
                font-size:12px;
                font-weight:600;
                white-space:nowrap;
            }

            .data-piutang-status.lunas {
                background:#dcfce7;
                color:#166534;
            }

            .data-piutang-status.dalam-pembayaran {
                background:#dbeafe;
                color:#1d4ed8;
            }

            .data-piutang-status.belum-dibayar {
                background:#f1f5f9;
                color:#475569;
            }

            .data-piutang-status.jatuh-tempo {
                background:#fee2e2;
                color:#991b1b;
            }

            .data-piutang-kosong {
                text-align:center;
                padding:35px 15px !important;
            }

            .data-piutang-actions {
                display:flex;
                gap:10px;
                margin-top:20px;
                flex-wrap:wrap;
            }

            .data-piutang-actions button {
                padding:10px 18px;
                border:0;
                border-radius:7px;
                cursor:pointer;
                font-weight:600;
            }

            .data-piutang-simpan {
                background:#2563eb;
                color:white;
            }

            .data-piutang-reset {
                background:#e5e7eb;
                color:#374151;
            }

            @media print {
                .data-piutang-tidak-cetak {
                    display:none !important;
                }
            }
        `;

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

    function buatNomorPiutang() {
        const tahun = new Date().getFullYear();

        return `PTG-${tahun}-${String(nomorUrut).padStart(4, '0')}`;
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

    nomorPiutang.readOnly = true;

    // ==================================================
    // NOMOR PIUTANG OTOMATIS
    // ==================================================

    function isiNomorPiutang() {
        nomorPiutang.value = buatNomorPiutang();
    }

    // ==================================================
    // FORMAT INPUT NOMINAL
    // ==================================================

    jumlahPiutang.addEventListener('input', function () {
        const nilai = angka(this.value);

        this.value = nilai
            ? new Intl.NumberFormat('id-ID').format(nilai)
            : '';
    });

    // ==================================================
    // TOMBOL FORM
    // ==================================================

    const tombolForm = document.createElement('div');

    tombolForm.className = 'data-piutang-actions';

    tombolForm.innerHTML = `
        <button type="button" class="data-piutang-simpan">
            Simpan Data Piutang
        </button>

        <button type="button" class="data-piutang-reset">
            Reset Form
        </button>
    `;

    formPanel.appendChild(tombolForm);

    const tombolSimpan = tombolForm.querySelector(
        '.data-piutang-simpan'
    );

    const tombolReset = tombolForm.querySelector(
        '.data-piutang-reset'
    );

    // ==================================================
    // STATUS PIUTANG
    // ==================================================

    function statusPiutang(item) {
        const sisa = item.jumlah - item.diterima;

        if (sisa <= 0) return 'Lunas';

        if (item.diterima > 0) return 'Dalam Pembayaran';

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
        tanggalPiutang.value = tanggalLokal();

        namaKlien.value = '';
        kategoriPiutang.value = '';
        jumlahPiutang.value = '';
        jatuhTempo.value = '';
        keterangan.value = '';

        isiNomorPiutang();
    }

    tombolReset.addEventListener('click', resetForm);

    // ==================================================
    // SIMPAN DATA PIUTANG
    // ==================================================

    function simpanPiutang() {
        const tanggal = tanggalPiutang.value;
        const klien = namaKlien.value.trim();
        const kategori = kategoriPiutang.value;
        const jumlah = angka(jumlahPiutang.value);
        const tempo = jatuhTempo.value;

        if (!tanggal || !klien || !kategori || jumlah <= 0) {
            alert(
                'Mohon lengkapi tanggal, nama klien, kategori, dan jumlah piutang.'
            );
            return;
        }

        if (tempo && tempo < tanggal) {
            alert('Jatuh tempo tidak boleh lebih awal dari tanggal piutang.');
            return;
        }

        const data = {
            id: nomorUrut,
            nomor: nomorPiutang.value,
            tanggal,
            klien,
            kategori,
            jumlah,
            diterima:0,
            jatuhTempo:tempo,
            keterangan:keterangan.value.trim()
        };

        daftarPiutang.push(data);

        nomorUrut++;

        renderSemua();

        resetForm();

        formWrapper.open = false;

        alert('Data piutang berhasil dicatat.');
    }

    tombolSimpan.addEventListener('click', simpanPiutang);

    // ==================================================
    // UPDATE RINGKASAN
    // ==================================================

    function updateRingkasan() {
        let totalPiutang = 0;
        let totalDiterima = 0;
        let totalSisa = 0;
        let belumLunas = 0;

        daftarPiutang.forEach(item => {
            const sisa = Math.max(0, item.jumlah - item.diterima);

            totalPiutang += item.jumlah;
            totalDiterima += item.diterima;
            totalSisa += sisa;

            if (sisa > 0) belumLunas++;
        });

        const nilai = [
            rupiah(totalPiutang),
            rupiah(totalDiterima),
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

        return item.kategori.toLowerCase() === pilihan.toLowerCase();
    }

    // ==================================================
    // FILTER STATUS
    // ==================================================

    function cocokStatus(item, pilihan) {
        if (!pilihan || pilihan === 'Semua Status') {
            return true;
        }

        return statusPiutang(item) === pilihan;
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

        const hasil = daftarPiutang.filter(item => {
            const cocokCari =
                item.nomor.toLowerCase().includes(kataKunci) ||
                item.klien.toLowerCase().includes(kataKunci);

            return cocokCari &&
                cocokKategori(item, kategori) &&
                cocokStatus(item, status);
        });

        if (!hasil.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="10" class="data-piutang-kosong">
                        <strong>
                            ${daftarPiutang.length
                                ? 'Data piutang tidak ditemukan.'
                                : 'Belum ada data piutang.'}
                        </strong>
                        <br>
                        <small>
                            ${daftarPiutang.length
                                ? 'Silakan ubah pencarian atau filter.'
                                : 'Data piutang yang dicatat akan ditampilkan di sini.'}
                        </small>
                    </td>
                </tr>
            `;

            return;
        }

        hasil.forEach((item, index) => {
            const sisa = Math.max(0, item.jumlah - item.diterima);
            const statusItem = statusPiutang(item);

            const row = document.createElement('tr');

            row.innerHTML = `
                <td>${index + 1}</td>
                <td>${escapeHtml(item.nomor)}</td>
                <td>${formatTanggal(item.tanggal)}</td>
                <td>${escapeHtml(item.klien)}</td>
                <td>${escapeHtml(item.kategori)}</td>
                <td class="data-piutang-nominal">
                    ${rupiah(item.jumlah)}
                </td>
                <td class="data-piutang-nominal">
                    ${rupiah(item.diterima)}
                </td>
                <td class="data-piutang-nominal">
                    ${rupiah(sisa)}
                </td>
                <td>${formatTanggal(item.jatuhTempo)}</td>
                <td>
                    <span class="data-piutang-status ${classStatus(statusItem)}">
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
                    Jumlah data piutang:
                    <strong>${daftarPiutang.length}</strong>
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
                <td colspan="10" class="data-piutang-kosong">
                    <strong>Belum ada data piutang.</strong>
                    <br>
                    <small>
                        Data piutang yang dicatat akan ditampilkan di sini.
                    </small>
                </td>
            </tr>
        `;

        if (catatan) {
            catatan.innerHTML = `
                <span>Daftar tagihan dan penerimaan pembayaran kantor.</span>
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

    console.log('Data Piutang aktif - mode simulasi browser.');

});
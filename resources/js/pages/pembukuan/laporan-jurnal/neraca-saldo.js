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

    const panel = halaman.querySelectorAll('.akun-panel');

    if (panel.length < 2) {
        console.warn('Struktur halaman Neraca Saldo belum lengkap.');
        return;
    }

    const panelFilter = panel[0];
    const panelTabel = panel[1];

    const filterSelect = panelFilter.querySelectorAll('select');
    const filterTanggal = panelFilter.querySelectorAll('input[type="date"]');
    const tombol = panelFilter.querySelectorAll('button');

    const ringkasan = halaman.querySelector(
        ':scope > .akun-summary-grid'
    );

    const tabel = panelTabel.querySelector('.akun-table');
    const tbody = tabel?.querySelector('tbody');
    const tfoot = tabel?.querySelector('tfoot');
    const catatan = panelTabel.querySelector('.akun-table-note');

    if (
        filterSelect.length < 2 ||
        filterTanggal.length < 2 ||
        tombol.length < 3 ||
        !ringkasan ||
        !tbody ||
        !tfoot
    ) {
        console.warn('Elemen Neraca Saldo belum sesuai dengan struktur Blade.');
        return;
    }

    const filterPeriode = filterSelect[0];
    const filterKelompok = filterSelect[1];

    const tanggalAwal = filterTanggal[0];
    const tanggalAkhir = filterTanggal[1];

    // ==================================================
    // MASTER AKUN
    // ==================================================

    const daftarAkun = [
        // ASET
        { kode: '1-100', nama: 'Kas', kelompok: 'Aset', normal: 'debit' },
        { kode: '1-101', nama: 'Bank', kelompok: 'Aset', normal: 'debit' },
        { kode: '1-102', nama: 'Piutang', kelompok: 'Aset', normal: 'debit' },
        { kode: '1-200', nama: 'Peralatan Kantor', kelompok: 'Aset', normal: 'debit' },
        { kode: '1-201', nama: 'Kendaraan', kelompok: 'Aset', normal: 'debit' },
        { kode: '1-202', nama: 'Bangunan', kelompok: 'Aset', normal: 'debit' },

        // KEWAJIBAN
        { kode: '2-100', nama: 'Hutang Usaha', kelompok: 'Hutang', normal: 'kredit' },
        { kode: '2-102', nama: 'Hutang Gaji Karyawan', kelompok: 'Hutang', normal: 'kredit' },
        { kode: '2-103', nama: 'Hutang Biaya Operasional', kelompok: 'Hutang', normal: 'kredit' },
        { kode: '2-104', nama: 'Hutang Pajak', kelompok: 'Hutang', normal: 'kredit' },

        // MODAL
        { kode: '3-100', nama: 'Modal Pemilik', kelompok: 'Modal', normal: 'kredit' },
        { kode: '3-101', nama: 'Tambahan Modal', kelompok: 'Modal', normal: 'kredit' },
        { kode: '3-102', nama: 'Prive Pemilik', kelompok: 'Modal', normal: 'debit' },
        { kode: '3-103', nama: 'Saldo Laba', kelompok: 'Modal', normal: 'kredit' },

        // PENDAPATAN
        { kode: '4-100', nama: 'Pendapatan Jasa Notaris', kelompok: 'Pendapatan', normal: 'kredit' },

        // BEBAN
        { kode: '5-100', nama: 'Beban Gaji Karyawan', kelompok: 'Beban', normal: 'debit' }
    ];

    // ==================================================
    // STYLE
    // ==================================================

    const style = document.createElement('style');

    style.textContent = `
        .neraca-saldo-nominal {
            text-align:right !important;
            white-space:nowrap;
        }

        .neraca-saldo-total {
            font-weight:700;
        }

        .neraca-saldo-status {
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:6px 11px;
            border-radius:6px;
            font-size:12px;
            font-weight:600;
        }

        .neraca-saldo-status.seimbang {
            background:#dcfce7;
            color:#166534;
        }

        .neraca-saldo-status.tidak-seimbang {
            background:#fee2e2;
            color:#991b1b;
        }

        .neraca-saldo-status.belum-dihitung {
            background:#f1f5f9;
            color:#475569;
        }

        .neraca-saldo-kosong {
            text-align:center;
            padding:35px 15px !important;
        }

        @media print {
            .neraca-saldo-tidak-cetak {
                display:none !important;
            }

            .akun-panel {
                break-inside:avoid;
            }
        }
    `;

    document.head.appendChild(style);

    // ==================================================
    // HELPER
    // ==================================================

    function rupiah(nilai) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(Number(nilai) || 0);
    }

    function angka(nilai) {
        const hasil = Number(
            String(nilai ?? '').replace(/[^\d.-]/g, '')
        );

        return Number.isFinite(hasil) ? hasil : 0;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function tanggalLokal(date) {
        const tahun = date.getFullYear();
        const bulan = String(date.getMonth() + 1).padStart(2, '0');
        const hari = String(date.getDate()).padStart(2, '0');

        return `${tahun}-${bulan}-${hari}`;
    }

    // ==================================================
    // AKTIFKAN FILTER
    // ==================================================

    filterPeriode.disabled = false;
    filterKelompok.disabled = false;

    tanggalAwal.disabled = false;
    tanggalAkhir.disabled = false;

    tombol.forEach(button => {
        button.disabled = false;
    });

    filterPeriode.innerHTML = `
        <option value="">Pilih Periode</option>
        <option value="bulanan">Bulanan</option>
        <option value="tahunan">Tahunan</option>
        <option value="khusus">Periode Khusus</option>
    `;

    filterKelompok.innerHTML = `
        <option value="">Semua Kelompok Akun</option>
        <option value="Aset">Aset</option>
        <option value="Hutang">Hutang</option>
        <option value="Modal">Modal</option>
        <option value="Pendapatan">Pendapatan</option>
        <option value="Beban">Beban</option>
    `;

    const sekarang = new Date();
    const tahun = sekarang.getFullYear();
    const bulan = sekarang.getMonth();

    tanggalAwal.value = `${tahun}-${String(bulan + 1).padStart(2, '0')}-01`;
    tanggalAkhir.value = tanggalLokal(sekarang);

    // ==================================================
    // PERIODE OTOMATIS
    // ==================================================

    filterPeriode.addEventListener('change', function () {
        const sekarang = new Date();
        const tahun = sekarang.getFullYear();
        const bulan = sekarang.getMonth();

        if (filterPeriode.value === 'bulanan') {
            tanggalAwal.value =
                `${tahun}-${String(bulan + 1).padStart(2, '0')}-01`;

            tanggalAkhir.value = tanggalLokal(sekarang);
        }

        if (filterPeriode.value === 'tahunan') {
            tanggalAwal.value = `${tahun}-01-01`;
            tanggalAkhir.value = tanggalLokal(sekarang);
        }

        if (filterPeriode.value === 'khusus') {
            tanggalAwal.value = '';
            tanggalAkhir.value = '';
        }
    });

    // ==================================================
    // SUMBER DATA JURNAL
    // ==================================================

    /*
     * Data transaksi akan dihubungkan dengan modul Jurnal Umum.
     *
     * Format data yang diperlukan:
     *
     * {
     *     tanggal: '2026-01-10',
     *     nomorJurnal: 'JU-001',
     *     kodeAkun: '1-100',
     *     debit: 1000000,
     *     kredit: 0
     * }
     *
     * Belum ada sumber transaksi bersama pada tahap simulasi.
     * Jangan mengisi transaksi fiktif.
     */

    function ambilDataJurnal() {
        return [];
    }

    // ==================================================
    // HITUNG SALDO AKUN
    // ==================================================

    function hitungSaldoAkun(akun, transaksi) {
        let totalDebit = 0;
        let totalKredit = 0;

        transaksi.forEach(item => {
            totalDebit += angka(item.debit);
            totalKredit += angka(item.kredit);
        });

        const saldoBersih = totalDebit - totalKredit;

        let debit = 0;
        let kredit = 0;

        if (saldoBersih > 0) {
            debit = saldoBersih;
        } else if (saldoBersih < 0) {
            kredit = Math.abs(saldoBersih);
        }

        return {
            totalDebit,
            totalKredit,
            debit,
            kredit
        };
    }

    // ==================================================
    // RINGKASAN
    // ==================================================

    function updateRingkasan(totalAkun, totalDebit, totalKredit) {
        const selisih = totalDebit - totalKredit;

        const cards = ringkasan.querySelectorAll('.akun-summary-card');

        const nilai = [
            totalAkun,
            totalDebit,
            totalKredit,
            Math.abs(selisih)
        ];

        cards.forEach((card, index) => {
            const strong = card.querySelector('strong');

            if (!strong) return;

            strong.textContent = index === 0
                ? String(nilai[index])
                : rupiah(nilai[index]);
        });
    }

    // ==================================================
    // STATUS KESEIMBANGAN
    // ==================================================

    function updateStatus(totalDebit, totalKredit, sudahDihitung) {
        if (!catatan) return;

        const selisih = Math.abs(totalDebit - totalKredit);

        let status = 'Belum dihitung';
        let classStatus = 'belum-dihitung';

        if (sudahDihitung) {
            if (selisih < 1) {
                status = 'Seimbang';
                classStatus = 'seimbang';
            } else {
                status = 'Tidak Seimbang';
                classStatus = 'tidak-seimbang';
            }
        }

        catatan.innerHTML = `
            <span>
                Status keseimbangan:
                <strong class="neraca-saldo-status ${classStatus}">
                    ${status}
                </strong>
            </span>
            <span>
                Selisih: <strong>${rupiah(selisih)}</strong>
            </span>
        `;
    }

    // ==================================================
    // TAMPILKAN NERACA SALDO
    // ==================================================

    function tampilkanNeracaSaldo() {
        if (!filterPeriode.value) {
            alert('Silakan pilih jenis periode.');
            return;
        }

        if (!tanggalAwal.value || !tanggalAkhir.value) {
            alert('Silakan tentukan tanggal awal dan tanggal akhir.');
            return;
        }

        if (tanggalAwal.value > tanggalAkhir.value) {
            alert('Tanggal awal tidak boleh melebihi tanggal akhir.');
            return;
        }

        const seluruhJurnal = ambilDataJurnal();

        const hasil = [];

        daftarAkun.forEach(akun => {
            if (
                filterKelompok.value &&
                akun.kelompok !== filterKelompok.value
            ) {
                return;
            }

            const transaksi = seluruhJurnal.filter(item => {
                return item.kodeAkun === akun.kode &&
                    item.tanggal >= tanggalAwal.value &&
                    item.tanggal <= tanggalAkhir.value;
            });

            const saldo = hitungSaldoAkun(akun, transaksi);

            // Akun tanpa mutasi tidak ditampilkan.
            if (
                saldo.debit === 0 &&
                saldo.kredit === 0
            ) {
                return;
            }

            hasil.push({
                ...akun,
                ...saldo
            });
        });

        // ==================================================
        // RENDER TABEL
        // ==================================================

        tbody.innerHTML = '';

        let totalDebit = 0;
        let totalKredit = 0;

        if (!hasil.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="neraca-saldo-kosong">
                        <strong>Belum ada data neraca saldo.</strong>
                        <br>
                        <small>
                            Belum tersedia transaksi jurnal pada periode
                            yang dipilih.
                        </small>
                    </td>
                </tr>
            `;
        } else {
            hasil.forEach((akun, index) => {
                totalDebit += akun.debit;
                totalKredit += akun.kredit;

                const row = document.createElement('tr');

                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${escapeHtml(akun.kode)}</td>
                    <td>${escapeHtml(akun.nama)}</td>
                    <td>${escapeHtml(akun.kelompok)}</td>
                    <td class="neraca-saldo-nominal">
                        ${akun.debit ? rupiah(akun.debit) : '-'}
                    </td>
                    <td class="neraca-saldo-nominal">
                        ${akun.kredit ? rupiah(akun.kredit) : '-'}
                    </td>
                `;

                tbody.appendChild(row);
            });
        }

        // ==================================================
        // UPDATE TOTAL TABEL
        // ==================================================

        const kolomTotal = tfoot.querySelectorAll('th');

        if (kolomTotal.length >= 2) {
            kolomTotal[kolomTotal.length - 2].textContent =
                rupiah(totalDebit);

            kolomTotal[kolomTotal.length - 1].textContent =
                rupiah(totalKredit);
        }

        // ==================================================
        // UPDATE RINGKASAN DAN STATUS
        // ==================================================

        updateRingkasan(
            hasil.length,
            totalDebit,
            totalKredit
        );

        updateStatus(
            totalDebit,
            totalKredit,
            true
        );

        console.log('Neraca Saldo berhasil dihitung.', {
            periode: {
                awal: tanggalAwal.value,
                akhir: tanggalAkhir.value
            },
            jumlahAkun: hasil.length,
            totalDebit,
            totalKredit,
            selisih: totalDebit - totalKredit
        });
    }

    // ==================================================
    // RESET TAMPILAN
    // ==================================================

    function resetNeracaSaldo() {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="neraca-saldo-kosong">
                    <strong>Belum ada data neraca saldo.</strong>
                    <br>
                    <small>
                        Data saldo akun akan ditampilkan setelah
                        transaksi dan jurnal pembukuan tersedia.
                    </small>
                </td>
            </tr>
        `;

        const kolomTotal = tfoot.querySelectorAll('th');

        if (kolomTotal.length >= 2) {
            kolomTotal[kolomTotal.length - 2].textContent = rupiah(0);
            kolomTotal[kolomTotal.length - 1].textContent = rupiah(0);
        }

        updateRingkasan(0, 0, 0);
        updateStatus(0, 0, false);
    }

    // ==================================================
    // CETAK LAPORAN
    // ==================================================

    function cetakLaporan() {
        if (!filterPeriode.value || !tanggalAwal.value || !tanggalAkhir.value) {
            alert('Tentukan periode dan tampilkan laporan terlebih dahulu.');
            return;
        }

        window.print();
    }

    // ==================================================
    // EKSPOR CSV
    // ==================================================

    function eksporExcel() {
        if (!filterPeriode.value || !tanggalAwal.value || !tanggalAkhir.value) {
            alert('Tentukan periode dan tampilkan laporan terlebih dahulu.');
            return;
        }

        const rows = Array.from(tbody.querySelectorAll('tr'));

        const memilikiData = rows.some(row => {
            return row.querySelectorAll('td').length === 6;
        });

        if (!memilikiData) {
            alert('Belum ada data neraca saldo untuk diekspor.');
            return;
        }

        const header = [
            'No.',
            'Kode Akun',
            'Nama Akun',
            'Kelompok Akun',
            'Debit',
            'Kredit'
        ];

        const data = rows.map(row => {
            return Array.from(row.querySelectorAll('td')).map(cell => {
                return cell.textContent.trim();
            });
        });

        const csv = [
            ['NERACA SALDO'],
            ['Periode', filterPeriode.value],
            ['Dari Tanggal', tanggalAwal.value],
            ['Sampai Tanggal', tanggalAkhir.value],
            [],
            header,
            ...data,
            [],
            [
                'Total',
                '',
                '',
                '',
                tfoot.querySelectorAll('th')[1]?.textContent.trim() || 'Rp 0',
                tfoot.querySelectorAll('th')[2]?.textContent.trim() || 'Rp 0'
            ]
        ].map(row => {
            return row.map(value => {
                return `"${String(value ?? '').replace(/"/g, '""')}"`;
            }).join(';');
        }).join('\r\n');

        const blob = new Blob(
            ['\uFEFF' + csv],
            { type: 'text/csv;charset=utf-8;' }
        );

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download =
            `Neraca-Saldo-${tanggalAwal.value}-${tanggalAkhir.value}.csv`;

        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);
    }

    // ==================================================
    // EVENT TOMBOL
    // ==================================================

    tombol[0].addEventListener('click', tampilkanNeracaSaldo);
    tombol[1].addEventListener('click', cetakLaporan);
    tombol[2].addEventListener('click', eksporExcel);

    // ==================================================
    // INISIALISASI
    // ==================================================

    resetNeracaSaldo();

    console.log('Neraca Saldo aktif - mode simulasi browser.');
});
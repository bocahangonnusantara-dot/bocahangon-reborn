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

    if (panel.length < 4) {
        console.warn('Struktur halaman Laporan Rugi Laba belum lengkap.');
        return;
    }

    const panelFilter = panel[0];
    const panelPendapatan = panel[1];
    const panelBeban = panel[2];
    const panelPerhitungan = panel[3];

    // ==================================================
    // REFERENSI ELEMEN BLADE
    // ==================================================

    const selectPeriode = panelFilter.querySelector('select');
    const inputTanggal = panelFilter.querySelectorAll('input[type="date"]');
    const tombol = panelFilter.querySelectorAll('button');

    const tabelPendapatan = panelPendapatan.querySelector('.akun-table');
    const tabelBeban = panelBeban.querySelector('.akun-table');
    const tabelPerhitungan = panelPerhitungan.querySelector('.akun-table');

    const tbodyPendapatan = tabelPendapatan?.querySelector('tbody');
    const tbodyBeban = tabelBeban?.querySelector('tbody');
    const tbodyPerhitungan = tabelPerhitungan?.querySelector('tbody');

    const cards = halaman.querySelectorAll(
        ':scope > .akun-summary-grid .akun-summary-card'
    );

    const catatan = panelPerhitungan.querySelector('.akun-table-note');

    if (
        !selectPeriode ||
        inputTanggal.length < 2 ||
        tombol.length < 3 ||
        !tbodyPendapatan ||
        !tbodyBeban ||
        !tbodyPerhitungan ||
        cards.length < 4
    ) {
        console.warn('Elemen Laporan Rugi Laba belum sesuai dengan Blade.');
        return;
    }

    const tanggalAwal = inputTanggal[0];
    const tanggalAkhir = inputTanggal[1];

    // ==================================================
    // MASTER AKUN PENDAPATAN
    // Mengikuti kode akun di rugi-laba.blade.php
    // ==================================================

    const daftarPendapatan = [
        {
            kode: '4-100',
            nama: 'Pendapatan Jasa Notaris'
        },
        {
            kode: '4-101',
            nama: 'Pendapatan Legalisasi'
        },
        {
            kode: '4-102',
            nama: 'Pendapatan Waarmerking'
        },
        {
            kode: '4-103',
            nama: 'Pendapatan Jasa PPAT'
        },
        {
            kode: '4-104',
            nama: 'Pendapatan Konsultasi'
        },
        {
            kode: '4-105',
            nama: 'Pendapatan Administrasi'
        },
        {
            kode: '4-106',
            nama: 'Pendapatan Lain-lain'
        }
    ];

    // ==================================================
    // MASTER AKUN BEBAN
    // Mengikuti kode akun di rugi-laba.blade.php
    // ==================================================

    const daftarBeban = [
        {
            kode: '5-100',
            nama: 'Beban Gaji Karyawan'
        },
        {
            kode: '5-101',
            nama: 'Beban Tunjangan Karyawan'
        },
        {
            kode: '5-102',
            nama: 'Beban Listrik'
        },
        {
            kode: '5-103',
            nama: 'Beban Air'
        },
        {
            kode: '5-104',
            nama: 'Beban Internet dan Telepon'
        },
        {
            kode: '5-105',
            nama: 'Beban ATK'
        },
        {
            kode: '5-106',
            nama: 'Beban Transportasi'
        },
        {
            kode: '5-107',
            nama: 'Beban Penyusutan'
        },
        {
            kode: '5-108',
            nama: 'Beban Administrasi Bank'
        },
        {
            kode: '5-109',
            nama: 'Beban Pajak'
        },
        {
            kode: '5-110',
            nama: 'Beban Lain-lain'
        }
    ];

    // ==================================================
    // STYLE
    // ==================================================

    const style = document.createElement('style');

    style.textContent = `
        .rugi-laba-nominal {
            text-align:right !important;
            white-space:nowrap;
        }

        .rugi-laba-total {
            font-weight:700;
        }

        .rugi-laba-status {
            display:inline-block;
            padding:6px 11px;
            border-radius:6px;
            font-size:12px;
            font-weight:700;
        }

        .rugi-laba-status.laba {
            background:#dcfce7;
            color:#166534;
        }

        .rugi-laba-status.rugi {
            background:#fee2e2;
            color:#991b1b;
        }

        .rugi-laba-status.impas {
            background:#f1f5f9;
            color:#475569;
        }

        .rugi-laba-status.belum-dihitung {
            background:#f1f5f9;
            color:#475569;
        }

        @media print {
            .rugi-laba-tidak-cetak {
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
    // AKTIFKAN FILTER DAN TOMBOL
    // ==================================================

    selectPeriode.disabled = false;

    tanggalAwal.disabled = false;
    tanggalAkhir.disabled = false;

    tombol.forEach(button => {
        button.disabled = false;
    });

    selectPeriode.innerHTML = `
        <option value="">Pilih Periode</option>
        <option value="bulanan">Bulanan</option>
        <option value="triwulanan">Triwulanan</option>
        <option value="semesteran">Semesteran</option>
        <option value="tahunan">Tahunan</option>
        <option value="khusus">Periode Khusus</option>
    `;

    // Default periode tahun berjalan sampai hari ini.
    const sekarang = new Date();
    const tahunSekarang = sekarang.getFullYear();

    tanggalAwal.value = `${tahunSekarang}-01-01`;
    tanggalAkhir.value = tanggalLokal(sekarang);

    // ==================================================
    // PENGATURAN PERIODE OTOMATIS
    // ==================================================

    selectPeriode.addEventListener('change', function () {
        const sekarang = new Date();
        const tahun = sekarang.getFullYear();
        const bulan = sekarang.getMonth();

        let awal;
        let akhir;

        switch (selectPeriode.value) {
            case 'bulanan':
                awal = new Date(tahun, bulan, 1);
                akhir = sekarang;
                break;

            case 'triwulanan': {
                const awalTriwulan = Math.floor(bulan / 3) * 3;

                awal = new Date(tahun, awalTriwulan, 1);
                akhir = new Date(tahun, awalTriwulan + 3, 0);
                break;
            }

            case 'semesteran': {
                const awalSemester = bulan < 6 ? 0 : 6;

                awal = new Date(tahun, awalSemester, 1);
                akhir = new Date(tahun, awalSemester + 6, 0);
                break;
            }

            case 'tahunan':
                awal = new Date(tahun, 0, 1);
                akhir = sekarang;
                break;

            case 'khusus':
                tanggalAwal.value = '';
                tanggalAkhir.value = '';
                return;

            default:
                return;
        }

        tanggalAwal.value = tanggalLokal(awal);
        tanggalAkhir.value = tanggalLokal(akhir);
    });

    // ==================================================
    // SUMBER DATA JURNAL
    // ==================================================

    /*
     * Data jurnal akan dihubungkan dengan modul Jurnal Umum.
     *
     * Format transaksi yang diperlukan:
     *
     * {
     *     tanggal: '2026-01-10',
     *     nomorJurnal: 'JU-001',
     *     kodeAkun: '4-100',
     *     debit: 0,
     *     kredit: 5000000
     * }
     *
     * Untuk akun pendapatan:
     * Saldo = Kredit - Debit.
     *
     * Untuk akun beban:
     * Saldo = Debit - Kredit.
     *
     * Saat ini belum ada sumber transaksi bersama.
     * Tidak dibuat transaksi contoh atau saldo fiktif.
     */

    function ambilDataJurnal() {
        return [];
    }

    // ==================================================
    // AMBIL MUTASI AKUN DALAM PERIODE
    // ==================================================

    function hitungSaldoAkun(akun, seluruhJurnal) {
        const transaksi = seluruhJurnal.filter(item => {
            return item.kodeAkun === akun.kode &&
                item.tanggal >= tanggalAwal.value &&
                item.tanggal <= tanggalAkhir.value;
        });

        let totalDebit = 0;
        let totalKredit = 0;

        transaksi.forEach(item => {
            totalDebit += angka(item.debit);
            totalKredit += angka(item.kredit);
        });

        return Math.max(0, akun.kode.startsWith('4-')
            ? totalKredit - totalDebit
            : totalDebit - totalKredit);
    }

    // ==================================================
    // UPDATE RINCIAN PENDAPATAN DAN BEBAN
    // ==================================================

    function updateRincian(tbody, daftarAkun, seluruhJurnal) {
        let total = 0;

        daftarAkun.forEach(akun => {
            const nilai = hitungSaldoAkun(akun, seluruhJurnal);

            total += nilai;

            const baris = Array.from(tbody.querySelectorAll('tr')).find(row => {
                const kolomKode = row.querySelector('td');

                return kolomKode &&
                    kolomKode.textContent.trim() === akun.kode;
            });

            if (!baris) return;

            const kolom = baris.querySelectorAll('td');
            const kolomJumlah = kolom[kolom.length - 1];

            if (kolomJumlah) {
                kolomJumlah.textContent = rupiah(nilai);
                kolomJumlah.classList.add('rugi-laba-nominal');
            }
        });

        return total;
    }

    // ==================================================
    // UPDATE TOTAL PADA FOOTER
    // ==================================================

    function updateFooter(tabel, nilai) {
        const footer = tabel.querySelector('tfoot');

        if (!footer) return;

        const kolom = footer.querySelectorAll('th');

        const kolomTotal = kolom[kolom.length - 1];

        if (kolomTotal) {
            kolomTotal.textContent = rupiah(nilai);
            kolomTotal.classList.add('rugi-laba-nominal');
        }
    }

    // ==================================================
    // UPDATE PERHITUNGAN LABA RUGI
    // ==================================================

    function updatePerhitungan(totalPendapatan, totalBeban) {
        const labaRugi = totalPendapatan - totalBeban;

        const baris = tbodyPerhitungan.querySelectorAll('tr');

        if (baris[0]) {
            const kolom = baris[0].querySelectorAll('td');

            if (kolom.length >= 2) {
                kolom[kolom.length - 1].textContent = rupiah(totalPendapatan);
                kolom[kolom.length - 1].classList.add('rugi-laba-nominal');
            }
        }

        if (baris[1]) {
            const kolom = baris[1].querySelectorAll('td');

            if (kolom.length >= 2) {
                kolom[kolom.length - 1].textContent = rupiah(totalBeban);
                kolom[kolom.length - 1].classList.add('rugi-laba-nominal');
            }
        }

        const footer = tabelPerhitungan.querySelector('tfoot tr');
        const kolomFooter = footer?.querySelectorAll('th');

        if (kolomFooter?.length >= 2) {
            kolomFooter[kolomFooter.length - 1].textContent = rupiah(
                Math.abs(labaRugi)
            );

            kolomFooter[kolomFooter.length - 1].classList.add(
                'rugi-laba-nominal'
            );

            kolomFooter[0].textContent = labaRugi > 0
                ? 'LABA BERSIH'
                : labaRugi < 0
                    ? 'RUGI BERSIH'
                    : 'IMPAS';
        }

        return labaRugi;
    }

    // ==================================================
    // UPDATE KARTU RINGKASAN
    // ==================================================

    function updateRingkasan(totalPendapatan, totalBeban, labaRugi, sudahDihitung) {
        const status = !sudahDihitung
            ? 'Belum Dihitung'
            : labaRugi > 0
                ? 'LABA'
                : labaRugi < 0
                    ? 'RUGI'
                    : 'IMPAS';

        const nilai = [
            rupiah(totalPendapatan),
            rupiah(totalBeban),
            rupiah(Math.abs(labaRugi)),
            status
        ];

        cards.forEach((card, index) => {
            const strong = card.querySelector('strong');

            if (strong) {
                strong.textContent = nilai[index];
            }

            if (index === 3 && strong) {
                strong.classList.remove(
                    'rugi-laba-status',
                    'laba',
                    'rugi',
                    'impas',
                    'belum-dihitung'
                );

                if (sudahDihitung) {
                    strong.classList.add(
                        'rugi-laba-status',
                        labaRugi > 0
                            ? 'laba'
                            : labaRugi < 0
                                ? 'rugi'
                                : 'impas'
                    );
                } else {
                    strong.classList.add(
                        'rugi-laba-status',
                        'belum-dihitung'
                    );
                }
            }

            const small = card.querySelector('small');

            if (small && index === 3) {
                small.textContent = !sudahDihitung
                    ? 'Menunggu data pembukuan'
                    : labaRugi > 0
                        ? 'Pendapatan lebih besar dari beban'
                        : labaRugi < 0
                            ? 'Beban lebih besar dari pendapatan'
                            : 'Pendapatan sama dengan beban';
            }
        });
    }

    // ==================================================
    // TAMPILKAN LAPORAN
    // ==================================================

    function tampilkanLaporan() {
        if (!selectPeriode.value) {
            alert('Silakan pilih jenis periode laporan.');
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

        const totalPendapatan = updateRincian(
            tbodyPendapatan,
            daftarPendapatan,
            seluruhJurnal
        );

        const totalBeban = updateRincian(
            tbodyBeban,
            daftarBeban,
            seluruhJurnal
        );

        updateFooter(tabelPendapatan, totalPendapatan);
        updateFooter(tabelBeban, totalBeban);

        const labaRugi = updatePerhitungan(
            totalPendapatan,
            totalBeban
        );

        updateRingkasan(
            totalPendapatan,
            totalBeban,
            labaRugi,
            true
        );

        if (catatan) {
            catatan.innerHTML = `
                <span>
                    Periode:
                    <strong>${escapeHtml(tanggalAwal.value)}</strong>
                    s.d.
                    <strong>${escapeHtml(tanggalAkhir.value)}</strong>
                </span>

                <span>
                    Status:
                    <strong>
                        ${labaRugi > 0
                            ? 'Laba'
                            : labaRugi < 0
                                ? 'Rugi'
                                : 'Impas'}
                    </strong>
                </span>
            `;
        }

        console.log('Laporan Rugi Laba berhasil dihitung.', {
            periodeAwal: tanggalAwal.value,
            periodeAkhir: tanggalAkhir.value,
            totalPendapatan,
            totalBeban,
            labaRugi
        });
    }

    // ==================================================
    // RESET LAPORAN
    // ==================================================

    function resetLaporan() {
        [...daftarPendapatan, ...daftarBeban].forEach(akun => {
            const tbody = akun.kode.startsWith('4-')
                ? tbodyPendapatan
                : tbodyBeban;

            const baris = Array.from(tbody.querySelectorAll('tr')).find(row => {
                return row.querySelector('td')?.textContent.trim() === akun.kode;
            });

            if (!baris) return;

            const kolom = baris.querySelectorAll('td');

            if (kolom.length) {
                kolom[kolom.length - 1].textContent = rupiah(0);
            }
        });

        updateFooter(tabelPendapatan, 0);
        updateFooter(tabelBeban, 0);
        updatePerhitungan(0, 0);
        updateRingkasan(0, 0, 0, false);

        if (catatan) {
            catatan.innerHTML = `
                <span>
                    Perhitungan: Total Pendapatan dikurangi Total Beban.
                </span>
                <span>Belum terhubung ke database.</span>
            `;
        }
    }

    // ==================================================
    // CETAK LAPORAN
    // ==================================================

    function cetakLaporan() {
        if (!selectPeriode.value || !tanggalAwal.value || !tanggalAkhir.value) {
            alert('Tentukan periode dan tampilkan laporan terlebih dahulu.');
            return;
        }

        window.print();
    }

    // ==================================================
    // EKSPOR CSV
    // ==================================================

    function eksporExcel() {
        if (!selectPeriode.value || !tanggalAwal.value || !tanggalAkhir.value) {
            alert('Tentukan periode dan tampilkan laporan terlebih dahulu.');
            return;
        }

        const barisCSV = [
            ['LAPORAN RUGI LABA'],
            ['Dari Tanggal', tanggalAwal.value],
            ['Sampai Tanggal', tanggalAkhir.value],
            [],
            ['PENDAPATAN'],
            ['Kode Akun', 'Nama Akun', 'Jumlah']
        ];

        function ambilBarisCSV(tbody) {
            return Array.from(tbody.querySelectorAll('tr'))
                .filter(row => row.querySelectorAll('td').length === 3)
                .map(row => {
                    return Array.from(row.querySelectorAll('td')).map(cell => {
                        return cell.textContent.trim();
                    });
                });
        }

        barisCSV.push(...ambilBarisCSV(tbodyPendapatan));

        barisCSV.push(
            ['TOTAL PENDAPATAN', '', tabelPendapatan.querySelector('tfoot th:last-child')?.textContent.trim() || 'Rp 0'],
            [],
            ['BEBAN'],
            ['Kode Akun', 'Nama Akun', 'Jumlah']
        );

        barisCSV.push(...ambilBarisCSV(tbodyBeban));

        barisCSV.push(
            ['TOTAL BEBAN', '', tabelBeban.querySelector('tfoot th:last-child')?.textContent.trim() || 'Rp 0'],
            [],
            ['PERHITUNGAN LABA RUGI'],
            ['Keterangan', 'Jumlah'],
            [
                'Total Pendapatan',
                tbodyPerhitungan.querySelector('tr:nth-child(1) td:last-child')?.textContent.trim() || 'Rp 0'
            ],
            [
                'Total Beban',
                tbodyPerhitungan.querySelector('tr:nth-child(2) td:last-child')?.textContent.trim() || 'Rp 0'
            ],
            [
                tabelPerhitungan.querySelector('tfoot th:first-child')?.textContent.trim() || 'LABA / RUGI BERSIH',
                tabelPerhitungan.querySelector('tfoot th:last-child')?.textContent.trim() || 'Rp 0'
            ]
        );

        const csv = barisCSV.map(row => {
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
        link.download = `Laporan-Rugi-Laba-${tanggalAwal.value}-${tanggalAkhir.value}.csv`;

        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);
    }

    // ==================================================
    // EVENT TOMBOL
    // ==================================================

    tombol[0].addEventListener('click', tampilkanLaporan);
    tombol[1].addEventListener('click', cetakLaporan);
    tombol[2].addEventListener('click', eksporExcel);

    // ==================================================
    // INISIALISASI
    // ==================================================

    resetLaporan();

    console.log('Laporan Rugi Laba aktif - mode simulasi browser.');
});
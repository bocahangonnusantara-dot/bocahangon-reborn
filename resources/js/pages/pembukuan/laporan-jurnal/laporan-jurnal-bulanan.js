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
        console.warn('Struktur Laporan Jurnal Bulanan belum lengkap.');
        return;
    }

    const panelFilter = panel[0];
    const panelDaftar = panel[1];

    // ==================================================
    // REFERENSI ELEMEN BLADE
    // ==================================================

    const selects = panelFilter.querySelectorAll('select');
    const tombol = panelFilter.querySelectorAll('button');

    const ringkasan = halaman.querySelectorAll(
        ':scope > .akun-summary-grid'
    );

    const tabel = panelDaftar.querySelector('.akun-table');
    const tbody = tabel?.querySelector('tbody');
    const tfoot = tabel?.querySelector('tfoot');
    const catatan = panelDaftar.querySelector('.akun-table-note');

    if (
        selects.length < 2 ||
        tombol.length < 3 ||
        ringkasan.length < 2 ||
        !tbody ||
        !tfoot
    ) {
        console.warn('Elemen Laporan Jurnal Bulanan belum sesuai dengan Blade.');
        return;
    }

    const filterBulan = selects[0];
    const filterTahun = selects[1];

    const cardsJurnal = ringkasan[0].querySelectorAll('.akun-summary-card');
    const cardsKeuangan = ringkasan[1].querySelectorAll('.akun-summary-card');

    if (cardsJurnal.length < 4 || cardsKeuangan.length < 4) {
        console.warn('Kartu ringkasan Laporan Jurnal Bulanan belum lengkap.');
        return;
    }

    // ==================================================
    // MASTER BULAN
    // ==================================================

    const daftarBulan = [
        'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    // ==================================================
    // STYLE
    // ==================================================

    const style = document.createElement('style');

    style.textContent = `
        .jurnal-bulanan-nominal {
            text-align:right !important;
            white-space:nowrap;
        }

        .jurnal-bulanan-status {
            display:inline-block;
            padding:5px 9px;
            border-radius:6px;
            font-size:12px;
            font-weight:600;
            white-space:nowrap;
        }

        .jurnal-bulanan-status.seimbang {
            background:#dcfce7;
            color:#166534;
        }

        .jurnal-bulanan-status.tidak-seimbang {
            background:#fee2e2;
            color:#991b1b;
        }

        .jurnal-bulanan-status.belum-dihitung {
            background:#f1f5f9;
            color:#475569;
        }

        .jurnal-bulanan-kosong {
            text-align:center;
            padding:35px 15px !important;
        }

        @media print {
            .jurnal-bulanan-tidak-cetak {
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

    function formatTanggal(tanggal) {
        if (!tanggal) return '-';

        const date = new Date(`${tanggal}T00:00:00`);

        if (Number.isNaN(date.getTime())) return tanggal;

        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
    }

    // ==================================================
    // AKTIFKAN FILTER BULAN DAN TAHUN
    // ==================================================

    filterBulan.disabled = false;
    filterTahun.disabled = false;

    tombol.forEach(button => {
        button.disabled = false;
    });

    filterBulan.innerHTML = `
        <option value="">Pilih Bulan</option>
    `;

    daftarBulan.forEach((bulan, index) => {
        const option = document.createElement('option');

        option.value = String(index + 1).padStart(2, '0');
        option.textContent = bulan;

        filterBulan.appendChild(option);
    });

    const tahunSekarang = new Date().getFullYear();

    filterTahun.innerHTML = `
        <option value="">Pilih Tahun</option>
    `;

    for (
        let tahun = tahunSekarang;
        tahun >= tahunSekarang - 10;
        tahun--
    ) {
        filterTahun.add(new Option(tahun, tahun));
    }

    filterBulan.value = String(
        new Date().getMonth() + 1
    ).padStart(2, '0');

    filterTahun.value = String(tahunSekarang);

    // ==================================================
    // SUMBER DATA JURNAL
    // ==================================================

    /*
     * Nantinya fungsi ini dihubungkan dengan sumber data
     * dari modul Jurnal Umum.
     *
     * Format data yang diperlukan:
     *
     * [
     *   {
     *     tanggal: '2026-11-05',
     *     nomorJurnal: 'JU-001',
     *     keterangan: 'Penerimaan jasa Notaris',
     *     detail: [
     *       {
     *         kodeAkun: '1-100',
     *         namaAkun: 'Kas',
     *         debit: 5000000,
     *         kredit: 0
     *       },
     *       {
     *         kodeAkun: '4-100',
     *         namaAkun: 'Pendapatan Jasa Notaris',
     *         debit: 0,
     *         kredit: 5000000
     *       }
     *     ]
     *   }
     * ]
     *
     * Setiap jurnal memiliki beberapa baris detail akun.
     * Total debit dan kredit dihitung dari seluruh detail.
     *
     * Saat ini belum ada sumber transaksi bersama.
     */

    function ambilDataJurnal() {
        return [];
    }

    // ==================================================
    // HITUNG TOTAL SATU JURNAL
    // ==================================================

    function hitungTotalJurnal(jurnal) {
        const detail = Array.isArray(jurnal.detail)
            ? jurnal.detail
            : [];

        let debit = 0;
        let kredit = 0;

        detail.forEach(item => {
            debit += angka(item.debit);
            kredit += angka(item.kredit);
        });

        // Mendukung format sederhana jika jurnal belum
        // menggunakan array detail.
        if (!detail.length) {
            debit = angka(jurnal.debit);
            kredit = angka(jurnal.kredit);
        }

        return {
            debit,
            kredit,
            seimbang: Math.abs(debit - kredit) < 1
        };
    }

    // ==================================================
    // HITUNG PENDAPATAN DAN BEBAN
    // ==================================================

    function hitungPendapatanBeban(jurnal) {
        let pendapatan = 0;
        let beban = 0;

        const detail = Array.isArray(jurnal.detail)
            ? jurnal.detail
            : [];

        detail.forEach(item => {
            const kode = String(item.kodeAkun || '');

            const debit = angka(item.debit);
            const kredit = angka(item.kredit);

            if (kode.startsWith('4-')) {
                pendapatan += Math.max(0, kredit - debit);
            }

            if (kode.startsWith('5-')) {
                beban += Math.max(0, debit - kredit);
            }
        });

        return {
            pendapatan,
            beban
        };
    }

    // ==================================================
    // UPDATE KARTU RINGKASAN
    // ==================================================

    function updateKartu(cards, nilai) {
        cards.forEach((card, index) => {
            const strong = card.querySelector('strong');

            if (strong && nilai[index] !== undefined) {
                strong.textContent = nilai[index];
            }
        });
    }

    function updateRingkasan(data) {
        const totalTransaksi = data.length;

        let totalDebit = 0;
        let totalKredit = 0;
        let jumlahSeimbang = 0;
        let jumlahHari = new Set();

        let totalPendapatan = 0;
        let totalBeban = 0;

        data.forEach(jurnal => {
            const total = hitungTotalJurnal(jurnal);
            const hasil = hitungPendapatanBeban(jurnal);

            totalDebit += total.debit;
            totalKredit += total.kredit;

            totalPendapatan += hasil.pendapatan;
            totalBeban += hasil.beban;

            if (total.seimbang) {
                jumlahSeimbang++;
            }

            if (jurnal.tanggal) {
                jumlahHari.add(jurnal.tanggal);
            }
        });

        const labaRugi = totalPendapatan - totalBeban;

        const semuaSeimbang = totalTransaksi > 0 &&
            jumlahSeimbang === totalTransaksi;

        updateKartu(cardsJurnal, [
            String(totalTransaksi),
            rupiah(totalDebit),
            rupiah(totalKredit),
            totalTransaksi === 0
                ? 'Belum Dihitung'
                : semuaSeimbang
                    ? 'Seimbang'
                    : 'Perlu Pemeriksaan'
        ]);

        updateKartu(cardsKeuangan, [
            rupiah(totalPendapatan),
            rupiah(totalBeban),
            rupiah(Math.abs(labaRugi)),
            String(jumlahHari.size)
        ]);

        const statusCard = cardsJurnal[3];
        const statusStrong = statusCard?.querySelector('strong');

        if (statusStrong) {
            statusStrong.classList.remove(
                'jurnal-bulanan-status',
                'seimbang',
                'tidak-seimbang',
                'belum-dihitung'
            );

            statusStrong.classList.add(
                'jurnal-bulanan-status',
                totalTransaksi === 0
                    ? 'belum-dihitung'
                    : semuaSeimbang
                        ? 'seimbang'
                        : 'tidak-seimbang'
            );
        }

        return {
            totalTransaksi,
            totalDebit,
            totalKredit,
            totalPendapatan,
            totalBeban,
            labaRugi,
            jumlahHari: jumlahHari.size,
            jumlahSeimbang,
            semuaSeimbang
        };
    }

    // ==================================================
    // RENDER TABEL JURNAL BULANAN
    // ==================================================

    let dataTerakhir = [];
    let ringkasanTerakhir = null;

    function renderTabel(data) {
        tbody.innerHTML = '';

        if (!data.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="jurnal-bulanan-kosong">
                        <strong>Belum ada jurnal bulanan.</strong>
                        <br>
                        <small>
                            Transaksi jurnal pada bulan dan tahun
                            terpilih akan ditampilkan di sini.
                        </small>
                    </td>
                </tr>
            `;

            return;
        }

        data.forEach((jurnal, index) => {
            const total = hitungTotalJurnal(jurnal);

            const row = document.createElement('tr');

            row.innerHTML = `
                <td>${index + 1}</td>
                <td>${formatTanggal(jurnal.tanggal)}</td>
                <td>${escapeHtml(jurnal.nomorJurnal || '-')}</td>
                <td>${escapeHtml(jurnal.keterangan || '-')}</td>
                <td class="jurnal-bulanan-nominal">
                    ${rupiah(total.debit)}
                </td>
                <td class="jurnal-bulanan-nominal">
                    ${rupiah(total.kredit)}
                </td>
                <td>
                    <span class="jurnal-bulanan-status ${
                        total.seimbang ? 'seimbang' : 'tidak-seimbang'
                    }">
                        ${total.seimbang ? 'Seimbang' : 'Tidak Seimbang'}
                    </span>
                </td>
            `;

            tbody.appendChild(row);
        });
    }

    // ==================================================
    // UPDATE TOTAL FOOTER
    // ==================================================

    function updateFooter(totalDebit, totalKredit) {
        const kolom = tfoot.querySelectorAll('th');

        if (kolom.length >= 3) {
            kolom[kolom.length - 3].textContent = rupiah(totalDebit);
            kolom[kolom.length - 2].textContent = rupiah(totalKredit);
            kolom[kolom.length - 1].textContent = '-';
        }
    }

    // ==================================================
    // TAMPILKAN LAPORAN BULANAN
    // ==================================================

    function tampilkanLaporan() {
        if (!filterBulan.value || !filterTahun.value) {
            alert('Silakan pilih bulan dan tahun laporan.');
            return;
        }

        const seluruhJurnal = ambilDataJurnal();

        const bulanTerpilih = filterBulan.value;
        const tahunTerpilih = filterTahun.value;

        const data = seluruhJurnal
            .filter(jurnal => {
                if (!jurnal.tanggal) return false;

                const bagian = jurnal.tanggal.split('-');

                return bagian[0] === tahunTerpilih &&
                    bagian[1] === bulanTerpilih;
            })
            .sort((a, b) => {
                return a.tanggal.localeCompare(b.tanggal) ||
                    String(a.nomorJurnal || '').localeCompare(
                        String(b.nomorJurnal || '')
                    );
            });

        dataTerakhir = data;

        const ringkasanData = updateRingkasan(data);

        ringkasanTerakhir = ringkasanData;

        renderTabel(data);

        updateFooter(
            ringkasanData.totalDebit,
            ringkasanData.totalKredit
        );

        const namaBulan = daftarBulan[Number(bulanTerpilih) - 1];

        if (catatan) {
            catatan.innerHTML = `
                <span>
                    Periode laporan:
                    <strong>${namaBulan} ${tahunTerpilih}</strong>
                </span>
                <span>
                    Jumlah jurnal:
                    <strong>${ringkasanData.totalTransaksi}</strong>
                </span>
            `;
        }

        console.log('Laporan Jurnal Bulanan berhasil dihitung.', {
            periode: `${namaBulan} ${tahunTerpilih}`,
            ...ringkasanData
        });
    }

    // ==================================================
    // RESET TAMPILAN
    // ==================================================

    function resetTampilan() {
        updateKartu(cardsJurnal, [
            '0',
            rupiah(0),
            rupiah(0),
            'Belum Dihitung'
        ]);

        updateKartu(cardsKeuangan, [
            rupiah(0),
            rupiah(0),
            rupiah(0),
            '0'
        ]);

        const statusStrong = cardsJurnal[3]?.querySelector('strong');

        if (statusStrong) {
            statusStrong.className = 'jurnal-bulanan-status belum-dihitung';
        }

        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="jurnal-bulanan-kosong">
                    <strong>Belum ada jurnal bulanan.</strong>
                    <br>
                    <small>
                        Pilih bulan dan tahun, kemudian tampilkan laporan.
                    </small>
                </td>
            </tr>
        `;

        updateFooter(0, 0);

        if (catatan) {
            catatan.innerHTML = `
                <span>
                    Jurnal bulanan merupakan rekap seluruh transaksi
                    pembukuan pada periode terpilih.
                </span>
                <span>Belum terhubung ke database.</span>
            `;
        }

        dataTerakhir = [];
        ringkasanTerakhir = null;
    }

    // ==================================================
    // CETAK LAPORAN
    // ==================================================

    function cetakLaporan() {
        if (!filterBulan.value || !filterTahun.value) {
            alert('Pilih bulan dan tahun terlebih dahulu.');
            return;
        }

        if (!ringkasanTerakhir) {
            tampilkanLaporan();
        }

        if (!dataTerakhir.length) {
            alert('Belum ada jurnal bulanan untuk dicetak.');
            return;
        }

        window.print();
    }

    // ==================================================
    // EKSPOR CSV
    // ==================================================

    function eksporExcel() {
        if (!filterBulan.value || !filterTahun.value) {
            alert('Pilih bulan dan tahun terlebih dahulu.');
            return;
        }

        if (!ringkasanTerakhir) {
            tampilkanLaporan();
        }

        if (!dataTerakhir.length) {
            alert('Belum ada jurnal bulanan untuk diekspor.');
            return;
        }

        const bulan = daftarBulan[Number(filterBulan.value) - 1];
        const tahun = filterTahun.value;

        const header = [
            'No.',
            'Tanggal',
            'Nomor Jurnal',
            'Keterangan',
            'Debit',
            'Kredit',
            'Status'
        ];

        const rows = dataTerakhir.map((jurnal, index) => {
            const total = hitungTotalJurnal(jurnal);

            return [
                index + 1,
                jurnal.tanggal,
                jurnal.nomorJurnal || '-',
                jurnal.keterangan || '-',
                total.debit,
                total.kredit,
                total.seimbang ? 'Seimbang' : 'Tidak Seimbang'
            ];
        });

        const csv = [
            ['LAPORAN JURNAL BULANAN'],
            ['Periode', `${bulan} ${tahun}`],
            [],
            header,
            ...rows,
            [],
            [
                'TOTAL BULANAN',
                '',
                '',
                '',
                ringkasanTerakhir.totalDebit,
                ringkasanTerakhir.totalKredit,
                ringkasanTerakhir.semuaSeimbang
                    ? 'Seimbang'
                    : 'Perlu Pemeriksaan'
            ],
            [],
            ['RINGKASAN PENDAPATAN DAN BEBAN'],
            ['Pendapatan', ringkasanTerakhir.totalPendapatan],
            ['Beban', ringkasanTerakhir.totalBeban],
            ['Laba / Rugi', ringkasanTerakhir.labaRugi],
            ['Jumlah Hari Transaksi', ringkasanTerakhir.jumlahHari]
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
        link.download = `Laporan-Jurnal-Bulanan-${filterTahun.value}-${filterBulan.value}.csv`;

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

    resetTampilan();

    console.log('Laporan Jurnal Bulanan aktif - mode simulasi browser.');
});
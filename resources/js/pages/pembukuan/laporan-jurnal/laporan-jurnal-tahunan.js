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

    if (panel.length < 3) {
        console.warn('Struktur Laporan Jurnal Tahunan belum lengkap.');
        return;
    }

    const panelFilter = panel[0];
    const panelRekap = panel[1];
    const panelDaftar = panel[2];

    // ==================================================
    // REFERENSI ELEMEN BLADE
    // ==================================================

    const filterTahun = panelFilter.querySelector('select');
    const tombol = panelFilter.querySelectorAll('button');

    const ringkasan = halaman.querySelectorAll(
        ':scope > .akun-summary-grid'
    );

    const tabelRekap = panelRekap.querySelector('.akun-table');
    const tbodyRekap = tabelRekap?.querySelector('tbody');
    const tfootRekap = tabelRekap?.querySelector('tfoot');

    const tabelJurnal = panelDaftar.querySelector('.akun-table');
    const tbodyJurnal = tabelJurnal?.querySelector('tbody');
    const tfootJurnal = tabelJurnal?.querySelector('tfoot');

    const catatan = panelDaftar.querySelector('.akun-table-note');

    if (
        !filterTahun ||
        tombol.length < 3 ||
        ringkasan.length < 2 ||
        !tbodyRekap ||
        !tfootRekap ||
        !tbodyJurnal ||
        !tfootJurnal
    ) {
        console.warn('Elemen Laporan Jurnal Tahunan belum sesuai dengan Blade.');
        return;
    }

    const cardsJurnal = ringkasan[0].querySelectorAll('.akun-summary-card');
    const cardsKeuangan = ringkasan[1].querySelectorAll('.akun-summary-card');

    if (cardsJurnal.length < 4 || cardsKeuangan.length < 4) {
        console.warn('Kartu ringkasan tahunan belum lengkap.');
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

    if (!document.getElementById('style-jurnal-tahunan')) {
        const style = document.createElement('style');

        style.id = 'style-jurnal-tahunan';

        style.textContent = `
            .jurnal-tahunan-nominal {
                text-align: right !important;
                white-space: nowrap;
            }

            .jurnal-tahunan-status {
                display: inline-block;
                padding: 5px 9px;
                border-radius: 6px;
                font-size: 12px;
                font-weight: 600;
                white-space: nowrap;
            }

            .jurnal-tahunan-status.seimbang {
                background: #dcfce7;
                color: #166534;
            }

            .jurnal-tahunan-status.tidak-seimbang {
                background: #fee2e2;
                color: #991b1b;
            }

            .jurnal-tahunan-status.belum-dihitung {
                background: #f1f5f9;
                color: #475569;
            }

            .jurnal-tahunan-kosong {
                text-align: center;
                padding: 35px 15px !important;
            }

            @media print {
                .jurnal-tahunan-tidak-cetak {
                    display: none !important;
                }

                .akun-panel {
                    break-inside: avoid;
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
    // AKTIFKAN FILTER DAN TOMBOL
    // ==================================================

    filterTahun.disabled = false;

    tombol.forEach(button => {
        button.disabled = false;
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

    filterTahun.value = String(tahunSekarang);

    // ==================================================
    // SUMBER DATA JURNAL
    // ==================================================

    /*
     * Sementara menggunakan sumber data kosong.
     *
     * Nantinya fungsi ini dihubungkan dengan sumber data
     * Jurnal Umum yang sama dengan laporan bulanan.
     *
     * Format data:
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
     */

    function ambilDataJurnal() {
        return [];
    }

    // ==================================================
    // HITUNG TOTAL JURNAL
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
            const kode = String(
                item.kodeAkun || item.kode_akun || ''
            );

            const debit = angka(item.debit);
            const kredit = angka(item.kredit);

            if (kode.startsWith('4-') || kode.startsWith('4.')) {
                pendapatan += kredit - debit;
            }

            if (kode.startsWith('5-') || kode.startsWith('5.')) {
                beban += debit - kredit;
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
        let totalDebit = 0;
        let totalKredit = 0;
        let totalPendapatan = 0;
        let totalBeban = 0;
        let jumlahSeimbang = 0;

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
        });

        const labaRugi = totalPendapatan - totalBeban;

        const jumlahBulanAktif = rekapBulanan(data).filter(
            bulan => bulan.jumlahJurnal > 0
        ).length;

        const semuaSeimbang = data.length > 0 &&
            jumlahSeimbang === data.length;

        updateKartu(cardsJurnal, [
            String(data.length),
            rupiah(totalDebit),
            rupiah(totalKredit),
            data.length === 0
                ? 'Belum Dihitung'
                : semuaSeimbang
                    ? 'Seimbang'
                    : 'Perlu Pemeriksaan'
        ]);

        updateKartu(cardsKeuangan, [
            rupiah(totalPendapatan),
            rupiah(totalBeban),
            rupiah(labaRugi),
            String(jumlahBulanAktif)
        ]);

        const statusStrong = cardsJurnal[3]?.querySelector('strong');

        if (statusStrong) {
            statusStrong.className = 'jurnal-tahunan-status ' +
                (data.length === 0
                    ? 'belum-dihitung'
                    : semuaSeimbang
                        ? 'seimbang'
                        : 'tidak-seimbang');
        }

        return {
            totalTransaksi: data.length,
            totalDebit,
            totalKredit,
            totalPendapatan,
            totalBeban,
            labaRugi,
            jumlahBulanAktif,
            jumlahSeimbang,
            semuaSeimbang
        };
    }

    // ==================================================
    // REKAPITULASI PER BULAN
    // ==================================================

    function rekapBulanan(data) {
        const hasil = daftarBulan.map((bulan, index) => ({
            nomor: index + 1,
            bulan,
            pendapatan: 0,
            beban: 0,
            labaRugi: 0,
            jumlahJurnal: 0
        }));

        data.forEach(jurnal => {
            if (!jurnal.tanggal) return;

            const bagian = jurnal.tanggal.split('-');
            const indeksBulan = Number(bagian[1]) - 1;

            if (indeksBulan < 0 || indeksBulan > 11) return;

            const keuangan = hitungPendapatanBeban(jurnal);
            const bulan = hasil[indeksBulan];

            bulan.pendapatan += keuangan.pendapatan;
            bulan.beban += keuangan.beban;
            bulan.labaRugi += keuangan.pendapatan - keuangan.beban;
            bulan.jumlahJurnal++;
        });

        return hasil;
    }

    function renderRekapBulanan(data, ringkasanData) {
        tbodyRekap.innerHTML = '';

        const daftar = rekapBulanan(data);

        daftar.forEach(bulan => {
            const row = document.createElement('tr');

            row.innerHTML = `
                <td>${bulan.nomor}</td>
                <td>${bulan.bulan}</td>
                <td class="jurnal-tahunan-nominal">
                    ${rupiah(bulan.pendapatan)}
                </td>
                <td class="jurnal-tahunan-nominal">
                    ${rupiah(bulan.beban)}
                </td>
                <td class="jurnal-tahunan-nominal">
                    ${rupiah(bulan.labaRugi)}
                </td>
                <td>${bulan.jumlahJurnal}</td>
            `;

            tbodyRekap.appendChild(row);
        });

        const kolom = tfootRekap.querySelectorAll('th');

        if (kolom.length >= 6) {
            kolom[2].textContent = rupiah(
                ringkasanData.totalPendapatan
            );

            kolom[3].textContent = rupiah(
                ringkasanData.totalBeban
            );

            kolom[4].textContent = rupiah(
                ringkasanData.labaRugi
            );

            kolom[5].textContent = ringkasanData.totalTransaksi;
        }
    }

    // ==================================================
    // DAFTAR JURNAL TAHUNAN
    // ==================================================

    function renderDaftarJurnal(data, ringkasanData) {
        tbodyJurnal.innerHTML = '';

        if (!data.length) {
            tbodyJurnal.innerHTML = `
                <tr>
                    <td colspan="7" class="jurnal-tahunan-kosong">
                        <strong>Belum ada jurnal tahunan.</strong>
                        <br>
                        <small>
                            Belum terdapat transaksi jurnal pada tahun
                            ${escapeHtml(filterTahun.value)}.
                        </small>
                    </td>
                </tr>
            `;
        } else {
            data.forEach((jurnal, index) => {
                const total = hitungTotalJurnal(jurnal);

                const row = document.createElement('tr');

                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${formatTanggal(jurnal.tanggal)}</td>
                    <td>${escapeHtml(jurnal.nomorJurnal || jurnal.nomor_jurnal || '-')}</td>
                    <td>${escapeHtml(jurnal.keterangan || '-')}</td>
                    <td class="jurnal-tahunan-nominal">
                        ${rupiah(total.debit)}
                    </td>
                    <td class="jurnal-tahunan-nominal">
                        ${rupiah(total.kredit)}
                    </td>
                    <td>
                        <span class="jurnal-tahunan-status ${
                            total.seimbang ? 'seimbang' : 'tidak-seimbang'
                        }">
                            ${total.seimbang ? 'Seimbang' : 'Tidak Seimbang'}
                        </span>
                    </td>
                `;

                tbodyJurnal.appendChild(row);
            });
        }

        const kolom = tfootJurnal.querySelectorAll('th');

        if (kolom.length >= 7) {
            kolom[4].textContent = rupiah(ringkasanData.totalDebit);
            kolom[5].textContent = rupiah(ringkasanData.totalKredit);

            kolom[6].textContent = data.length === 0
                ? '-'
                : ringkasanData.semuaSeimbang
                    ? 'Seimbang'
                    : 'Perlu Pemeriksaan';
        }
    }

    // ==================================================
    // DATA LAPORAN TERAKHIR
    // ==================================================

    let dataTerakhir = [];
    let ringkasanTerakhir = null;

    // ==================================================
    // TAMPILKAN LAPORAN TAHUNAN
    // ==================================================

    function tampilkanLaporan() {
        if (!filterTahun.value) {
            alert('Silakan pilih tahun buku terlebih dahulu.');
            return false;
        }

        const tahunTerpilih = filterTahun.value;

        const seluruhJurnal = ambilDataJurnal();

        const data = seluruhJurnal
            .filter(jurnal => {
                if (!jurnal.tanggal) return false;

                return jurnal.tanggal.substring(0, 4) === tahunTerpilih;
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

        renderRekapBulanan(data, ringkasanData);
        renderDaftarJurnal(data, ringkasanData);

        if (catatan) {
            catatan.innerHTML = `
                <span>
                    Periode laporan:
                    <strong>Tahun Buku ${escapeHtml(tahunTerpilih)}</strong>
                </span>
                <span>
                    Jumlah jurnal:
                    <strong>${ringkasanData.totalTransaksi}</strong>
                </span>
            `;
        }

        console.log('Laporan Jurnal Tahunan berhasil dihitung.', {
            tahun: tahunTerpilih,
            ...ringkasanData
        });

        return true;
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
            statusStrong.className =
                'jurnal-tahunan-status belum-dihitung';
        }

        tbodyRekap.innerHTML = '';

        daftarBulan.forEach((bulan, index) => {
            const row = document.createElement('tr');

            row.innerHTML = `
                <td>${index + 1}</td>
                <td>${bulan}</td>
                <td class="jurnal-tahunan-nominal">${rupiah(0)}</td>
                <td class="jurnal-tahunan-nominal">${rupiah(0)}</td>
                <td class="jurnal-tahunan-nominal">${rupiah(0)}</td>
                <td>0</td>
            `;

            tbodyRekap.appendChild(row);
        });

        const kolomRekap = tfootRekap.querySelectorAll('th');

        if (kolomRekap.length >= 6) {
            kolomRekap[2].textContent = rupiah(0);
            kolomRekap[3].textContent = rupiah(0);
            kolomRekap[4].textContent = rupiah(0);
            kolomRekap[5].textContent = '0';
        }

        tbodyJurnal.innerHTML = `
            <tr>
                <td colspan="7" class="jurnal-tahunan-kosong">
                    <strong>Belum ada jurnal tahunan.</strong>
                    <br>
                    <small>
                        Pilih tahun buku, kemudian tampilkan laporan.
                    </small>
                </td>
            </tr>
        `;

        const kolomJurnal = tfootJurnal.querySelectorAll('th');

        if (kolomJurnal.length >= 7) {
            kolomJurnal[4].textContent = rupiah(0);
            kolomJurnal[5].textContent = rupiah(0);
            kolomJurnal[6].textContent = '-';
        }

        if (catatan) {
            catatan.innerHTML = `
                <span>
                    Rekapitulasi bersumber dari seluruh transaksi
                    jurnal selama tahun buku terpilih.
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
        if (!filterTahun.value) {
            alert('Pilih tahun buku terlebih dahulu.');
            return;
        }

        if (!ringkasanTerakhir) {
            if (!tampilkanLaporan()) return;
        }

        if (!dataTerakhir.length) {
            alert('Belum ada jurnal tahunan untuk dicetak.');
            return;
        }

        window.print();
    }

    // ==================================================
    // EKSPOR EXCEL / CSV
    // ==================================================

    function eksporExcel() {
        if (!filterTahun.value) {
            alert('Pilih tahun buku terlebih dahulu.');
            return;
        }

        if (!ringkasanTerakhir) {
            if (!tampilkanLaporan()) return;
        }

        if (!dataTerakhir.length) {
            alert('Belum ada jurnal tahunan untuk diekspor.');
            return;
        }

        const tahun = filterTahun.value;

        const escapeCSV = value => {
            return `"${String(value ?? '').replace(/"/g, '""')}"`;
        };

        const daftarRekap = rekapBulanan(dataTerakhir);

        const rows = [
            ['LAPORAN JURNAL TAHUNAN'],
            ['Tahun Buku', tahun],
            [],
            ['RINGKASAN TAHUNAN'],
            ['Total Transaksi', ringkasanTerakhir.totalTransaksi],
            ['Total Debit', ringkasanTerakhir.totalDebit],
            ['Total Kredit', ringkasanTerakhir.totalKredit],
            ['Total Pendapatan', ringkasanTerakhir.totalPendapatan],
            ['Total Beban', ringkasanTerakhir.totalBeban],
            ['Laba / Rugi Bersih', ringkasanTerakhir.labaRugi],
            [],
            ['REKAPITULASI PEMBUKUAN PER BULAN'],
            [
                'No.',
                'Bulan',
                'Pendapatan',
                'Beban',
                'Laba / Rugi',
                'Jumlah Jurnal'
            ],
            ...daftarRekap.map(bulan => [
                bulan.nomor,
                bulan.bulan,
                bulan.pendapatan,
                bulan.beban,
                bulan.labaRugi,
                bulan.jumlahJurnal
            ]),
            [
                'TOTAL TAHUNAN',
                '',
                ringkasanTerakhir.totalPendapatan,
                ringkasanTerakhir.totalBeban,
                ringkasanTerakhir.labaRugi,
                ringkasanTerakhir.totalTransaksi
            ],
            [],
            ['DAFTAR JURNAL TAHUNAN'],
            [
                'No.',
                'Tanggal',
                'Nomor Jurnal',
                'Keterangan',
                'Debit',
                'Kredit',
                'Status'
            ],
            ...dataTerakhir.map((jurnal, index) => {
                const total = hitungTotalJurnal(jurnal);

                return [
                    index + 1,
                    jurnal.tanggal,
                    jurnal.nomorJurnal || jurnal.nomor_jurnal || '-',
                    jurnal.keterangan || '-',
                    total.debit,
                    total.kredit,
                    total.seimbang ? 'Seimbang' : 'Tidak Seimbang'
                ];
            }),
            [
                'TOTAL TAHUNAN',
                '',
                '',
                '',
                ringkasanTerakhir.totalDebit,
                ringkasanTerakhir.totalKredit,
                ringkasanTerakhir.semuaSeimbang
                    ? 'Seimbang'
                    : 'Perlu Pemeriksaan'
            ]
        ];

        const csv = rows.map(row =>
            row.map(escapeCSV).join(';')
        ).join('\r\n');

        const blob = new Blob(
            ['\uFEFF' + csv],
            { type: 'text/csv;charset=utf-8;' }
        );

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = `Laporan-Jurnal-Tahunan-${tahun}.csv`;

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

    filterTahun.addEventListener('change', function () {
        resetTampilan();
    });

    // ==================================================
    // INISIALISASI
    // ==================================================

    resetTampilan();

    console.log('Laporan Jurnal Tahunan aktif - mode simulasi browser.');

});
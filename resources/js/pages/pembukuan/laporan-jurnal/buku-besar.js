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
        console.warn('Struktur Buku Besar belum lengkap.');
        return;
    }

    const panelFilter = panel[0];
    const panelInformasi = panel[1];
    const panelMutasi = panel[2];

    const selectFilter = panelFilter.querySelectorAll('select');
    const inputTanggal = panelFilter.querySelectorAll('input[type="date"]');
    const inputInformasi = panelInformasi.querySelectorAll('input');

    const tabel = panelMutasi.querySelector('.akun-table');
    const tbody = tabel?.querySelector('tbody');

    const cards = halaman.querySelectorAll('.akun-summary-card');

    if (
        selectFilter.length < 2 ||
        inputTanggal.length < 2 ||
        inputInformasi.length < 4 ||
        !tbody ||
        cards.length < 4
    ) {
        console.warn('Elemen Buku Besar belum sesuai dengan struktur Blade.');
        return;
    }

    // ==================================================
    // MASTER AKUN
    // ==================================================

    const daftarAkun = [
        {
            kode: '1-100',
            nama: 'Kas',
            kelompok: 'Aset',
            saldoNormal: 'debit',
            saldoAwal: 0
        },
        {
            kode: '1-101',
            nama: 'Bank',
            kelompok: 'Aset',
            saldoNormal: 'debit',
            saldoAwal: 0
        },
        {
            kode: '1-102',
            nama: 'Piutang Usaha',
            kelompok: 'Aset',
            saldoNormal: 'debit',
            saldoAwal: 0
        },
        {
            kode: '2-100',
            nama: 'Hutang Usaha',
            kelompok: 'Hutang',
            saldoNormal: 'kredit',
            saldoAwal: 0
        },
        {
            kode: '3-100',
            nama: 'Modal Pemilik',
            kelompok: 'Modal',
            saldoNormal: 'kredit',
            saldoAwal: 0
        },
        {
            kode: '4-100',
            nama: 'Pendapatan Jasa Notaris',
            kelompok: 'Pendapatan',
            saldoNormal: 'kredit',
            saldoAwal: 0
        },
        {
            kode: '5-100',
            nama: 'Beban Gaji Karyawan',
            kelompok: 'Beban',
            saldoNormal: 'debit',
            saldoAwal: 0
        }
    ];

    // ==================================================
    // REFERENSI FILTER
    // ==================================================

    const filterKelompok = selectFilter[0];
    const filterAkun = selectFilter[1];

    const tanggalAwal = inputTanggal[0];
    const tanggalAkhir = inputTanggal[1];

    // ==================================================
    // STYLE
    // ==================================================

    const style = document.createElement('style');

    style.textContent = `
        .buku-besar-nominal {
            text-align:right !important;
            white-space:nowrap;
        }

        .buku-besar-saldo {
            font-weight:700;
            white-space:nowrap;
        }

        .buku-besar-kosong {
            text-align:center;
            padding:35px 15px !important;
        }

        .buku-besar-keterangan {
            color:#64748b;
            font-size:12px;
        }

        .buku-besar-status {
            display:inline-block;
            padding:5px 9px;
            border-radius:6px;
            background:#f1f5f9;
            color:#475569;
            font-size:12px;
        }

        @media print {
            .buku-besar-tidak-cetak {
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

    function formatTanggal(tanggal) {
        if (!tanggal) return '-';

        const date = new Date(`${tanggal}T00:00:00`);

        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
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

    filterKelompok.disabled = false;
    filterAkun.disabled = false;

    tanggalAwal.disabled = false;
    tanggalAkhir.disabled = false;

    filterKelompok.innerHTML = `
        <option value="">Semua Kelompok Akun</option>
        <option value="Aset">Aset</option>
        <option value="Hutang">Hutang</option>
        <option value="Modal">Modal</option>
        <option value="Pendapatan">Pendapatan</option>
        <option value="Beban">Beban</option>
    `;

    filterAkun.innerHTML = `
        <option value="">Pilih Akun</option>
    `;

    // Default periode: satu tahun kalender berjalan.
    const tahunSekarang = new Date().getFullYear();

    tanggalAwal.value = `${tahunSekarang}-01-01`;
    tanggalAkhir.value = `${tahunSekarang}-12-31`;

    // ==================================================
    // ISI DAFTAR AKUN
    // ==================================================

    function isiDaftarAkun() {
        const kelompok = filterKelompok.value;

        const akunTersedia = daftarAkun.filter(akun => {
            return !kelompok || akun.kelompok === kelompok;
        });

        filterAkun.innerHTML = `
            <option value="">Pilih Akun</option>
        `;

        akunTersedia.forEach(akun => {
            const option = document.createElement('option');

            option.value = akun.kode;
            option.textContent = `${akun.kode} — ${akun.nama}`;

            filterAkun.appendChild(option);
        });
    }

    filterKelompok.addEventListener('change', function () {
        isiDaftarAkun();
        resetLaporan();
    });

    filterAkun.addEventListener('change', resetLaporan);

    isiDaftarAkun();

    // ==================================================
    // INFORMASI AKUN
    // ==================================================

    function updateInformasi(akun) {
        inputInformasi[0].value = akun ? akun.kode : '-';
        inputInformasi[1].value = akun ? akun.nama : 'Belum ada akun dipilih';
        inputInformasi[2].value = akun ? akun.kelompok : '-';

        inputInformasi[3].value = akun
            ? `${formatTanggal(tanggalAwal.value)} s.d. ${formatTanggal(tanggalAkhir.value)}`
            : 'Belum ditentukan';
    }

    // ==================================================
    // DATA JURNAL SIMULASI
    // ==================================================

    /*
     * Data transaksi akan diambil dari modul Jurnal Umum
     * setelah sumber data bersama diaktifkan.
     *
     * Format data yang dibutuhkan:
     *
     * {
     *   tanggal: '2026-01-10',
     *   nomorJurnal: 'JU-001',
     *   keterangan: 'Penerimaan jasa',
     *   kodeAkun: '1-100',
     *   debit: 1000000,
     *   kredit: 0
     * }
     *
     * Untuk saat ini tidak dibuat transaksi contoh,
     * agar laporan tidak menampilkan data fiktif.
     */

    function ambilDataJurnal() {
        return [];
    }

    // ==================================================
    // SALDO BERJALAN
    // ==================================================

    function hitungSaldo(saldoSebelumnya, debit, kredit, saldoNormal) {
        if (saldoNormal === 'debit') {
            return saldoSebelumnya + debit - kredit;
        }

        return saldoSebelumnya + kredit - debit;
    }

    // ==================================================
    // UPDATE RINGKASAN
    // ==================================================

    function updateRingkasan(saldoAwal, totalDebit, totalKredit, saldoAkhir) {
        const nilai = [
            saldoAwal,
            totalDebit,
            totalKredit,
            saldoAkhir
        ];

        cards.forEach((card, index) => {
            const strong = card.querySelector('strong');

            if (strong) {
                strong.textContent = rupiah(nilai[index] || 0);
            }
        });
    }

    // ==================================================
    // TAMPILKAN LAPORAN
    // ==================================================

    function tampilkanLaporan() {
        const kodeAkun = filterAkun.value;

        if (!kodeAkun) {
            alert('Silakan pilih akun terlebih dahulu.');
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

        const akun = daftarAkun.find(item => item.kode === kodeAkun);

        if (!akun) {
            alert('Akun tidak ditemukan.');
            return;
        }

        updateInformasi(akun);

        const seluruhJurnal = ambilDataJurnal();

        // Transaksi sebelum periode digunakan untuk menghitung saldo awal.
        const jurnalSebelum = seluruhJurnal.filter(item => {
            return item.kodeAkun === kodeAkun &&
                item.tanggal < tanggalAwal.value;
        });

        // Transaksi di dalam periode laporan.
        const jurnalPeriode = seluruhJurnal
            .filter(item => {
                return item.kodeAkun === kodeAkun &&
                    item.tanggal >= tanggalAwal.value &&
                    item.tanggal <= tanggalAkhir.value;
            })
            .sort((a, b) => {
                return a.tanggal.localeCompare(b.tanggal);
            });

        let saldoAwal = angka(akun.saldoAwal);

        jurnalSebelum.forEach(item => {
            saldoAwal = hitungSaldo(
                saldoAwal,
                angka(item.debit),
                angka(item.kredit),
                akun.saldoNormal
            );
        });

        let saldoBerjalan = saldoAwal;
        let totalDebit = 0;
        let totalKredit = 0;

        tbody.innerHTML = '';

        if (!jurnalPeriode.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="buku-besar-kosong">
                        <strong>Belum ada mutasi buku besar.</strong>
                        <br>
                        <small>
                            Belum tersedia transaksi jurnal untuk akun
                            dan periode yang dipilih.
                        </small>
                    </td>
                </tr>
            `;

        } else {
            jurnalPeriode.forEach((item, index) => {
                const debit = angka(item.debit);
                const kredit = angka(item.kredit);

                totalDebit += debit;
                totalKredit += kredit;

                saldoBerjalan = hitungSaldo(
                    saldoBerjalan,
                    debit,
                    kredit,
                    akun.saldoNormal
                );

                const row = document.createElement('tr');

                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${formatTanggal(item.tanggal)}</td>
                    <td>${escapeHtml(item.nomorJurnal || '-')}</td>
                    <td>${escapeHtml(item.keterangan || '-')}</td>
                    <td class="buku-besar-nominal">${rupiah(debit)}</td>
                    <td class="buku-besar-nominal">${rupiah(kredit)}</td>
                    <td class="buku-besar-nominal buku-besar-saldo">
                        ${rupiah(saldoBerjalan)}
                    </td>
                `;

                tbody.appendChild(row);
            });
        }

        const saldoAkhir = hitungSaldo(
            saldoAwal,
            totalDebit,
            totalKredit,
            akun.saldoNormal
        );

        updateRingkasan(
            saldoAwal,
            totalDebit,
            totalKredit,
            saldoAkhir
        );

        const note = panelMutasi.querySelector('.akun-table-note');

        if (note) {
            note.innerHTML = `
                <span>
                    Akun: <strong>${escapeHtml(akun.kode)} — ${escapeHtml(akun.nama)}</strong>
                </span>
                <span class="buku-besar-status">
                    ${jurnalPeriode.length} transaksi
                </span>
            `;
        }
    }

    // ==================================================
    // RESET LAPORAN
    // ==================================================

    function resetLaporan() {
        updateInformasi(null);
        updateRingkasan(0, 0, 0, 0);

        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="buku-besar-kosong">
                    <strong>Silakan pilih akun dan periode laporan.</strong>
                </td>
            </tr>
        `;

        const note = panelMutasi.querySelector('.akun-table-note');

        if (note) {
            note.innerHTML = `
                <span>Laporan mutasi setiap akun.</span>
                <span>Belum terhubung ke database.</span>
            `;
        }
    }

    // ==================================================
    // CETAK LAPORAN
    // ==================================================

    function cetakLaporan() {
        if (!filterAkun.value) {
            alert('Pilih akun dan tampilkan laporan terlebih dahulu.');
            return;
        }

        window.print();
    }

    // ==================================================
    // EKSPOR CSV
    // ==================================================

    function eksporExcel() {
        if (!filterAkun.value) {
            alert('Pilih akun dan tampilkan laporan terlebih dahulu.');
            return;
        }

        const rows = Array.from(tbody.querySelectorAll('tr'));

        const adaData = rows.some(row => row.querySelectorAll('td').length === 7);

        if (!adaData) {
            alert('Belum ada mutasi untuk diekspor.');
            return;
        }

        const akun = daftarAkun.find(item => item.kode === filterAkun.value);

        const header = [
            'No.',
            'Tanggal',
            'Nomor Jurnal',
            'Keterangan',
            'Debit',
            'Kredit',
            'Saldo'
        ];

        const data = rows.map(row => {
            return Array.from(row.querySelectorAll('td')).map(cell => {
                return cell.textContent.trim();
            });
        });

        const csv = [
            header,
            ...data
        ].map(row => {
            return row.map(value => {
                return `"${String(value).replace(/"/g, '""')}"`;
            }).join(';');
        }).join('\r\n');

        const blob = new Blob(
            ['\uFEFF' + csv],
            { type: 'text/csv;charset=utf-8;' }
        );

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = `Buku-Besar-${akun.kode}-${tanggalAwal.value}-${tanggalAkhir.value}.csv`;

        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);
    }

    // ==================================================
    // EVENT TOMBOL
    // ==================================================

    const tombol = panelFilter.querySelectorAll('button');

    if (tombol.length >= 3) {
        tombol[0].disabled = false;
        tombol[1].disabled = false;
        tombol[2].disabled = false;

        tombol[0].addEventListener('click', tampilkanLaporan);
        tombol[1].addEventListener('click', cetakLaporan);
        tombol[2].addEventListener('click', eksporExcel);
    }

    // ==================================================
    // INISIALISASI
    // ==================================================

    resetLaporan();

    console.log('Buku Besar aktif - mode simulasi browser.');
});
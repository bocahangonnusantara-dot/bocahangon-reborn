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

    if (panel.length < 5) {
        console.warn('Struktur halaman Neraca belum lengkap.');
        return;
    }

    const panelFilter = panel[0];
    const panelAset = panel[1];
    const panelKewajiban = panel[2];
    const panelEkuitas = panel[3];
    const panelPemeriksaan = panel[4];

    const filterPeriode = panelFilter.querySelector('select');
    const inputTanggal = panelFilter.querySelector('input[type="date"]');
    const tombol = panelFilter.querySelectorAll('button');

    const ringkasanUtama = halaman.querySelectorAll(
        ':scope > .akun-summary-grid'
    )[0];

    const ringkasanPemeriksaan = panelPemeriksaan.querySelector(
        '.akun-summary-grid'
    );

    if (
        !filterPeriode ||
        !inputTanggal ||
        tombol.length < 3 ||
        !ringkasanUtama ||
        !ringkasanPemeriksaan
    ) {
        console.warn('Elemen Neraca belum sesuai dengan struktur Blade.');
        return;
    }

    // ==================================================
    // MASTER AKUN NERACA
    // ==================================================

    const daftarAkun = [
        // ASET LANCAR
        { kode: '1-100', nama: 'Kas', kelompok: 'Aset', kategori: 'lancar', saldoNormal: 'debit' },
        { kode: '1-101', nama: 'Bank', kelompok: 'Aset', kategori: 'lancar', saldoNormal: 'debit' },
        { kode: '1-102', nama: 'Piutang', kelompok: 'Aset', kategori: 'lancar', saldoNormal: 'debit' },

        // ASET TETAP
        { kode: '1-200', nama: 'Peralatan Kantor', kelompok: 'Aset', kategori: 'tetap', saldoNormal: 'debit' },
        { kode: '1-201', nama: 'Kendaraan', kelompok: 'Aset', kategori: 'tetap', saldoNormal: 'debit' },
        { kode: '1-202', nama: 'Bangunan', kelompok: 'Aset', kategori: 'tetap', saldoNormal: 'debit' },

        // KEWAJIBAN
        { kode: '2-100', nama: 'Hutang Usaha', kelompok: 'Kewajiban', saldoNormal: 'kredit' },
        { kode: '2-102', nama: 'Hutang Gaji Karyawan', kelompok: 'Kewajiban', saldoNormal: 'kredit' },
        { kode: '2-103', nama: 'Hutang Biaya Operasional', kelompok: 'Kewajiban', saldoNormal: 'kredit' },
        { kode: '2-104', nama: 'Hutang Pajak', kelompok: 'Kewajiban', saldoNormal: 'kredit' },

        // EKUITAS
        { kode: '3-100', nama: 'Modal Pemilik', kelompok: 'Ekuitas', saldoNormal: 'kredit' },
        { kode: '3-101', nama: 'Tambahan Modal', kelompok: 'Ekuitas', saldoNormal: 'kredit' },
        { kode: '3-102', nama: 'Prive Pemilik', kelompok: 'Ekuitas', saldoNormal: 'debit' },
        { kode: '3-103', nama: 'Saldo Laba', kelompok: 'Ekuitas', saldoNormal: 'kredit' }
    ];

    // ==================================================
    // STYLE
    // ==================================================

    const style = document.createElement('style');

    style.textContent = `
        .neraca-nominal {
            text-align:right !important;
            white-space:nowrap;
        }

        .neraca-total {
            font-weight:700;
        }

        .neraca-status {
            display:inline-block;
            padding:6px 12px;
            border-radius:6px;
            font-size:12px;
            font-weight:700;
        }

        .neraca-status.seimbang {
            background:#dcfce7;
            color:#166534;
        }

        .neraca-status.belum-seimbang {
            background:#fee2e2;
            color:#991b1b;
        }

        .neraca-status.belum-dihitung {
            background:#f1f5f9;
            color:#475569;
        }

        @media print {
            .neraca-tidak-cetak {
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

    // ==================================================
    // AKTIFKAN FILTER DAN TOMBOL
    // ==================================================

    filterPeriode.disabled = false;
    inputTanggal.disabled = false;

    tombol.forEach(button => {
        button.disabled = false;
    });

    const pilihanPeriode = [
        'Bulanan',
        'Triwulanan',
        'Semesteran',
        'Tahunan',
        'Tanggal Khusus'
    ];

    filterPeriode.innerHTML = `
        <option value="">Pilih Periode</option>
        ${pilihanPeriode.map(item => `
            <option value="${item}">${item}</option>
        `).join('')}
    `;

    const hariIni = new Date();

    function tanggalFormat(date) {
        const tahun = date.getFullYear();
        const bulan = String(date.getMonth() + 1).padStart(2, '0');
        const hari = String(date.getDate()).padStart(2, '0');

        return `${tahun}-${bulan}-${hari}`;
    }

    inputTanggal.value = tanggalFormat(hariIni);

    // ==================================================
    // PENENTUAN TANGGAL BERDASARKAN PERIODE
    // ==================================================

    filterPeriode.addEventListener('change', function () {
        const sekarang = new Date();
        const tahun = sekarang.getFullYear();
        const bulan = sekarang.getMonth();

        let tanggalAkhir = new Date(tahun, bulan + 1, 0);

        switch (filterPeriode.value) {
            case 'Bulanan':
                tanggalAkhir = new Date(tahun, bulan + 1, 0);
                break;

            case 'Triwulanan': {
                const akhirTriwulan = Math.floor(bulan / 3) * 3 + 3;
                tanggalAkhir = new Date(tahun, akhirTriwulan, 0);
                break;
            }

            case 'Semesteran': {
                const akhirSemester = bulan < 6 ? 6 : 12;
                tanggalAkhir = new Date(tahun, akhirSemester, 0);
                break;
            }

            case 'Tahunan':
                tanggalAkhir = new Date(tahun, 12, 0);
                break;

            case 'Tanggal Khusus':
                return;

            default:
                return;
        }

        inputTanggal.value = tanggalFormat(tanggalAkhir);
    });

    // ==================================================
    // SUMBER DATA JURNAL
    // ==================================================

    /*
     * Sumber transaksi akan dihubungkan dengan modul Jurnal
     * setelah struktur data bersama tersedia.
     *
     * Format transaksi yang dibutuhkan:
     *
     * {
     *   tanggal: '2026-01-10',
     *   kodeAkun: '1-100',
     *   debit: 1000000,
     *   kredit: 0
     * }
     *
     * Saat ini belum ada sumber transaksi bersama.
     * Karena itu data dikembalikan kosong.
     */

    function ambilDataJurnal() {
        return [];
    }

    // ==================================================
    // HITUNG SALDO AKUN
    // ==================================================

    function hitungSaldoAkun(akun, transaksi) {
        let saldo = 0;

        transaksi.forEach(item => {
            const debit = angka(item.debit);
            const kredit = angka(item.kredit);

            if (akun.saldoNormal === 'debit') {
                saldo += debit - kredit;
            } else {
                saldo += kredit - debit;
            }
        });

        return saldo;
    }

    // ==================================================
    // TEMUKAN ELEMEN SALDO PADA TABEL
    // ==================================================

    function isiSaldoTabel(panelTabel, hasilAkun, namaTotal) {
        const tabel = panelTabel.querySelector('.akun-table');

        if (!tabel) return 0;

        const tbody = tabel.querySelector('tbody');
        const tfoot = tabel.querySelector('tfoot');

        let total = 0;

        hasilAkun.forEach(akun => {
            const baris = Array.from(tbody.querySelectorAll('tr')).find(row => {
                const kolomKode = row.querySelector('td');

                return kolomKode &&
                    kolomKode.textContent.trim() === akun.kode;
            });

            if (!baris) return;

            const kolom = baris.querySelectorAll('td');
            const kolomSaldo = kolom[kolom.length - 1];

            if (kolomSaldo) {
                kolomSaldo.textContent = rupiah(akun.saldo);
                kolomSaldo.classList.add('neraca-nominal');
            }

            total += akun.saldo;
        });

        // Perbarui subtotal yang ada di tbody.
        const barisSubtotal = Array.from(tbody.querySelectorAll('tr')).find(row => {
            return row.textContent.includes(namaTotal);
        });

        if (barisSubtotal) {
            const kolom = barisSubtotal.querySelectorAll('td');
            const kolomSaldo = kolom[kolom.length - 1];

            if (kolomSaldo) {
                kolomSaldo.innerHTML = `<strong>${rupiah(total)}</strong>`;
                kolomSaldo.classList.add('neraca-nominal');
            }
        }

        // Perbarui total pada tfoot.
        if (tfoot) {
            const kolomTotal = tfoot.querySelectorAll('th');
            const kolomSaldo = kolomTotal[kolomTotal.length - 1];

            if (kolomSaldo) {
                kolomSaldo.textContent = rupiah(total);
                kolomSaldo.classList.add('neraca-nominal');
            }
        }

        return total;
    }

    // ==================================================
    // UPDATE RINGKASAN
    // ==================================================

    function updateRingkasanUtama(totalAset, totalKewajiban, totalEkuitas, selisih) {
        const nilai = [
            totalAset,
            totalKewajiban,
            totalEkuitas,
            selisih
        ];

        const cards = ringkasanUtama.querySelectorAll('.akun-summary-card');

        cards.forEach((card, index) => {
            const strong = card.querySelector('strong');

            if (strong) {
                strong.textContent = rupiah(nilai[index] || 0);
            }
        });
    }

    function updatePemeriksaan(totalAset, totalKewajiban, totalEkuitas, sudahDihitung) {
        const nilai = [
            totalAset,
            totalKewajiban + totalEkuitas,
            totalAset - totalKewajiban - totalEkuitas
        ];

        const cards = ringkasanPemeriksaan.querySelectorAll('.akun-summary-card');

        cards.forEach((card, index) => {
            const strong = card.querySelector('strong');

            if (!strong) return;

            if (index < 3) {
                strong.textContent = rupiah(nilai[index]);
            } else {
                const selisih = nilai[2];
                const seimbang = Math.abs(selisih) < 1;

                strong.textContent = !sudahDihitung
                    ? 'Belum Dihitung'
                    : seimbang
                        ? 'Seimbang'
                        : 'Tidak Seimbang';

                strong.classList.remove(
                    'neraca-status',
                    'seimbang',
                    'belum-seimbang',
                    'belum-dihitung'
                );

                strong.classList.add(
                    'neraca-status',
                    !sudahDihitung
                        ? 'belum-dihitung'
                        : seimbang
                            ? 'seimbang'
                            : 'belum-seimbang'
                );

                const small = card.querySelector('small');

                if (small) {
                    small.textContent = !sudahDihitung
                        ? 'Menunggu data pembukuan'
                        : seimbang
                            ? 'Persamaan akuntansi terpenuhi'
                            : 'Terdapat selisih pada neraca';
                }
            }
        });
    }

    // ==================================================
    // TAMPILKAN NERACA
    // ==================================================

    function tampilkanNeraca() {
        if (!filterPeriode.value) {
            alert('Silakan pilih periode laporan.');
            return;
        }

        if (!inputTanggal.value) {
            alert('Silakan tentukan tanggal posisi neraca.');
            return;
        }

        const seluruhJurnal = ambilDataJurnal();

        const hasilAkun = daftarAkun.map(akun => {
            const transaksi = seluruhJurnal.filter(item => {
                return item.kodeAkun === akun.kode &&
                    item.tanggal <= inputTanggal.value;
            });

            return {
                ...akun,
                saldo: hitungSaldoAkun(akun, transaksi)
            };
        });

        const asetLancar = hasilAkun.filter(akun =>
            akun.kelompok === 'Aset' && akun.kategori === 'lancar'
        );

        const asetTetap = hasilAkun.filter(akun =>
            akun.kelompok === 'Aset' && akun.kategori === 'tetap'
        );

        const kewajiban = hasilAkun.filter(akun =>
            akun.kelompok === 'Kewajiban'
        );

        const ekuitas = hasilAkun.filter(akun =>
            akun.kelompok === 'Ekuitas'
        );

        // Hitung subtotal setiap bagian.
        const totalAsetLancar = isiSaldoTabel(
            panelAset,
            asetLancar,
            'Jumlah Aset Lancar'
        );

        const totalAsetTetap = isiSaldoTabel(
            panelAset,
            asetTetap,
            'Jumlah Aset Tetap'
        );

        const totalAset = totalAsetLancar + totalAsetTetap;

        const totalKewajiban = isiSaldoTabel(
            panelKewajiban,
            kewajiban,
            'Jumlah Kewajiban'
        );

        const totalEkuitas = isiSaldoTabel(
            panelEkuitas,
            ekuitas,
            'Jumlah Ekuitas'
        );

        const selisih = totalAset - totalKewajiban - totalEkuitas;

        updateRingkasanUtama(
            totalAset,
            totalKewajiban,
            totalEkuitas,
            selisih
        );

        updatePemeriksaan(
            totalAset,
            totalKewajiban,
            totalEkuitas,
            true
        );

        const catatan = panelPemeriksaan.querySelector('.akun-table-note');

        if (catatan) {
            catatan.innerHTML = `
                <span>
                    Posisi Neraca: <strong>${escapeHtml(inputTanggal.value)}</strong>
                </span>
                <span>
                    Persamaan: Aset = Kewajiban + Ekuitas
                </span>
            `;
        }
    }

    // ==================================================
    // RESET NERACA
    // ==================================================

    function resetNeraca() {
        updateRingkasanUtama(0, 0, 0, 0);
        updatePemeriksaan(0, 0, 0, false);

        const catatan = panelPemeriksaan.querySelector('.akun-table-note');

        if (catatan) {
            catatan.innerHTML = `
                <span>Persamaan: Aset = Kewajiban + Ekuitas.</span>
                <span>Belum terhubung ke database.</span>
            `;
        }
    }

    // ==================================================
    // CETAK LAPORAN
    // ==================================================

    function cetakLaporan() {
        if (!filterPeriode.value || !inputTanggal.value) {
            alert('Tampilkan neraca terlebih dahulu.');
            return;
        }

        window.print();
    }

    // ==================================================
    // EKSPOR CSV
    // ==================================================

    function eksporExcel() {
        if (!filterPeriode.value || !inputTanggal.value) {
            alert('Tampilkan neraca terlebih dahulu.');
            return;
        }

        const semuaTabel = [
            panelAset.querySelector('.akun-table'),
            panelKewajiban.querySelector('.akun-table'),
            panelEkuitas.querySelector('.akun-table')
        ];

        const barisCSV = [
            ['LAPORAN NERACA'],
            ['Periode', filterPeriode.value],
            ['Posisi per tanggal', inputTanggal.value],
            [],
            ['Kode Akun', 'Nama Akun', 'Saldo']
        ];

        semuaTabel.forEach(tabel => {
            if (!tabel) return;

            const rows = tabel.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const cells = Array.from(row.querySelectorAll('td'));

                if (cells.length === 3) {
                    barisCSV.push(
                        cells.map(cell => cell.textContent.trim())
                    );
                }
            });

            barisCSV.push([]);
        });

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
        link.download = `Neraca-${inputTanggal.value}.csv`;

        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);
    }

    // ==================================================
    // EVENT TOMBOL
    // ==================================================

    tombol[0].addEventListener('click', tampilkanNeraca);
    tombol[1].addEventListener('click', cetakLaporan);
    tombol[2].addEventListener('click', eksporExcel);

    // ==================================================
    // INISIALISASI
    // ==================================================

    resetNeraca();

    console.log('Neraca aktif - mode simulasi browser.');
});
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
        console.warn('Struktur halaman Informasi Saldo belum lengkap.');
        return;
    }

    const panelFilter = panel[0];
    const panelDaftar = panel[1];

    // ==================================================
    // REFERENSI ELEMEN BLADE
    // ==================================================

    const inputTanggal = panelFilter.querySelector('input[type="date"]');
    const selectFilter = panelFilter.querySelectorAll('select');
    const inputCari = panelFilter.querySelector('input[type="text"]');
    const tombol = panelFilter.querySelectorAll('button');

    const cards = halaman.querySelectorAll(
        ':scope > .akun-summary-grid .akun-summary-card'
    );

    const tabel = panelDaftar.querySelector('.akun-table');
    const tbody = tabel?.querySelector('tbody');
    const tfoot = tabel?.querySelector('tfoot');
    const catatan = panelDaftar.querySelector('.akun-table-note');

    if (
        !inputTanggal ||
        selectFilter.length < 2 ||
        !inputCari ||
        tombol.length < 3 ||
        cards.length < 4 ||
        !tbody ||
        !tfoot
    ) {
        console.warn('Elemen Informasi Saldo belum sesuai dengan Blade.');
        return;
    }

    const filterKelompok = selectFilter[0];
    const filterJenisSaldo = selectFilter[1];

    // ==================================================
    // MASTER AKUN
    // Kode akun mengikuti daftar pada modul laporan.
    // ==================================================

    const daftarAkun = [
        // ASET
        { kode: '1-100', nama: 'Kas', kelompok: 'Aset', normal: 'Debit' },
        { kode: '1-101', nama: 'Bank', kelompok: 'Aset', normal: 'Debit' },
        { kode: '1-102', nama: 'Piutang', kelompok: 'Aset', normal: 'Debit' },
        { kode: '1-200', nama: 'Peralatan Kantor', kelompok: 'Aset', normal: 'Debit' },
        { kode: '1-201', nama: 'Kendaraan', kelompok: 'Aset', normal: 'Debit' },
        { kode: '1-202', nama: 'Bangunan', kelompok: 'Aset', normal: 'Debit' },

        // KEWAJIBAN
        { kode: '2-100', nama: 'Hutang Usaha', kelompok: 'Kewajiban', normal: 'Kredit' },
        { kode: '2-102', nama: 'Hutang Gaji Karyawan', kelompok: 'Kewajiban', normal: 'Kredit' },
        { kode: '2-103', nama: 'Hutang Biaya Operasional', kelompok: 'Kewajiban', normal: 'Kredit' },
        { kode: '2-104', nama: 'Hutang Pajak', kelompok: 'Kewajiban', normal: 'Kredit' },

        // MODAL
        { kode: '3-100', nama: 'Modal Pemilik', kelompok: 'Modal', normal: 'Kredit' },
        { kode: '3-101', nama: 'Tambahan Modal', kelompok: 'Modal', normal: 'Kredit' },
        { kode: '3-102', nama: 'Prive Pemilik', kelompok: 'Modal', normal: 'Debit' },
        { kode: '3-103', nama: 'Saldo Laba', kelompok: 'Modal', normal: 'Kredit' },

        // PENDAPATAN
        { kode: '4-100', nama: 'Pendapatan Jasa Notaris', kelompok: 'Pendapatan', normal: 'Kredit' },
        { kode: '4-101', nama: 'Pendapatan Legalisasi', kelompok: 'Pendapatan', normal: 'Kredit' },
        { kode: '4-102', nama: 'Pendapatan Waarmerking', kelompok: 'Pendapatan', normal: 'Kredit' },
        { kode: '4-103', nama: 'Pendapatan Jasa PPAT', kelompok: 'Pendapatan', normal: 'Kredit' },
        { kode: '4-104', nama: 'Pendapatan Konsultasi', kelompok: 'Pendapatan', normal: 'Kredit' },
        { kode: '4-105', nama: 'Pendapatan Administrasi', kelompok: 'Pendapatan', normal: 'Kredit' },
        { kode: '4-106', nama: 'Pendapatan Lain-lain', kelompok: 'Pendapatan', normal: 'Kredit' },

        // BEBAN
        { kode: '5-100', nama: 'Beban Gaji Karyawan', kelompok: 'Beban', normal: 'Debit' },
        { kode: '5-101', nama: 'Beban Tunjangan Karyawan', kelompok: 'Beban', normal: 'Debit' },
        { kode: '5-102', nama: 'Beban Listrik', kelompok: 'Beban', normal: 'Debit' },
        { kode: '5-103', nama: 'Beban Air', kelompok: 'Beban', normal: 'Debit' },
        { kode: '5-104', nama: 'Beban Internet dan Telepon', kelompok: 'Beban', normal: 'Debit' },
        { kode: '5-105', nama: 'Beban ATK', kelompok: 'Beban', normal: 'Debit' },
        { kode: '5-106', nama: 'Beban Transportasi', kelompok: 'Beban', normal: 'Debit' },
        { kode: '5-107', nama: 'Beban Penyusutan', kelompok: 'Beban', normal: 'Debit' },
        { kode: '5-108', nama: 'Beban Administrasi Bank', kelompok: 'Beban', normal: 'Debit' },
        { kode: '5-109', nama: 'Beban Pajak', kelompok: 'Beban', normal: 'Debit' },
        { kode: '5-110', nama: 'Beban Lain-lain', kelompok: 'Beban', normal: 'Debit' }
    ];

    // ==================================================
    // STYLE
    // ==================================================

    const style = document.createElement('style');

    style.textContent = `
        .informasi-saldo-nominal {
            text-align:right !important;
            white-space:nowrap;
        }

        .informasi-saldo-normal {
            display:inline-block;
            padding:5px 9px;
            border-radius:6px;
            background:#f1f5f9;
            color:#475569;
            font-size:12px;
            font-weight:600;
        }

        .informasi-saldo-kosong {
            text-align:center;
            padding:35px 15px !important;
        }

        .informasi-saldo-akhir {
            font-weight:700;
        }

        @media print {
            .informasi-saldo-tidak-cetak {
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
    // AKTIFKAN FILTER
    // ==================================================

    inputTanggal.disabled = false;
    filterKelompok.disabled = false;
    filterJenisSaldo.disabled = false;
    inputCari.disabled = false;

    tombol.forEach(button => {
        button.disabled = false;
    });

    const sekarang = new Date();

    inputTanggal.value = [
        sekarang.getFullYear(),
        String(sekarang.getMonth() + 1).padStart(2, '0'),
        String(sekarang.getDate()).padStart(2, '0')
    ].join('-');

    filterKelompok.innerHTML = `
        <option value="">Semua Kelompok Akun</option>
        <option value="Aset">Aset</option>
        <option value="Kewajiban">Kewajiban</option>
        <option value="Modal">Modal</option>
        <option value="Pendapatan">Pendapatan</option>
        <option value="Beban">Beban</option>
    `;

    filterJenisSaldo.innerHTML = `
        <option value="">Semua Saldo</option>
        <option value="Debit">Saldo Debit</option>
        <option value="Kredit">Saldo Kredit</option>
        <option value="Nol">Saldo Nol</option>
    `;

    // ==================================================
    // SUMBER DATA JURNAL
    // ==================================================

    /*
     * Data akan diambil dari modul Jurnal Umum.
     *
     * Format transaksi:
     *
     * {
     *     tanggal: '2026-01-10',
     *     nomorJurnal: 'JU-001',
     *     kodeAkun: '1-100',
     *     debit: 1000000,
     *     kredit: 0
     * }
     *
     * Perhitungan saldo dilakukan secara kumulatif
     * dari transaksi awal sampai tanggal laporan.
     *
     * Belum ada sumber transaksi bersama pada tahap ini.
     */

    function ambilDataJurnal() {
        return [];
    }

    // ==================================================
    // HITUNG SALDO AKUN SAMPAI TANGGAL LAPORAN
    // ==================================================

    function hitungSaldo(akun, seluruhJurnal) {
        const transaksi = seluruhJurnal.filter(item => {
            return item.kodeAkun === akun.kode &&
                item.tanggal <= inputTanggal.value;
        });

        let totalDebit = 0;
        let totalKredit = 0;

        transaksi.forEach(item => {
            totalDebit += angka(item.debit);
            totalKredit += angka(item.kredit);
        });

        const saldoBersih = totalDebit - totalKredit;

        const saldoDebit = Math.max(saldoBersih, 0);
        const saldoKredit = Math.max(-saldoBersih, 0);

        return {
            totalDebit,
            totalKredit,
            saldoDebit,
            saldoKredit,
            saldoAkhir: Math.abs(saldoBersih),
            jenisSaldo: saldoBersih > 0
                ? 'Debit'
                : saldoBersih < 0
                    ? 'Kredit'
                    : 'Nol'
        };
    }

    // ==================================================
    // UPDATE RINGKASAN
    // ==================================================

    function updateRingkasan(data) {
        const totalAkun = data.length;

        const totalDebit = data.reduce((total, item) => {
            return total + item.saldoDebit;
        }, 0);

        const totalKredit = data.reduce((total, item) => {
            return total + item.saldoKredit;
        }, 0);

        const akunBersaldo = data.filter(item => {
            return item.saldoAkhir > 0;
        }).length;

        const nilai = [
            totalAkun,
            rupiah(totalDebit),
            rupiah(totalKredit),
            akunBersaldo
        ];

        cards.forEach((card, index) => {
            const strong = card.querySelector('strong');

            if (strong) {
                strong.textContent = nilai[index];
            }
        });
    }

    // ==================================================
    // RENDER TABEL
    // ==================================================

    function renderTabel(data) {
        tbody.innerHTML = '';

        if (!data.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="informasi-saldo-kosong">
                        <strong>Tidak ada akun yang sesuai dengan filter.</strong>
                        <br>
                        <small>
                            Periksa kembali kelompok akun, jenis saldo,
                            atau kata pencarian.
                        </small>
                    </td>
                </tr>
            `;

            return;
        }

        data.forEach((akun, index) => {
            const row = document.createElement('tr');

            row.innerHTML = `
                <td>${index + 1}</td>
                <td>${escapeHtml(akun.kode)}</td>
                <td>${escapeHtml(akun.nama)}</td>
                <td>${escapeHtml(akun.kelompok)}</td>
                <td>
                    <span class="informasi-saldo-normal">
                        ${akun.normal}
                    </span>
                </td>
                <td class="informasi-saldo-nominal">
                    ${akun.saldoDebit ? rupiah(akun.saldoDebit) : '-'}
                </td>
                <td class="informasi-saldo-nominal">
                    ${akun.saldoKredit ? rupiah(akun.saldoKredit) : '-'}
                </td>
                <td class="informasi-saldo-nominal informasi-saldo-akhir">
                    ${rupiah(akun.saldoAkhir)}
                    <small>(${akun.jenisSaldo})</small>
                </td>
            `;

            tbody.appendChild(row);
        });
    }

    // ==================================================
    // UPDATE TOTAL TABEL
    // ==================================================

    function updateTotal(data) {
        const totalDebit = data.reduce((total, item) => {
            return total + item.saldoDebit;
        }, 0);

        const totalKredit = data.reduce((total, item) => {
            return total + item.saldoKredit;
        }, 0);

        const totalAkhir = data.reduce((total, item) => {
            return total + item.saldoAkhir;
        }, 0);

        const kolom = tfoot.querySelectorAll('th');

        if (kolom.length >= 3) {
            kolom[kolom.length - 3].textContent = rupiah(totalDebit);
            kolom[kolom.length - 2].textContent = rupiah(totalKredit);
            kolom[kolom.length - 1].textContent = rupiah(totalAkhir);
        }
    }

    // ==================================================
    // FILTER DAN TAMPILKAN SALDO
    // ==================================================

    let dataTerakhir = [];

    function tampilkanSaldo() {
        if (!inputTanggal.value) {
            alert('Silakan pilih tanggal posisi saldo.');
            return;
        }

        const seluruhJurnal = ambilDataJurnal();

        // Hitung saldo semua akun sampai tanggal laporan.
        const seluruhSaldo = daftarAkun.map(akun => {
            return {
                ...akun,
                ...hitungSaldo(akun, seluruhJurnal)
            };
        });

        // Filter kelompok akun.
        let hasil = seluruhSaldo.filter(akun => {
            return !filterKelompok.value ||
                akun.kelompok === filterKelompok.value;
        });

        // Filter jenis saldo.
        if (filterJenisSaldo.value) {
            hasil = hasil.filter(akun => {
                return akun.jenisSaldo === filterJenisSaldo.value;
            });
        }

        // Filter pencarian kode atau nama akun.
        const kataKunci = inputCari.value.trim().toLowerCase();

        if (kataKunci) {
            hasil = hasil.filter(akun => {
                return akun.kode.toLowerCase().includes(kataKunci) ||
                    akun.nama.toLowerCase().includes(kataKunci);
            });
        }

        dataTerakhir = hasil;

        renderTabel(hasil);
        updateTotal(hasil);
        updateRingkasan(hasil);

        if (catatan) {
            catatan.innerHTML = `
                <span>
                    Posisi saldo per tanggal:
                    <strong>${escapeHtml(inputTanggal.value)}</strong>
                </span>
                <span>
                    Menampilkan <strong>${hasil.length}</strong> akun.
                </span>
            `;
        }

        console.log('Informasi Saldo berhasil ditampilkan.', {
            tanggal: inputTanggal.value,
            jumlahAkun: hasil.length,
            data: hasil
        });
    }

    // ==================================================
    // RESET TAMPILAN
    // ==================================================

    function resetTampilan() {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="informasi-saldo-kosong">
                    <strong>Belum ada informasi saldo.</strong>
                    <br>
                    <small>
                        Informasi saldo akan dihitung setelah
                        data transaksi pembukuan tersedia.
                    </small>
                </td>
            </tr>
        `;

        const kolom = tfoot.querySelectorAll('th');

        if (kolom.length >= 3) {
            kolom[kolom.length - 3].textContent = rupiah(0);
            kolom[kolom.length - 2].textContent = rupiah(0);
            kolom[kolom.length - 1].textContent = rupiah(0);
        }

        updateRingkasan([]);

        if (catatan) {
            catatan.innerHTML = `
                <span>
                    Saldo ditampilkan berdasarkan posisi akun
                    pada tanggal laporan.
                </span>
                <span>Belum terhubung ke database.</span>
            `;
        }

        dataTerakhir = [];
    }

    // ==================================================
    // CETAK LAPORAN
    // ==================================================

    function cetakLaporan() {
        if (!inputTanggal.value) {
            alert('Tentukan tanggal laporan terlebih dahulu.');
            return;
        }

        if (!dataTerakhir.length) {
            alert('Belum ada data saldo untuk dicetak.');
            return;
        }

        window.print();
    }

    // ==================================================
    // EKSPOR CSV
    // ==================================================

    function eksporExcel() {
        if (!inputTanggal.value) {
            alert('Tentukan tanggal laporan terlebih dahulu.');
            return;
        }

        if (!dataTerakhir.length) {
            alert('Belum ada data saldo untuk diekspor.');
            return;
        }

        const header = [
            'No.',
            'Kode Akun',
            'Nama Akun',
            'Kelompok Akun',
            'Saldo Normal',
            'Saldo Debit',
            'Saldo Kredit',
            'Saldo Akhir',
            'Jenis Saldo'
        ];

        const rows = dataTerakhir.map((akun, index) => [
            index + 1,
            akun.kode,
            akun.nama,
            akun.kelompok,
            akun.normal,
            akun.saldoDebit,
            akun.saldoKredit,
            akun.saldoAkhir,
            akun.jenisSaldo
        ]);

        const totalDebit = dataTerakhir.reduce((total, item) => {
            return total + item.saldoDebit;
        }, 0);

        const totalKredit = dataTerakhir.reduce((total, item) => {
            return total + item.saldoKredit;
        }, 0);

        const totalAkhir = dataTerakhir.reduce((total, item) => {
            return total + item.saldoAkhir;
        }, 0);

        const csv = [
            ['INFORMASI SALDO'],
            ['Posisi Saldo Per Tanggal', inputTanggal.value],
            [],
            header,
            ...rows,
            [],
            [
                'TOTAL SALDO',
                '',
                '',
                '',
                '',
                totalDebit,
                totalKredit,
                totalAkhir,
                ''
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
        link.download = `Informasi-Saldo-${inputTanggal.value}.csv`;

        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);
    }

    // ==================================================
    // EVENT FILTER
    // ==================================================

    filterKelompok.addEventListener('change', tampilkanSaldo);
    filterJenisSaldo.addEventListener('change', tampilkanSaldo);

    inputCari.addEventListener('input', tampilkanSaldo);
    inputTanggal.addEventListener('change', tampilkanSaldo);

    // ==================================================
    // EVENT TOMBOL
    // ==================================================

    tombol[0].addEventListener('click', tampilkanSaldo);
    tombol[1].addEventListener('click', cetakLaporan);
    tombol[2].addEventListener('click', eksporExcel);

    // ==================================================
    // INISIALISASI
    // ==================================================

    resetTampilan();

    console.log('Informasi Saldo aktif - mode simulasi browser.');
});
const onPembukuanReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
        callback();
    }
};

onPembukuanReady(function () {
    const halaman = document.querySelector('[data-slip-page]');
    if (!halaman) return;

    const jenisHalaman = halaman.dataset.slipPage;

    const KEY_DATA = 'enotarius_slip_gaji_simulasi';
    const KEY_NOMOR = 'enotarius_slip_gaji_nomor_terakhir';
    const KEY_PERIODE = 'enotarius_slip_gaji_periode';

    const namaBulan = [
        'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];

    const sekarang = new Date();

    function bacaData() {
        try {
            const data = JSON.parse(sessionStorage.getItem(KEY_DATA) || '[]');
            return Array.isArray(data) ? data : [];
        } catch (error) {
            return [];
        }
    }

    function simpanData(data) {
        sessionStorage.setItem(KEY_DATA, JSON.stringify(data));
    }

    function angka(nilai) {
        return Math.max(0, Number(nilai) || 0);
    }

    function rupiah(nilai) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(Number(nilai) || 0);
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

    function tanggalLokal() {
        const y = sekarang.getFullYear();
        const m = String(sekarang.getMonth() + 1).padStart(2, '0');
        const d = String(sekarang.getDate()).padStart(2, '0');

        return `${y}-${m}-${d}`;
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

    function formatPeriode(bulan, tahun) {
        return `${namaBulan[Number(bulan) - 1]} ${tahun}`;
    }

    function ambilPeriode() {
        try {
            const periode = JSON.parse(sessionStorage.getItem(KEY_PERIODE) || '{}');

            return {
                bulan: String(periode.bulan || sekarang.getMonth() + 1),
                tahun: String(periode.tahun || sekarang.getFullYear())
            };
        } catch (error) {
            return {
                bulan: String(sekarang.getMonth() + 1),
                tahun: String(sekarang.getFullYear())
            };
        }
    }

    function simpanPeriode(bulan, tahun) {
        sessionStorage.setItem(KEY_PERIODE, JSON.stringify({
            bulan: String(bulan),
            tahun: String(tahun)
        }));
    }

    function buatNomorSlip(bulan, tahun) {
        const nomorBaru = Number(sessionStorage.getItem(KEY_NOMOR) || 0) + 1;

        sessionStorage.setItem(KEY_NOMOR, String(nomorBaru));

        return `SLG-${String(tahun).slice(-2)}${String(bulan).padStart(2, '0')}-${String(nomorBaru).padStart(4, '0')}`;
    }

    // ==================================================
    // STYLE KHUSUS SLIP GAJI
    // ==================================================

    const style = document.createElement('style');

    style.textContent = `
        .slip-page-panel {
            background:#fff;
            border:1px solid #e5e7eb;
            border-radius:12px;
            padding:24px;
            margin-bottom:24px;
        }

        .slip-page-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
            padding-bottom:18px;
            border-bottom:1px solid #e5e7eb;
            margin-bottom:22px;
        }

        .slip-page-header h3 {
            margin:0 0 5px;
            font-size:19px;
            color:#1e293b;
        }

        .slip-page-header p {
            margin:0;
            font-size:13px;
            color:#64748b;
        }

        .slip-section-heading {
            font-size:15px;
            font-weight:700;
            color:#334155;
            padding-bottom:10px;
            margin:24px 0 16px;
            border-bottom:1px solid #e2e8f0;
        }

        .slip-input-grid {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:18px;
        }

        .slip-input-group {
            display:flex;
            flex-direction:column;
            gap:7px;
        }

        .slip-input-group label {
            font-size:13px;
            font-weight:600;
            color:#475569;
        }

        .slip-input-group input,
        .slip-input-group select {
            width:100%;
            min-height:43px;
            padding:10px 12px;
            border:1px solid #cbd5e1;
            border-radius:7px;
            background:#fff;
            color:#1e293b;
            font:inherit;
            box-sizing:border-box;
        }

        .slip-input-group input:focus,
        .slip-input-group select:focus {
            outline:2px solid #c7d2fe;
            border-color:#6366f1;
        }

        .slip-summary-input {
            background:#f8fafc;
            border:1px solid #e2e8f0;
            border-radius:10px;
            padding:18px;
            margin-top:24px;
        }

        .slip-summary-row {
            display:flex;
            justify-content:space-between;
            gap:15px;
            margin:9px 0;
            font-size:14px;
        }

        .slip-summary-net {
            border-top:1px solid #cbd5e1;
            padding-top:13px;
            margin-top:13px;
            font-size:17px;
            font-weight:700;
        }

        .slip-form-actions {
            display:flex;
            justify-content:flex-end;
            gap:10px;
            flex-wrap:wrap;
            margin-top:24px;
        }

        .slip-btn-secondary {
            background:#e2e8f0 !important;
            color:#334155 !important;
        }

        .slip-preview {
            max-width:850px;
            margin:0 auto;
            padding:35px;
            border:1px solid #e2e8f0;
            border-radius:8px;
            background:#fff;
            color:#222;
        }

        .slip-preview-kop {
            text-align:center;
            padding-bottom:14px;
            border-bottom:3px double #222;
        }

        .slip-preview-kop h2 {
            margin:0 0 5px;
            font-size:21px;
        }

        .slip-preview-kop h3 {
            margin:0 0 5px;
            font-size:17px;
        }

        .slip-preview-kop p {
            margin:3px 0;
            font-size:12px;
            color:#555;
        }

        .slip-preview-title {
            text-align:center;
            margin:24px 0;
        }

        .slip-preview-title h3 {
            margin:0 0 5px;
            font-size:19px;
        }

        .slip-preview-identitas {
            width:100%;
            margin-bottom:22px;
            font-size:13px;
        }

        .slip-preview-identitas td {
            padding:4px 5px;
        }

        .slip-preview-identitas td:first-child {
            width:180px;
        }

        .slip-preview-table {
            width:100%;
            border-collapse:collapse;
        }

        .slip-preview-table th {
            text-align:left;
            background:#f1f5f9;
            padding:11px;
            border-top:1px solid #64748b;
            border-bottom:1px solid #64748b;
            font-size:13px;
        }

        .slip-preview-table td {
            padding:10px 11px;
            border-bottom:1px solid #e2e8f0;
            font-size:13px;
        }

        .slip-preview-table .nominal {
            text-align:right;
            white-space:nowrap;
        }

        .slip-preview-table .total-row {
            font-weight:700;
        }

        .slip-preview-table .net-row td {
            font-size:15px;
            font-weight:700;
            border-top:2px solid #334155;
            border-bottom:2px solid #334155;
            padding-top:13px;
            padding-bottom:13px;
        }

        .slip-preview-signature {
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:40px;
            margin-top:55px;
            text-align:center;
            font-size:13px;
        }

        .slip-sign-space {
            height:75px;
        }

        .slip-sign-name {
            display:inline-block;
            min-width:160px;
            padding-bottom:4px;
            border-bottom:1px solid #222;
            font-weight:700;
        }

        .slip-preview-note {
            text-align:center;
            font-size:11px;
            color:#64748b;
            margin-top:25px;
        }

        .slip-empty {
            text-align:center;
            padding:35px 15px;
        }

        @media(max-width:650px) {
            .slip-input-grid {
                grid-template-columns:1fr;
            }

            .slip-page-panel {
                padding:16px;
            }

            .slip-preview {
                padding:18px;
                overflow-x:auto;
            }

            .slip-preview-signature {
                gap:15px;
            }
        }

        @media print {
            @page {
                size:A4 portrait;
                margin:15mm 17mm;
            }

            body * {
                visibility:hidden !important;
            }

            #areaCetakSlip,
            #areaCetakSlip * {
                visibility:visible !important;
            }

            #areaCetakSlip {
                position:absolute;
                left:0;
                top:0;
                width:100%;
                margin:0;
                padding:0;
                border:0;
            }

            .slip-preview {
                max-width:none;
                border:0;
                padding:0;
            }

            .slip-preview-kop,
            .slip-preview-identitas,
            .slip-preview-table,
            .slip-preview-signature {
                break-inside:avoid;
                page-break-inside:avoid;
            }
        }
    `;

    document.head.appendChild(style);

    // ==================================================
    // HALAMAN DAFTAR SLIP GAJI
    // ==================================================

    function halamanDaftar() {
        const bulanInput = halaman.querySelector('#filterBulan');
        const tahunInput = halaman.querySelector('#filterTahun');
        const tbody = halaman.querySelector('#tabelSlipGaji');
        const inputCari = halaman.querySelector('#cariSlip');
        const statusInput = halaman.querySelector('#filterStatus');

        const periode = ambilPeriode();

        bulanInput.innerHTML =
            '<option value="">Pilih Bulan</option>' +
            namaBulan.map((nama, index) =>
                `<option value="${index + 1}">${nama}</option>`
            ).join('');

        tahunInput.innerHTML = '<option value="">Pilih Tahun</option>';

        for (
            let tahun = sekarang.getFullYear() - 2;
            tahun <= sekarang.getFullYear() + 1;
            tahun++
        ) {
            tahunInput.add(new Option(tahun, tahun));
        }

        bulanInput.value = periode.bulan;
        tahunInput.value = periode.tahun;

        function dataPeriode() {
            return bacaData().filter(slip =>
                slip.bulan === String(bulanInput.value) &&
                slip.tahun === String(tahunInput.value)
            );
        }

        function updateRingkasan() {
            const data = dataPeriode();

            const bruto = data.reduce((total, slip) => total + angka(slip.bruto), 0);
            const potongan = data.reduce((total, slip) => total + angka(slip.potongan), 0);
            const bersih = data.reduce((total, slip) => total + angka(slip.bersih), 0);

            halaman.querySelector('#summaryBruto').textContent = rupiah(bruto);
            halaman.querySelector('#summaryPotongan').textContent = rupiah(potongan);
            halaman.querySelector('#summaryBersih').textContent = rupiah(bersih);
            halaman.querySelector('#summaryJumlah').textContent = data.length;
        }

        function renderTabel() {
            const kata = inputCari.value.toLowerCase().trim();
            const status = statusInput.value;

            const hasil = dataPeriode().filter(slip => {
                const cocokCari =
                    slip.nama.toLowerCase().includes(kata) ||
                    slip.nomor.toLowerCase().includes(kata);

                const cocokStatus = !status || slip.status === status;

                return cocokCari && cocokStatus;
            });

            tbody.innerHTML = '';

            if (!hasil.length) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="10" class="slip-empty">
                            <strong>Belum ada data slip gaji.</strong><br>
                            <small>Belum ada slip pada periode yang dipilih.</small>
                        </td>
                    </tr>
                `;
                return;
            }

            hasil.forEach((slip, index) => {
                const row = document.createElement('tr');

                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${escapeHtml(slip.nomor)}</td>
                    <td>${formatTanggal(slip.tanggal)}</td>
                    <td>${escapeHtml(slip.nama)}</td>
                    <td>${escapeHtml(slip.jabatan)}</td>
                    <td style="text-align:right">${rupiah(slip.bruto)}</td>
                    <td style="text-align:right">${rupiah(slip.potongan)}</td>
                    <td style="text-align:right"><strong>${rupiah(slip.bersih)}</strong></td>
                    <td><span class="akun-status">${escapeHtml(slip.status)}</span></td>
                    <td>
                        <button type="button" class="btn-tambah-akun"
                            data-preview-slip="${escapeHtml(slip.nomor)}">
                            Preview
                        </button>
                    </td>
                `;

                tbody.appendChild(row);
            });
        }

        function cetakRekap() {
            if (!bulanInput.value || !tahunInput.value) {
                alert('Pilih bulan dan tahun terlebih dahulu.');
                return;
            }

            const data = dataPeriode();

            const rows = data.map((slip, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${escapeHtml(slip.nama)}</td>
                    <td>${escapeHtml(slip.jabatan)}</td>
                    <td>${rupiah(slip.bruto)}</td>
                    <td>${rupiah(slip.potongan)}</td>
                    <td>${rupiah(slip.bersih)}</td>
                    <td>${escapeHtml(slip.status)}</td>
                </tr>
            `).join('');

            const win = window.open('', '_blank');

            if (!win) {
                alert('Izinkan pop-up browser untuk mencetak rekap.');
                return;
            }

            win.document.write(`
                <!DOCTYPE html>
                <html lang="id">
                <head>
                    <meta charset="UTF-8">
                    <title>Rekap Penggajian</title>
                    <style>
                        @page { size:A4 landscape; margin:15mm; }
                        body { font-family:Arial,sans-serif; color:#222; }
                        h2 { text-align:center; }
                        table { width:100%;border-collapse:collapse;margin-top:20px; }
                        th,td { border:1px solid #ddd;padding:9px;text-align:left; }
                        th { background:#f1f5f9; }
                    </style>
                </head>
                <body>
                    <h2>REKAP PENGGAJIAN KARYAWAN</h2>
                    <p>Periode: ${formatPeriode(bulanInput.value, tahunInput.value)}</p>
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th><th>Nama Karyawan</th><th>Jabatan</th>
                                <th>Gaji Bruto</th><th>Potongan</th>
                                <th>Gaji Bersih</th><th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${rows || '<tr><td colspan="7">Belum ada data.</td></tr>'}
                        </tbody>
                    </table>
                </body>
                </html>
            `);

            win.document.close();
            win.onload = () => win.print();
        }

        function eksporExcel() {
            const data = dataPeriode();

            if (!data.length) {
                alert('Belum ada data untuk diekspor.');
                return;
            }

            const kolom = [
                'Nomor Slip', 'Tanggal', 'Nama Karyawan', 'Jabatan',
                'Gaji Pokok', 'Tunjangan', 'Uang Lembur', 'Bonus',
                'Gaji Bruto', 'PPh 21', 'Potongan Lainnya',
                'Total Potongan', 'Gaji Bersih', 'Status'
            ];

            const rows = data.map(slip => [
                slip.nomor, slip.tanggal, slip.nama, slip.jabatan,
                slip.pokok, slip.tunjangan, slip.lembur, slip.bonus,
                slip.bruto, slip.pph, slip.potonganLain,
                slip.potongan, slip.bersih, slip.status
            ]);

            const csv = [kolom, ...rows]
                .map(row => row.map(value =>
                    `"${String(value ?? '').replace(/"/g, '""')}"`
                ).join(';'))
                .join('\r\n');

            const blob = new Blob(
                ['\uFEFF' + csv],
                { type: 'text/csv;charset=utf-8;' }
            );

            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');

            link.href = url;
            link.download = `Rekap-Gaji-${bulanInput.value}-${tahunInput.value}.csv`;

            document.body.appendChild(link);
            link.click();
            link.remove();

            URL.revokeObjectURL(url);
        }

        halaman.querySelector('#btnBuatSlip').addEventListener('click', function () {
            if (!bulanInput.value || !tahunInput.value) {
                alert('Pilih bulan dan tahun penggajian terlebih dahulu.');
                return;
            }

            simpanPeriode(bulanInput.value, tahunInput.value);
            window.location.href = halaman.dataset.createUrl;
        });

        halaman.querySelector('#btnTampilkanData').addEventListener('click', function () {
            if (!bulanInput.value || !tahunInput.value) {
                alert('Pilih bulan dan tahun penggajian terlebih dahulu.');
                return;
            }

            simpanPeriode(bulanInput.value, tahunInput.value);
            renderTabel();
            updateRingkasan();

            const jumlah = dataPeriode().length;

            alert(jumlah
                ? `${jumlah} slip gaji ditemukan.`
                : 'Belum ada slip gaji pada periode tersebut.');
        });

        halaman.querySelector('#btnCetakRekap').addEventListener('click', cetakRekap);
        halaman.querySelector('#btnEksporExcel').addEventListener('click', eksporExcel);

        inputCari.addEventListener('input', renderTabel);
        statusInput.addEventListener('change', renderTabel);

        bulanInput.addEventListener('change', function () {
            simpanPeriode(bulanInput.value, tahunInput.value);
        });

        tahunInput.addEventListener('change', function () {
            simpanPeriode(bulanInput.value, tahunInput.value);
        });

        tbody.addEventListener('click', function (event) {
            const tombol = event.target.closest('[data-preview-slip]');
            if (!tombol) return;

            const nomor = tombol.dataset.previewSlip;

            window.location.href =
                `/pembukuan/slip-gaji/${encodeURIComponent(nomor)}/preview`;
        });

        renderTabel();
        updateRingkasan();
    }

    // ==================================================
    // HALAMAN BUAT SLIP GAJI
    // ==================================================

    function halamanBuat() {
        const periode = ambilPeriode();
        const form = halaman.querySelector('#formInputSlip');

        halaman.querySelector('#labelPeriode').textContent =
            `Periode ${formatPeriode(periode.bulan, periode.tahun)}`;

        halaman.querySelector('#periodePenggajian').value =
            formatPeriode(periode.bulan, periode.tahun);

        halaman.querySelector('#tanggalPembayaran').value = tanggalLokal();

        function hitung() {
            const nilai = id => angka(halaman.querySelector(`#${id}`).value);

            const bruto =
                nilai('gajiPokok') +
                nilai('tunjangan') +
                nilai('lembur') +
                nilai('bonus');

            const potongan =
                nilai('pph21') +
                nilai('potonganLain');

            const bersih = bruto - potongan;

            halaman.querySelector('#totalBruto').textContent = rupiah(bruto);
            halaman.querySelector('#totalPotongan').textContent = rupiah(potongan);
            halaman.querySelector('#totalBersih').textContent = rupiah(bersih);

            return { bruto, potongan, bersih };
        }

        form.querySelectorAll('input[type="number"]').forEach(input => {
            input.addEventListener('input', hitung);
        });

        function kembali() {
            window.location.href = halaman.dataset.indexUrl;
        }

        halaman.querySelector('#btnKembaliDaftar').addEventListener('click', kembali);
        halaman.querySelector('#btnBatalInput').addEventListener('click', kembali);

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (!form.reportValidity()) return;

            const hasil = hitung();

            if (hasil.potongan > hasil.bruto) {
                alert('Total potongan tidak boleh melebihi gaji bruto.');
                return;
            }

            const ambil = id => halaman.querySelector(`#${id}`).value;

            const slip = {
                nomor: buatNomorSlip(periode.bulan, periode.tahun),
                tanggal: ambil('tanggalPembayaran'),
                nama: ambil('namaKaryawan').trim(),
                jabatan: ambil('jabatanKaryawan').trim(),

                bulan: String(periode.bulan),
                tahun: String(periode.tahun),

                pokok: angka(ambil('gajiPokok')),
                tunjangan: angka(ambil('tunjangan')),
                lembur: angka(ambil('lembur')),
                bonus: angka(ambil('bonus')),

                bruto: hasil.bruto,

                pph: angka(ambil('pph21')),
                potonganLain: angka(ambil('potonganLain')),

                potongan: hasil.potongan,
                bersih: hasil.bersih,

                status: ambil('statusPembayaran')
            };

            const data = bacaData();
            data.push(slip);
            simpanData(data);

            window.location.href =
                `${halaman.dataset.previewBase}/${encodeURIComponent(slip.nomor)}/preview`;
        });

        hitung();
    }

    // ==================================================
    // HALAMAN PREVIEW SLIP GAJI
    // ==================================================

    function halamanPreview() {
        const nomor = halaman.dataset.slipNomor;
        const data = bacaData();

        const slip = data.find(item => item.nomor === nomor);
        const konten = halaman.querySelector('#kontenPreviewSlip');

        if (!slip) {
            konten.innerHTML = `
                <div style="text-align:center;padding:40px;">
                    <h3>Data Slip Gaji Tidak Ditemukan</h3>
                    <p>Data simulasi mungkin sudah hilang karena sesi browser berakhir.</p>
                </div>
            `;

            halaman.querySelector('#btnCetakPreview').disabled = true;

            halaman.querySelector('#btnKembaliDaftar').addEventListener('click', function () {
                window.location.href = halaman.dataset.indexUrl;
            });

            return;
        }

        konten.innerHTML = `
            <div class="slip-preview-kop">
                <h2>KANTOR NOTARIS & PPAT</h2>
                <h3>NAMA NOTARIS</h3>
                <p>NOTARIS DAN PEJABAT PEMBUAT AKTA TANAH</p>
                <p>Alamat Kantor: Alamat Kantor Notaris & PPAT</p>
                <p>Telepon: Nomor Telepon Kantor | Email: Email Kantor</p>
            </div>

            <div class="slip-preview-title">
                <h3>SLIP GAJI KARYAWAN</h3>
                <div>Periode ${formatPeriode(slip.bulan, slip.tahun)}</div>
            </div>

            <table class="slip-preview-identitas">
                <tr>
                    <td>Nomor Slip</td>
                    <td>: <strong>${escapeHtml(slip.nomor)}</strong></td>
                </tr>
                <tr>
                    <td>Nama Karyawan</td>
                    <td>: ${escapeHtml(slip.nama)}</td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>: ${escapeHtml(slip.jabatan)}</td>
                </tr>
                <tr>
                    <td>Tanggal Pembayaran</td>
                    <td>: ${formatTanggal(slip.tanggal)}</td>
                </tr>
            </table>

            <table class="slip-preview-table">
                <thead>
                    <tr>
                        <th>Uraian Penghasilan dan Potongan</th>
                        <th class="nominal">Jumlah (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Gaji Pokok</td><td class="nominal">${rupiah(slip.pokok)}</td></tr>
                    <tr><td>Tunjangan</td><td class="nominal">${rupiah(slip.tunjangan)}</td></tr>
                    <tr><td>Uang Lembur</td><td class="nominal">${rupiah(slip.lembur)}</td></tr>
                    <tr><td>Bonus / Insentif</td><td class="nominal">${rupiah(slip.bonus)}</td></tr>
                    <tr class="total-row"><td>Total Gaji Bruto</td><td class="nominal">${rupiah(slip.bruto)}</td></tr>
                    <tr><td>PPh 21</td><td class="nominal">${rupiah(slip.pph)}</td></tr>
                    <tr><td>Potongan Lainnya</td><td class="nominal">${rupiah(slip.potonganLain)}</td></tr>
                    <tr class="total-row"><td>Total Potongan</td><td class="nominal">${rupiah(slip.potongan)}</td></tr>
                    <tr class="net-row"><td>GAJI BERSIH DITERIMA</td><td class="nominal">${rupiah(slip.bersih)}</td></tr>
                </tbody>
            </table>

            <p style="font-size:12px;margin-top:15px;">
                Status Pembayaran: <strong>${escapeHtml(slip.status)}</strong>
            </p>

            <div class="slip-preview-signature">
                <div>
                    <strong>Penerima Gaji,</strong>
                    <div class="slip-sign-space"></div>
                    <div class="slip-sign-name">${escapeHtml(slip.nama)}</div>
                </div>
                <div>
                    <strong>Notaris & PPAT,</strong>
                    <div class="slip-sign-space"></div>
                    <div class="slip-sign-name">NAMA NOTARIS</div>
                </div>
            </div>

            <div class="slip-preview-note">
                Dokumen rincian penggajian karyawan Kantor Notaris & PPAT.
            </div>
        `;

        halaman.querySelector('#btnKembaliDaftar').addEventListener('click', function () {
            window.location.href = halaman.dataset.indexUrl;
        });

        halaman.querySelector('#btnCetakPreview').addEventListener('click', function () {
            window.print();
        });
    }

    // ==================================================
    // JALANKAN SESUAI HALAMAN
    // ==================================================

    if (jenisHalaman === 'index') {
        halamanDaftar();
    }

    if (jenisHalaman === 'create') {
        halamanBuat();
    }

    if (jenisHalaman === 'preview') {
        halamanPreview();
    }

    console.log(`Slip Gaji aktif - halaman ${jenisHalaman} - mode simulasi browser.`);
});
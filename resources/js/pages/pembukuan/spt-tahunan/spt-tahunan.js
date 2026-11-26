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

    const panel = Array.from(halaman.querySelectorAll(':scope > .akun-panel'));

    if (panel.length < 7) {
        console.warn('Struktur halaman SPT Tahunan belum lengkap.');
        return;
    }

    const [
        panelPengaturan,
        panelMetode,
        panelPenghasilan,
        panelNeto,
        panelPajak,
        panelKredit,
        panelStatus
    ] = panel;

    const selectPengaturan = panelPengaturan.querySelectorAll('select');
    const inputIdentitas = panelPengaturan.querySelectorAll('input');
    const selectMetode = panelMetode.querySelectorAll('select');
    const inputMetode = panelMetode.querySelectorAll('input');

    const tabelPenghasilan = panelPenghasilan.querySelector('tbody');
    const tabelNeto = panelNeto.querySelector('tbody');
    const tabelPajak = panelPajak.querySelector('tbody');
    const tabelKredit = panelKredit.querySelector('tbody');
    const tabelStatus = panelStatus.querySelector('tbody');
    const cards = halaman.querySelectorAll('.akun-summary-card');

    if (
        selectPengaturan.length < 2 || inputIdentitas.length < 2 ||
        selectMetode.length < 2 || inputMetode.length < 2 ||
        !tabelPenghasilan || !tabelNeto || !tabelPajak ||
        !tabelKredit || !tabelStatus
    ) {
        console.warn('Elemen SPT Tahunan belum sesuai dengan struktur Blade.');
        return;
    }

    const tahunPajak = selectPengaturan[0];
    const statusPTKP = selectPengaturan[1];
    const namaWP = inputIdentitas[0];
    const npwpWP = inputIdentitas[1];

    const metodePenghitungan = selectMetode[0];
    const statusNPPN = selectMetode[1];
    const inputPeredaranBruto = inputMetode[0];
    const inputNorma = inputMetode[1];

    const STORAGE_KEY = 'enotarius_spt_tahunan_simulasi';

    // ==================================================
    // STYLE: ACCORDION DAN INPUT
    // ==================================================

    const style = document.createElement('style');

    style.textContent = `
        .pembukuan-akun .spt-accordion-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
            cursor:pointer;
            user-select:none;
            padding:2px 0;
        }

        .pembukuan-akun .spt-accordion-header:hover h3 {
            color:#4f46e5;
        }

        .pembukuan-akun .spt-accordion-icon {
            width:30px;
            height:30px;
            min-width:30px;
            display:flex;
            align-items:center;
            justify-content:center;
            border-radius:7px;
            background:#f1f5f9;
            color:#475569;
            font-size:17px;
            font-weight:700;
            transition:transform .2s ease, background .2s ease;
        }

        .pembukuan-akun .spt-accordion-header[aria-expanded="true"]
        .spt-accordion-icon {
            transform:rotate(180deg);
            background:#eef2ff;
            color:#4f46e5;
        }

        .pembukuan-akun .spt-accordion-content {
            display:none;
            padding-top:20px;
        }

        .pembukuan-akun .spt-accordion-content.is-open {
            display:block;
        }

        .pembukuan-akun .akun-panel {
            margin-bottom:18px;
        }

        .pembukuan-akun .spt-accordion-header:focus-visible {
            outline:2px solid #6366f1;
            outline-offset:5px;
            border-radius:5px;
        }

        .pembukuan-akun .spt-input-nominal {
            width:100%;
            min-width:110px;
            max-width:190px;
            padding:8px 10px;
            border:1px solid #cbd5e1;
            border-radius:6px;
            text-align:right;
            font:inherit;
            box-sizing:border-box;
        }

        @media print {
            .pembukuan-akun .spt-accordion-content {
                display:block !important;
            }

            .pembukuan-akun .spt-accordion-icon {
                display:none !important;
            }
        }
    `;

    document.head.appendChild(style);

    // ==================================================
    // ACCORDION / BUKA TUTUP BAGIAN SPT
    // ==================================================

    function aktifkanAccordion() {
        panel.forEach((item, index) => {
            const header = item.querySelector('.akun-panel-header');

            if (!header || header.dataset.accordionReady === 'true') return;

            header.dataset.accordionReady = 'true';
            header.classList.add('spt-accordion-header');

            header.setAttribute('role', 'button');
            header.setAttribute('tabindex', '0');

            const content = document.createElement('div');
            content.className = 'spt-accordion-content';

            while (header.nextSibling) {
                content.appendChild(header.nextSibling);
            }

            item.appendChild(content);

            const icon = document.createElement('span');
            icon.className = 'spt-accordion-icon';
            icon.setAttribute('aria-hidden', 'true');
            icon.innerHTML = '&#8964;';

            header.appendChild(icon);

            // Bagian pertama terbuka secara otomatis.
            const terbuka = index === 0;

            content.classList.toggle('is-open', terbuka);
            header.setAttribute('aria-expanded', String(terbuka));

            function toggle() {
                const sedangTerbuka = content.classList.contains('is-open');

                content.classList.toggle('is-open', !sedangTerbuka);

                header.setAttribute(
                    'aria-expanded',
                    String(!sedangTerbuka)
                );
            }

            header.addEventListener('click', toggle);

            header.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    toggle();
                }
            });
        });
    }

    // ==================================================
    // HELPER
    // ==================================================

    function angka(nilai) {
        const hasil = Number(
            String(nilai ?? '').replace(/[^\d.-]/g, '')
        );

        return Number.isFinite(hasil) ? Math.max(0, hasil) : 0;
    }

    function rupiah(nilai) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(Math.round(Number(nilai) || 0));
    }

    function formatAngka(nilai) {
        return new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0
        }).format(Math.round(Number(nilai) || 0));
    }

    function isiPilihan(select, pilihan, placeholder) {
        select.innerHTML = `<option value="">${placeholder}</option>`;

        pilihan.forEach(item => {
            select.add(new Option(item.label, item.value));
        });
    }

    function buatInput(nilai = 0) {
        const input = document.createElement('input');

        input.type = 'number';
        input.value = nilai;
        input.min = '0';
        input.step = '1';
        input.className = 'spt-input-nominal';

        return input;
    }

    // ==================================================
    // AKTIFKAN FORM DAN PILIHAN TAHUN
    // ==================================================

    halaman.querySelectorAll('input, select, button').forEach(el => {
        el.disabled = false;
    });

    const tahunSekarang = new Date().getFullYear();

    tahunPajak.innerHTML = '<option value="">Pilih Tahun Pajak</option>';

    for (
        let tahun = tahunSekarang;
        tahun >= tahunSekarang - 10;
        tahun--
    ) {
        tahunPajak.add(new Option(tahun, tahun));
    }

    tahunPajak.value = String(tahunSekarang - 1);

    isiPilihan(statusPTKP, [
        { value: 'TK/0', label: 'TK/0 - Tidak Kawin, 0 Tanggungan' },
        { value: 'TK/1', label: 'TK/1 - Tidak Kawin, 1 Tanggungan' },
        { value: 'TK/2', label: 'TK/2 - Tidak Kawin, 2 Tanggungan' },
        { value: 'TK/3', label: 'TK/3 - Tidak Kawin, 3 Tanggungan' },
        { value: 'K/0', label: 'K/0 - Kawin, 0 Tanggungan' },
        { value: 'K/1', label: 'K/1 - Kawin, 1 Tanggungan' },
        { value: 'K/2', label: 'K/2 - Kawin, 2 Tanggungan' },
        { value: 'K/3', label: 'K/3 - Kawin, 3 Tanggungan' },
        { value: 'K/I/0', label: 'K/I/0 - Penghasilan Suami Istri Digabung, 0 Tanggungan' },
        { value: 'K/I/1', label: 'K/I/1 - Penghasilan Suami Istri Digabung, 1 Tanggungan' },
        { value: 'K/I/2', label: 'K/I/2 - Penghasilan Suami Istri Digabung, 2 Tanggungan' },
        { value: 'K/I/3', label: 'K/I/3 - Penghasilan Suami Istri Digabung, 3 Tanggungan' }
    ], 'Pilih Status PTKP');

    isiPilihan(metodePenghitungan, [
        {
            value: 'NPPN',
            label: 'NPPN (Norma Penghitungan Penghasilan Neto)'
        },
        {
            value: 'PEMBUKUAN',
            label: 'Pembukuan'
        }
    ], 'Pilih Metode');

    isiPilihan(statusNPPN, [
        {
            value: 'SUDAH',
            label: 'Sudah Memberitahukan kepada DJP'
        },
        {
            value: 'BELUM',
            label: 'Belum Memberitahukan kepada DJP'
        },
        {
            value: 'TIDAK',
            label: 'Tidak Menggunakan NPPN'
        }
    ], 'Pilih Status');

    inputPeredaranBruto.type = 'number';
    inputPeredaranBruto.min = '0';
    inputPeredaranBruto.step = '1';

    inputNorma.type = 'number';
    inputNorma.min = '0';
    inputNorma.step = '0.01';

    const labelMetode =
        panelMetode.querySelectorAll('.akun-form-group label')[3];

    function aturMetode() {
        if (metodePenghitungan.value === 'NPPN') {
            labelMetode.textContent = 'Persentase Norma (%)';
            inputNorma.placeholder = 'Masukkan persentase norma';
            inputNorma.max = '100';
            inputNorma.step = '0.01';

            statusNPPN.disabled = false;

        } else if (metodePenghitungan.value === 'PEMBUKUAN') {
            labelMetode.textContent =
                'Biaya Usaha / Biaya yang Dapat Dikurangkan (Rp)';

            inputNorma.placeholder = 'Masukkan jumlah biaya usaha';
            inputNorma.removeAttribute('max');
            inputNorma.step = '1';

            statusNPPN.value = 'TIDAK';
            statusNPPN.disabled = true;

        } else {
            labelMetode.textContent = 'Persentase Norma / Biaya Usaha';
            statusNPPN.disabled = false;
        }
    }

    // ==================================================
    // INPUT PENGHASILAN
    // ==================================================

    const inputPenghasilan = [];

    Array.from(tabelPenghasilan.querySelectorAll('tr')).forEach(row => {
        const cells = row.querySelectorAll('td');

        if (cells.length < 4) return;

        const input = buatInput(0);

        cells[3].replaceChildren(input);

        inputPenghasilan.push(input);
    });

    // ==================================================
    // INPUT KREDIT PAJAK
    // ==================================================

    const inputKredit = [];

    Array.from(tabelKredit.querySelectorAll('tr')).forEach(row => {
        const cells = row.querySelectorAll('td');

        if (cells.length < 4) return;

        const input = buatInput(0);

        cells[3].replaceChildren(input);

        inputKredit.push(input);
    });

    // ==================================================
    // PERHITUNGAN PTKP
    // ==================================================

    function hitungPTKP(status) {
        const dasar = 54000000;
        const tambahanKawin = 4500000;
        const tambahanTanggungan = 4500000;
        const tambahanIstriDigabung = 54000000;

        if (!status) return 0;

        const gabungan = status.startsWith('K/I/');
        const kawin = status.startsWith('K/');
        const tanggungan = Number(status.split('/').pop()) || 0;

        let total = dasar;

        if (kawin || gabungan) {
            total += tambahanKawin;
        }

        total += Math.min(tanggungan, 3) * tambahanTanggungan;

        if (gabungan) {
            total += tambahanIstriDigabung;
        }

        return total;
    }

    // ==================================================
    // TARIF PROGRESIF PPH ORANG PRIBADI
    // ==================================================

    function hitungPPh(pkp) {
        const lapisan = [
            { batas: 60000000, tarif: 0.05 },
            { batas: 250000000, tarif: 0.15 },
            { batas: 500000000, tarif: 0.25 },
            { batas: 5000000000, tarif: 0.30 },
            { batas: Infinity, tarif: 0.35 }
        ];

        let sisa = Math.max(0, pkp);
        let batasSebelumnya = 0;
        let total = 0;

        const rincian = [];

        lapisan.forEach(item => {
            const kapasitas = item.batas - batasSebelumnya;
            const bagian = Math.min(sisa, kapasitas);
            const pajak = bagian * item.tarif;

            rincian.push({
                bagian,
                tarif: item.tarif,
                pajak
            });

            total += pajak;
            sisa -= bagian;
            batasSebelumnya = item.batas;
        });

        return {
            total,
            rincian
        };
    }

    // ==================================================
    // UPDATE TABEL PENGHASILAN NETO
    // ==================================================

    function updateTabelNeto(data) {
        const rows = tabelNeto.querySelectorAll('tr');

        if (rows[0]) {
            rows[0].lastElementChild.textContent = rupiah(data.bruto);
        }

        if (rows[1]) {
            rows[1].lastElementChild.textContent =
                data.metode === 'NPPN'
                    ? `${formatAngka(data.persentase)}%`
                    : rupiah(data.biaya);
        }

        if (rows[2]) {
            rows[2].lastElementChild.textContent = rupiah(data.netto);
        }

        if (rows[3]) {
            rows[3].lastElementChild.textContent = rupiah(data.ptkp);
        }

        const footer =
            panelNeto.querySelector('tfoot tr th:last-child');

        if (footer) {
            footer.textContent = rupiah(data.pkp);
        }
    }

    // ==================================================
    // UPDATE TABEL PAJAK PROGRESIF
    // ==================================================

    function updateTabelPajak(data) {
        const rows = tabelPajak.querySelectorAll('tr');

        data.pajak.rincian.forEach((item, index) => {
            if (!rows[index]) return;

            const cells = rows[index].querySelectorAll('td');

            if (cells[2]) {
                cells[2].textContent = rupiah(item.pajak);
            }
        });

        const footer =
            panelPajak.querySelector('tfoot tr th:last-child');

        if (footer) {
            footer.textContent = rupiah(data.pajak.total);
        }
    }

    // ==================================================
    // UPDATE STATUS SPT
    // ==================================================

    function updateTabelStatus(data) {
        const rows = tabelStatus.querySelectorAll('tr');

        if (rows[0]) {
            rows[0].lastElementChild.textContent = rupiah(data.pajak.total);
        }

        if (rows[1]) {
            rows[1].lastElementChild.textContent = rupiah(data.totalKredit);
        }

        const selisih = data.pajak.total - data.totalKredit;

        const footer =
            panelStatus.querySelector('tfoot tr th:last-child');

        if (footer) {
            footer.textContent = rupiah(Math.abs(selisih));
        }

        const label =
            panelStatus.querySelector('tfoot tr th:first-child');

        if (label) {
            label.textContent = selisih > 0
                ? 'PAJAK KURANG BAYAR'
                : selisih < 0
                    ? 'PAJAK LEBIH BAYAR'
                    : 'PAJAK NIHIL';
        }

        const note = panelStatus.querySelector('.akun-table-note');

        if (note) {
            const status = selisih > 0
                ? 'KURANG BAYAR'
                : selisih < 0
                    ? 'LEBIH BAYAR'
                    : 'NIHIL';

            note.innerHTML = `
                <span>Status SPT: <strong>${status}</strong></span>
                <span>Perhitungan simulasi — belum terhubung ke database.</span>
            `;
        }
    }

    // ==================================================
    // UPDATE RINGKASAN
    // ==================================================

    function updateRingkasan(data) {
        const values = [
            data.bruto,
            data.netto,
            data.pkp,
            data.pajak.total
        ];

        values.forEach((value, index) => {
            const strong = cards[index]?.querySelector('strong');

            if (strong) {
                strong.textContent = rupiah(value);
            }
        });
    }

    // ==================================================
    // HITUNG SELURUH SPT
    // ==================================================

    function hitungSPT() {
        const bruto = inputPenghasilan.reduce(
            (total, input) => total + angka(input.value),
            0
        );

        const totalKredit = inputKredit.reduce(
            (total, input) => total + angka(input.value),
            0
        );

        const metode = metodePenghitungan.value;
        const nilaiMetode = angka(inputNorma.value);

        let netto = 0;
        let persentase = 0;
        let biaya = 0;

        if (metode === 'NPPN') {
            persentase = Math.min(100, nilaiMetode);
            netto = bruto * persentase / 100;

        } else if (metode === 'PEMBUKUAN') {
            biaya = Math.min(bruto, nilaiMetode);
            netto = bruto - biaya;
        }

        const ptkp = hitungPTKP(statusPTKP.value);

        // PKP dibulatkan ke bawah dalam ribuan rupiah.
        const pkp = Math.max(
            0,
            Math.floor((netto - ptkp) / 1000) * 1000
        );

        const pajak = hitungPPh(pkp);

        const data = {
            bruto,
            netto,
            ptkp,
            pkp,
            pajak,
            totalKredit,
            metode,
            persentase,
            biaya
        };

        updateRingkasan(data);
        updateTabelNeto(data);
        updateTabelPajak(data);
        updateTabelStatus(data);

        return data;
    }

    // ==================================================
    // SIMPAN SIMULASI
    // ==================================================

    function simpanSimulasi() {
        const data = {
            tahunPajak: tahunPajak.value,
            namaWP: namaWP.value,
            npwp: npwpWP.value,
            statusPTKP: statusPTKP.value,
            metode: metodePenghitungan.value,
            statusNPPN: statusNPPN.value,
            peredaranBruto: inputPeredaranBruto.value,
            normaAtauBiaya: inputNorma.value,
            penghasilan: inputPenghasilan.map(input => input.value),
            kredit: inputKredit.map(input => input.value)
        };

        try {
            sessionStorage.setItem(
                STORAGE_KEY,
                JSON.stringify(data)
            );
        } catch (error) {
            console.warn('Simulasi SPT tidak dapat disimpan.', error);
        }
    }

    // ==================================================
    // MUAT SIMULASI
    // ==================================================

    function muatSimulasi() {
        try {
            const data = JSON.parse(
                sessionStorage.getItem(STORAGE_KEY) || 'null'
            );

            if (!data) return;

            if (data.tahunPajak) tahunPajak.value = data.tahunPajak;
            if (data.namaWP) namaWP.value = data.namaWP;
            if (data.npwp) npwpWP.value = data.npwp;
            if (data.statusPTKP) statusPTKP.value = data.statusPTKP;
            if (data.metode) metodePenghitungan.value = data.metode;
            if (data.statusNPPN) statusNPPN.value = data.statusNPPN;

            inputPeredaranBruto.value = data.peredaranBruto ?? '';
            inputNorma.value = data.normaAtauBiaya ?? '';

            (data.penghasilan || []).forEach((value, index) => {
                if (inputPenghasilan[index]) {
                    inputPenghasilan[index].value = value;
                }
            });

            (data.kredit || []).forEach((value, index) => {
                if (inputKredit[index]) {
                    inputKredit[index].value = value;
                }
            });

        } catch (error) {
            console.warn('Data simulasi SPT tidak dapat dibaca.', error);
        }
    }

    // ==================================================
    // TOMBOL AKSI
    // ==================================================

    const tombolAksi = document.createElement('div');

    tombolAksi.style.cssText = `
        display:flex;
        justify-content:flex-end;
        flex-wrap:wrap;
        gap:10px;
        margin-top:20px;
    `;

    tombolAksi.innerHTML = `
        <button type="button" class="btn-tambah-akun" id="btnHitungSPT">
            Hitung SPT Tahunan
        </button>

        <button type="button" class="btn-tambah-akun" id="btnSimpanSPT">
            Simpan Simulasi
        </button>

        <button type="button" class="btn-tambah-akun" id="btnCetakSPT">
            Cetak Ringkasan
        </button>
    `;

    panelStatus.appendChild(tombolAksi);

    halaman.querySelector('#btnHitungSPT').addEventListener('click', function () {
        const data = hitungSPT();

        if (
            !tahunPajak.value ||
            !namaWP.value.trim() ||
            !npwpWP.value.trim() ||
            !statusPTKP.value ||
            !metodePenghitungan.value
        ) {
            alert(
                'Lengkapi tahun pajak, nama wajib pajak, NPWP/NIK, status PTKP, dan metode penghitungan.'
            );
            return;
        }

        if (data.metode === 'NPPN') {
            if (!inputNorma.value || !statusNPPN.value) {
                alert(
                    'Lengkapi persentase norma dan status penggunaan NPPN.'
                );
                return;
            }

            if (statusNPPN.value !== 'SUDAH') {
                alert(
                    'Pastikan persyaratan pemberitahuan penggunaan NPPN kepada DJP telah dipenuhi.'
                );
                return;
            }
        }

        simpanSimulasi();

        alert('Penghitungan simulasi SPT Tahunan berhasil diperbarui.');
    });

    halaman.querySelector('#btnSimpanSPT').addEventListener('click', function () {
        simpanSimulasi();

        alert('Data simulasi SPT Tahunan tersimpan pada sesi browser ini.');
    });

    halaman.querySelector('#btnCetakSPT').addEventListener('click', function () {
        hitungSPT();
        window.print();
    });

    // ==================================================
    // EVENT INPUT
    // ==================================================

    halaman.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('input', function () {
            hitungSPT();
            simpanSimulasi();
        });

        input.addEventListener('change', function () {
            if (input === metodePenghitungan) {
                aturMetode();
            }

            hitungSPT();
            simpanSimulasi();
        });
    });

    // ==================================================
    // INISIALISASI
    // ==================================================

    muatSimulasi();
    aturMetode();
    aktifkanAccordion();
    hitungSPT();

    console.log('SPT Tahunan aktif - accordion - mode simulasi browser.');
});

// ========================================
// MASTER AKUN ASET - MODE SIMULASI
// ========================================

(() => {
    const page = document.querySelector('.pembukuan-akun');

    if (!page || !page.querySelector('[data-akun-row]')) return;

    const tableBody = page.querySelector('.akun-table tbody');
    const searchInput = page.querySelector('#cariAkunAset');
    const groupFilter = page.querySelector('#filterKelompokAset');
    const normalFilter = page.querySelector('#filterSaldoAset');
    const form = page.querySelector('#formTambahAkunAset');
    const groupInput = page.querySelector('#kelompokAkunAset');
    const normalInput = page.querySelector('#saldoNormalAset');

    const summary = {
        total: page.querySelector('[data-akun-total]'),
        lancar: page.querySelector('[data-akun-lancar]'),
        tetap: page.querySelector('[data-akun-tetap]'),
        kontra: page.querySelector('[data-akun-kontra]')
    };

    const getRows = () => [
        ...tableBody.querySelectorAll('[data-akun-row]')
    ];

    // ========================================
    // RINGKASAN AKUN
    // ========================================

    function updateSummary() {
        const all = getRows();

        if (summary.total) {
            summary.total.textContent = all.length;
        }

        if (summary.lancar) {
            summary.lancar.textContent =
                all.filter(row => row.dataset.kelompok === 'Aset Lancar').length;
        }

        if (summary.tetap) {
            summary.tetap.textContent =
                all.filter(row => row.dataset.kelompok === 'Aset Tetap').length;
        }

        if (summary.kontra) {
            summary.kontra.textContent =
                all.filter(row => row.dataset.kelompok === 'Kontra-Aset').length;
        }
    }

    // ========================================
    // PENCARIAN DAN FILTER
    // ========================================

    function filterRows() {
        const query = (searchInput?.value || '')
            .trim()
            .toLocaleLowerCase('id-ID');

        const group = groupFilter?.value || '';
        const normal = normalFilter?.value || '';

        let visible = 0;

        getRows().forEach(row => {
            const searchable = (
                row.dataset.kode + ' ' + row.dataset.nama
            ).toLocaleLowerCase('id-ID');

            const matches =
                searchable.includes(query) &&
                (!group || row.dataset.kelompok === group) &&
                (!normal || row.dataset.saldoNormal === normal);

            row.hidden = !matches;

            if (matches) visible++;
        });

        let emptyRow = tableBody.querySelector('[data-akun-empty]');

        if (!visible && !emptyRow) {
            emptyRow = document.createElement('tr');
            emptyRow.dataset.akunEmpty = '';
            emptyRow.innerHTML = `
                <td colspan="7"
                    style="text-align:center;padding:24px;color:#64748b;">
                    Akun tidak ditemukan.
                </td>
            `;

            tableBody.appendChild(emptyRow);
        }

        if (visible && emptyRow) {
            emptyRow.remove();
        }
    }

    // ========================================
    // SALDO NORMAL
    // ========================================

    function updateNormalPreview() {
        if (!normalInput || !groupInput) return;

        normalInput.value =
            groupInput.value === 'Kontra-Aset'
                ? 'Kredit'
                : 'Debit';
    }

    // ========================================
    // KEAMANAN INPUT HTML
    // ========================================

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    // ========================================
    // TAMBAH AKUN SIMULASI
    // ========================================

    function addAccount(data) {
        const normal =
            data.kelompok === 'Kontra-Aset'
                ? 'Kredit'
                : 'Debit';

        const row = document.createElement('tr');

        row.dataset.akunRow = '';
        row.dataset.kode = data.kode;
        row.dataset.nama = data.nama;
        row.dataset.kelompok = data.kelompok;
        row.dataset.saldoNormal = normal;

        row.innerHTML = `
            <td></td>
            <td>${escapeHtml(data.kode)}</td>
            <td>${escapeHtml(data.nama)}</td>
            <td>${escapeHtml(data.kelompok)}</td>
            <td>${escapeHtml(data.keterangan || '-')}</td>
            <td>
                <span class="akun-saldo-normal">${normal}</span>
            </td>
            <td>
                <span class="akun-status">Simulasi</span>
            </td>
        `;

        tableBody.appendChild(row);

        getRows().forEach((item, index) => {
            const numberCell = item.querySelector('td');

            if (numberCell) {
                numberCell.textContent = index + 1;
            }
        });

        updateSummary();
        filterRows();
    }

    // ========================================
    // EVENT PENCARIAN DAN FILTER
    // ========================================

    searchInput?.addEventListener('input', filterRows);

    groupFilter?.addEventListener('change', filterRows);

    normalFilter?.addEventListener('change', filterRows);

    groupInput?.addEventListener('change', updateNormalPreview);

    // ========================================
    // EVENT FORM TAMBAH AKUN
    // ========================================

    form?.addEventListener('submit', event => {
        event.preventDefault();

        const formData = new FormData(form);

        const kode = String(formData.get('kode') || '').trim();
        const nama = String(formData.get('nama') || '').trim();
        const kelompok = String(formData.get('kelompok') || '').trim();

        if (!kode || !nama || !kelompok) {
            alert('Kode akun, nama akun, dan kelompok wajib diisi.');
            return;
        }

        const duplicate = getRows().some(row =>
            row.dataset.kode.toLowerCase() === kode.toLowerCase()
        );

        if (duplicate) {
            alert('Kode akun sudah digunakan. Gunakan kode berbeda.');
            return;
        }

        addAccount({
            kode,
            nama,
            kelompok,
            keterangan: String(
                formData.get('keterangan') || ''
            ).trim()
        });

        form.reset();

        updateNormalPreview();

        alert(
            'Akun berhasil ditambahkan dalam mode simulasi. ' +
            'Data belum tersimpan permanen.'
        );
    });

    form?.addEventListener('reset', () => {
        window.setTimeout(updateNormalPreview, 0);
    });

    // ========================================
    // INISIALISASI
    // ========================================

    updateSummary();
    updateNormalPreview();

})();

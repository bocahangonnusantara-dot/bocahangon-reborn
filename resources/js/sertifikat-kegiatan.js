
document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('sertifikat-kegiatan');
    if (!root) return;

    const get = id => document.getElementById(id);

    const fields = {
        nama: get('kegiatan_nama'),
        tanggal: get('kegiatan_tanggal'),
        penyelenggara: get('kegiatan_penyelenggara'),
        lokasi: get('kegiatan_lokasi'),
        province: get('kegiatan_province'),
        regency: get('kegiatan_regency'),
        jenis: get('kegiatan_jenis'),
        notaris: get('kegiatan_poin_notaris'),
        ppat: get('kegiatan_poin_ppat'),
        file: get('kegiatan_file')
    };

    const tbody = get('tabel-poin-kegiatan');
    const btnTambah = get('tambah-kegiatan');
    const btnBatal = get('batal-edit-kegiatan');
    const totalNotarisEl = get('total-poin-notaris');
    const totalPPATEl = get('total-poin-ppat');

    if (
        Object.values(fields).some(field => !field) ||
        !tbody || !btnTambah || !btnBatal ||
        !totalNotarisEl || !totalPPATEl
    ) {
        console.error('Elemen formulir Sertifikat Kegiatan belum lengkap.');
        return;
    }

    let kegiatan = [];
    let editIndex = null;
    let regencyController = null;
    let provinceController = null;

    // ==========================================
    // FORMAT ANGKA DAN TANGGAL
    // ==========================================

    const formatPoin = nilai =>
        Number(nilai).toLocaleString('id-ID', {
            maximumFractionDigits: 2
        });

    function formatTanggal(tanggal) {
        if (!tanggal) return '-';

        const bagian = tanggal.split('-');

        if (bagian.length !== 3) return tanggal;

        const [tahun, bulan, hari] = bagian;

        return `${hari}-${bulan}-${tahun}`;
    }

    // ==========================================
    // DROPDOWN WILAYAH
    // ==========================================

    async function loadWilayahOptions(
        url,
        select,
        placeholder,
        signal
    ) {
        select.replaceChildren(
            new Option('Memuat data...', '')
        );
        select.disabled = true;

        const response = await fetch(url, {
            headers: {
                Accept: 'application/json'
            },
            signal
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const data = await response.json();

        if (!Array.isArray(data)) {
            throw new Error('Format data wilayah tidak sesuai');
        }

        if (signal?.aborted) return;

        select.replaceChildren(
            new Option(placeholder, '')
        );

        data.forEach(item => {
            select.add(
                new Option(item.name, String(item.id))
            );
        });

        select.disabled = false;
    }

    function resetKegiatanRegency() {
        regencyController?.abort();
        regencyController = null;

        fields.regency.replaceChildren(
            new Option('Pilih Kabupaten/Kota', '')
        );

        fields.regency.disabled = true;
    }

    async function loadKegiatanRegencies(provinceId) {
        resetKegiatanRegency();

        if (!provinceId) return false;

        const controller = new AbortController();
        regencyController = controller;

        try {
            await loadWilayahOptions(
                `/wilayah/regencies/${encodeURIComponent(provinceId)}`,
                fields.regency,
                'Pilih Kabupaten/Kota',
                controller.signal
            );

            return !controller.signal.aborted;

        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error(
                    'Gagal memuat Kabupaten/Kota:',
                    error
                );

                if (regencyController === controller) {
                    fields.regency.replaceChildren(
                        new Option('Gagal memuat data', '')
                    );
                }
            }

            return false;
        } finally {
            if (regencyController === controller) {
                regencyController = null;
            }
        }
    }

    async function initKegiatanWilayah() {
        provinceController?.abort();

        const controller = new AbortController();
        provinceController = controller;

        try {
            await loadWilayahOptions(
                '/wilayah/provinces',
                fields.province,
                'Pilih Provinsi',
                controller.signal
            );
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error(
                    'Gagal memuat Provinsi:',
                    error
                );

                fields.province.replaceChildren(
                    new Option('Gagal memuat provinsi', '')
                );
            }
        }
    }

    fields.province.addEventListener('change', () => {
        loadKegiatanRegencies(fields.province.value);
    });

    resetKegiatanRegency();
    initKegiatanWilayah();

    // ==========================================
    // RESET FORMULIR
    // ==========================================

    function resetForm() {
        Object.values(fields).forEach(field => {
            if (field.type === 'file') {
                field.value = '';
            } else if (field.type === 'number') {
                field.value = '0';
            } else {
                field.value = '';
            }
        });

        resetKegiatanRegency();

        editIndex = null;

        btnTambah.textContent = '+ Tambah ke Tabel';
        btnBatal.classList.add('hidden');
    }

    // ==========================================
    // MEMBUAT SEL TABEL
    // ==========================================

    function buatCell(row, value, center = false) {
        const td = document.createElement('td');

        td.className = 'border p-3';

        if (center) {
            td.classList.add('text-center');
        }

        td.textContent = value ?? '';

        row.appendChild(td);

        return td;
    }

    // ==========================================
    // RENDER TABEL DAN TOTAL POIN
    // ==========================================

    function renderTabel() {
        tbody.replaceChildren();

        let totalNotaris = 0;
        let totalPPAT = 0;

        kegiatan.forEach((item, index) => {
            totalNotaris += item.notaris;
            totalPPAT += item.ppat;

            const tr = document.createElement('tr');

            buatCell(tr, index + 1, true);
            buatCell(tr, item.nama);
            buatCell(tr, formatTanggal(item.tanggal), true);
            buatCell(tr, item.penyelenggara);
            buatCell(tr, item.lokasi);
            buatCell(tr, item.kabupaten);
            buatCell(tr, formatPoin(item.notaris), true);
            buatCell(tr, formatPoin(item.ppat), true);

            const aksi = document.createElement('td');
            aksi.className =
                'border p-3 whitespace-nowrap text-center';

            const edit = document.createElement('button');
            edit.type = 'button';
            edit.textContent = 'Edit';
            edit.className = 'text-blue-700 mr-3';

            edit.addEventListener('click', () => {
                editKegiatan(index);
            });

            const hapus = document.createElement('button');
            hapus.type = 'button';
            hapus.textContent = 'Hapus';
            hapus.className = 'text-red-600';

            hapus.addEventListener('click', () => {
                if (!confirm('Hapus kegiatan ini?')) return;

                kegiatan.splice(index, 1);

                resetForm();
                renderTabel();
            });

            aksi.append(edit, hapus);
            tr.appendChild(aksi);
            tbody.appendChild(tr);
        });

        totalNotarisEl.textContent =
            formatPoin(totalNotaris);

        totalPPATEl.textContent =
            formatPoin(totalPPAT);
    }

    // ==========================================
    // EDIT KEGIATAN
    // ==========================================

    async function editKegiatan(index) {
        const item = kegiatan[index];
        if (!item) return;

        editIndex = index;

        fields.nama.value = item.nama;
        fields.tanggal.value = item.tanggal;
        fields.penyelenggara.value = item.penyelenggara;
        fields.lokasi.value = item.lokasi;
        fields.jenis.value = item.jenis;
        fields.notaris.value = item.notaris;
        fields.ppat.value = item.ppat;

        // File tidak dapat diisi otomatis oleh browser.
        fields.file.value = '';

        btnTambah.textContent = 'Simpan Perubahan';
        btnBatal.classList.remove('hidden');

        // Pulihkan pilihan provinsi.
        fields.province.value = item.provinceId || '';

        // Muat kabupaten/kota sesuai provinsi.
        const loaded = await loadKegiatanRegencies(
            fields.province.value
        );

        // Hindari mengubah pilihan jika pengguna sudah
        // membatalkan edit atau memilih kegiatan lain.
        if (editIndex !== index) return;

        if (loaded && fields.province.value === item.provinceId) {
            fields.regency.value = item.regencyId || '';
        }

        root.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    // ==========================================
    // TAMBAH / SIMPAN PERUBAHAN
    // ==========================================

    btnTambah.addEventListener('click', () => {
        const nama = fields.nama.value.trim();
        const tanggal = fields.tanggal.value;

        const poinNotaris = Number(fields.notaris.value);
        const poinPPAT = Number(fields.ppat.value);

        if (!nama || !tanggal) {
            alert('Nama dan tanggal kegiatan wajib diisi.');
            return;
        }

        if (
            !Number.isFinite(poinNotaris) ||
            !Number.isFinite(poinPPAT) ||
            poinNotaris < 0 ||
            poinPPAT < 0
        ) {
            alert('Poin harus berupa angka nol atau lebih.');
            return;
        }

        if (!fields.province.value) {
            alert('Silakan pilih Provinsi lokasi kegiatan.');
            fields.province.focus();
            return;
        }

        if (!fields.regency.value) {
            alert('Silakan pilih Kabupaten/Kota lokasi kegiatan.');
            fields.regency.focus();
            return;
        }

        const selectedRegency =
            fields.regency.selectedOptions[0];

        const item = {
            nama,
            tanggal,
            penyelenggara:
                fields.penyelenggara.value.trim(),
            lokasi:
                fields.lokasi.value.trim(),

            provinceId: fields.province.value,
            regencyId: fields.regency.value,

            kabupaten:
                selectedRegency?.textContent.trim() || '',

            jenis: fields.jenis.value,
            notaris: poinNotaris,
            ppat: poinPPAT,

            file: fields.file.files[0] ||
                (editIndex !== null
                    ? kegiatan[editIndex].file
                    : null)
        };

        if (editIndex === null) {
            kegiatan.push(item);
        } else {
            kegiatan[editIndex] = item;
        }

        resetForm();
        renderTabel();
    });

    // ==========================================
    // BATAL EDIT
    // ==========================================

    btnBatal.addEventListener('click', resetForm);

    // ==========================================
    // INISIALISASI TABEL
    // ==========================================

    renderTabel();
});

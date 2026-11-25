
document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    const form = document.getElementById('form-notaris-ppat');
    if (!form) return;

    const sections = [...document.querySelectorAll('.notaris-section')];
    const buttons = [...document.querySelectorAll('.btn-simpan-bagian')];

    const csrf = form.querySelector('input[name="_token"]')?.value
        || document.querySelector('meta[name="csrf-token"]')?.content;

    const profileElement = document.getElementById('notaris-profile-data');

    let profile = {};

    if (profileElement) {
        try {
            profile = JSON.parse(profileElement.textContent || '{}') || {};
        } catch (error) {
            console.error('Gagal membaca data profil:', error);
        }
    }

    // =====================================================
    // 1. KONFIGURASI FIELD PER BAGIAN
    // =====================================================

    const fieldGroups = {
        0: [
            'nama_lengkap',
            'gelar_depan',
            'gelar_belakang',
            'tempat_lahir',
            'tanggal_lahir',
            'nik',
            'npwp',
            'nomor_telepon',
            'email'
        ],

        1: [
            'rumah_province_id',
            'rumah_regency_id',
            'rumah_district_id',
            'rumah_village_id',
            'alamat_rumah',
            'rumah_rt',
            'rumah_rw',
            'rumah_kode_pos'
        ],

        2: [
            'kantor_province_id',
            'kantor_regency_id',
            'kantor_district_id',
            'kantor_village_id',
            'alamat_kantor',
            'kantor_rt',
            'kantor_rw',
            'kantor_kode_pos',
            'telepon_kantor',
            'email_kantor'
        ],

        3: [
            'notaris_nomor_sk',
            'notaris_tanggal_sk',
            'notaris_penerbit_sk',
            'notaris_province_id',
            'notaris_regency_id',
            'notaris_file_sk'
        ],

        // BAGIAN 5 - PERBAIKAN KONFIGURASI HILANG
        4: [
            'notaris_nomor_ba_sumpah',
            'notaris_tanggal_sumpah',
            'notaris_pejabat_sumpah',
            'notaris_tempat_sumpah',
            'notaris_file_ba_sumpah'
        ],

        5: [
            'notaris_mulai_jabatan',
            'notaris_akhir_jabatan',
            'notaris_status_jabatan',
            'notaris_ada_perpanjangan',
            'notaris_nomor_sk_perpanjangan',
            'notaris_tanggal_sk_perpanjangan',
            'notaris_penerbit_sk_perpanjangan',
            'notaris_akhir_perpanjangan',
            'notaris_file_sk_perpanjangan'
        ],

        6: [
            'notaris_memiliki_npak',
            'notaris_npak_nomor_sk',
            'notaris_npak_tanggal_sk',
            'notaris_npak_penerbit_sk',
            'notaris_npak_status',
            'notaris_npak_file_sk'
        ],

        7: [
            'ppat_status_pengangkatan',
            'ppat_nomor_sk',
            'ppat_tanggal_sk',
            'ppat_penerbit_sk',
            'ppat_province_id',
            'ppat_regency_id',
            'ppat_mulai_jabatan',
            'ppat_file_sk'
        ],

        8: [
            'ppat_status_sumpah',
            'ppat_nomor_ba_sumpah',
            'ppat_tanggal_sumpah',
            'ppat_pejabat_sumpah',
            'ppat_tempat_sumpah',
            'ppat_file_ba_sumpah'
        ]
    };

    // =====================================================
    // 2. ACCORDION
    // =====================================================

    document.getElementById('buka-semua')?.addEventListener('click', () => {
        sections.forEach(section => section.open = true);
    });

    document.getElementById('tutup-semua')?.addEventListener('click', () => {
        sections.forEach(section => section.open = false);
    });

    // =====================================================
    // 3. PEMULIHAN NILAI DARI DATABASE
    // =====================================================

    function formatDate(value) {
        if (!value) return '';

        const text = String(value);

        // Mendukung format YYYY-MM-DD dan ISO datetime.
        const match = text.match(/^(\d{4}-\d{2}-\d{2})/);

        return match ? match[1] : '';
    }

    function restoreField(field, value) {
        if (value === null || value === undefined) return;

        if (field.type === 'file') return;

        if (field.type === 'date') {
            field.value = formatDate(value);
            return;
        }

        if (field.type === 'checkbox') {
            field.checked = Array.isArray(value)
                ? value.map(String).includes(field.value)
                : String(value) === String(field.value);
            return;
        }

        if (field.type === 'radio') {
            field.checked = String(field.value) === String(value);
            return;
        }

        field.value = String(value);
    }

    function restoreProfile() {
        form.querySelectorAll('[name]').forEach(field => {
            if (!Object.prototype.hasOwnProperty.call(profile, field.name)) {
                return;
            }

            // Dropdown wilayah dinamis dipulihkan terpisah.
            if (field.classList.contains('wilayah-select')) {
                return;
            }

            restoreField(field, profile[field.name]);
        });
    }

    restoreProfile();

    // =====================================================
    // 4. TAMPIL / SEMBUNYIKAN FORMULIR BERSYARAT
    // =====================================================

    function setupConditional(selectId, containerId, showValue) {
        const select = document.getElementById(selectId);
        const container = document.getElementById(containerId);

        if (!select || !container) return;

        function update() {
            const visible = select.value === showValue;

            container.hidden = !visible;
            container.classList.toggle('hidden', !visible);

            container.querySelectorAll('input, select, textarea').forEach(field => {
                field.disabled = !visible;
            });
        }

        select.addEventListener('change', update);
        update();
    }

    setupConditional(
        'notaris_ada_perpanjangan',
        'notaris_form_perpanjangan',
        'ada'
    );

    setupConditional(
        'notaris_memiliki_npak',
        'notaris_form_npak',
        'ada'
    );

    setupConditional(
        'ppat_status_pengangkatan',
        'ppat_form_pengangkatan',
        'sudah'
    );

    setupConditional(
        'ppat_status_sumpah',
        'ppat_form_sumpah',
        'sudah'
    );

    // =====================================================
    // 5. DROPDOWN WILAYAH PPAT
    // =====================================================

    const ppatProvince = document.getElementById('ppat_province');
    const ppatRegency = document.getElementById('ppat_regency');

    async function fetchOptions(url) {
        const response = await fetch(url, {
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error(`Gagal memuat wilayah (HTTP ${response.status})`);
        }

        const data = await response.json();

        if (!Array.isArray(data)) {
            throw new Error('Format data wilayah tidak valid.');
        }

        return data;
    }

    function populateSelect(select, items, placeholder, selectedValue = '') {
        select.replaceChildren(new Option(placeholder, ''));

        items.forEach(item => {
            select.add(new Option(item.name, String(item.id)));
        });

        if (selectedValue !== null && selectedValue !== undefined) {
            select.value = String(selectedValue);
        }
    }

    if (ppatProvince && ppatRegency) {
        const savedProvince = profile.ppat_province_id;
        const savedRegency = profile.ppat_regency_id;

        let regencyRequest = 0;

        async function loadRegencies(provinceId, selectedRegency = '') {
            const requestId = ++regencyRequest;

            populateSelect(ppatRegency, [], 'Pilih Kabupaten/Kota');
            ppatRegency.disabled = true;

            if (!provinceId) return;

            try {
                const items = await fetchOptions(
                    `/wilayah/regencies/${encodeURIComponent(provinceId)}`
                );

                if (requestId !== regencyRequest) return;

                populateSelect(
                    ppatRegency,
                    items,
                    'Pilih Kabupaten/Kota',
                    selectedRegency
                );

                ppatRegency.disabled =
                    document.getElementById('ppat_status_pengangkatan')?.value
                    !== 'sudah';

            } catch (error) {
                console.error('Gagal memuat kabupaten/kota PPAT:', error);
            }
        }

        async function loadProvinces() {
            try {
                const items = await fetchOptions('/wilayah/provinces');

                populateSelect(
                    ppatProvince,
                    items,
                    'Pilih Provinsi',
                    savedProvince
                );

                const active = document.getElementById(
                    'ppat_status_pengangkatan'
                )?.value === 'sudah';

                ppatProvince.disabled = !active;

                if (savedProvince) {
                    await loadRegencies(savedProvince, savedRegency);
                }

            } catch (error) {
                console.error('Gagal memuat provinsi PPAT:', error);
            }
        }

        ppatProvince.addEventListener('change', () => {
            loadRegencies(ppatProvince.value);
        });

        document.getElementById('ppat_status_pengangkatan')
            ?.addEventListener('change', () => {
                const active = document.getElementById(
                    'ppat_status_pengangkatan'
                ).value === 'sudah';

                ppatProvince.disabled = !active;
                ppatRegency.disabled = !active || !ppatProvince.value;
            });

        loadProvinces();
    }

    
    // =====================================================
    // 6. SERTIFIKAT KEGIATAN - DATABASE
    // =====================================================

    const kegiatanTable = document.getElementById(
        'tabel-poin-kegiatan'
    );

    const kegiatanButton = document.getElementById(
        'tambah-kegiatan'
    );

    const batalEdit = document.getElementById(
        'batal-edit-kegiatan'
    );

    const kegiatanFields = {
        nama_kegiatan: 'kegiatan_nama',
        tanggal_kegiatan: 'kegiatan_tanggal',
        penyelenggara: 'kegiatan_penyelenggara',
        lokasi: 'kegiatan_lokasi',
        province_id: 'kegiatan_province',
        regency_id: 'kegiatan_regency',
        jenis_kegiatan: 'kegiatan_jenis',
        poin_notaris: 'kegiatan_poin_notaris',
        poin_ppat: 'kegiatan_poin_ppat',
        file_sertifikat: 'kegiatan_file'
    };

    if (kegiatanTable && kegiatanButton) {

        const baseUrl = '/input-data/notaris-ppat/sertifikat';

        let certificates = [];
        let editingId = null;

        const getField = id => document.getElementById(id);

        const getValue = id => getField(id)?.value ?? '';

        function escapeHtml(value) {
            return String(value ?? '').replace(
                /[&<>"']/g,
                char => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                })[char]
            );
        }

        async function apiRequest(url, options = {}) {
            const response = await fetch(url, {
                credentials: 'same-origin',
                ...options,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    ...(options.headers || {})
                }
            });

            const result = await response.json().catch(
                () => ({})
            );

            if (!response.ok || !result.success) {
                const message = result.errors
                    ? Object.values(result.errors)
                        .flat()
                        .join('\n')
                    : result.message ||
                        `HTTP ${response.status}`;

                throw new Error(message);
            }

            return result;
        }

        function renderCertificates() {
            kegiatanTable.innerHTML = '';

            let totalNotaris = 0;
            let totalPpat = 0;

            certificates.forEach((item, index) => {
                totalNotaris += Number(item.poin_notaris || 0);
                totalPpat += Number(item.poin_ppat || 0);

                const tr = document.createElement('tr');

                tr.innerHTML = `
                    <td class="border p-3 text-center">
                        ${index + 1}
                    </td>
                    <td class="border p-3">
                        ${escapeHtml(item.nama_kegiatan)}
                    </td>
                    <td class="border p-3 text-center">
                        ${escapeHtml(
    String(item.tanggal_kegiatan ?? '')
        .slice(0, 10)
        .split('-')
        .reverse()
        .join('-')
)}
                    </td>
                    <td class="border p-3">
                        ${escapeHtml(item.penyelenggara)}
                    </td>
                    <td class="border p-3">
                        ${escapeHtml(item.lokasi)}
                    </td>
                    <td class="border p-3">
                        
${escapeHtml(
    item.regency_name ?? 'Wilayah tidak ditemukan'


                        )}
                    </td>
                    <td class="border p-3 text-center">
                        ${Number(item.poin_notaris || 0)}
                    </td>
                    <td class="border p-3 text-center">
                        ${Number(item.poin_ppat || 0)}
                    </td>
                    <td class="border p-3 text-center">
                        <button type="button"
                            data-edit="${item.id}"
                            class="text-blue-600">
                            Edit
                        </button>
                        <button type="button"
                            data-delete="${item.id}"
                            class="ml-3 text-red-600">
                            Hapus
                        </button>
                    </td>
                `;

                kegiatanTable.appendChild(tr);
            });

            getField('total-poin-notaris').textContent =
                totalNotaris.toLocaleString('id-ID');

            getField('total-poin-ppat').textContent =
                totalPpat.toLocaleString('id-ID');
        }

        async function loadCertificates() {
            const result = await apiRequest(baseUrl);

            certificates = result.data || [];
            renderCertificates();
        }

        function resetKegiatan() {
            editingId = null;

            Object.values(kegiatanFields).forEach(id => {
                const field = getField(id);
                if (!field) return;

                if (field.type === 'file') {
                    field.value = '';
                } else if (field.type === 'number') {
                    field.value = '0';
                } else {
                    field.value = '';
                }
            });

            kegiatanButton.textContent = '+ Tambah ke Tabel';
            batalEdit?.classList.add('hidden');
        }

        async function editKegiatan(id) {
            const item = certificates.find(
                row => String(row.id) === String(id)
            );

            if (!item) return;

            editingId = item.id;

            for (const [key, idField] of Object.entries(
                kegiatanFields
            )) {
                const field = getField(idField);

                if (!field || field.type === 'file') continue;

                if (key === 'regency_id') continue;

                field.value = item[key] ?? '';
            }

            const province = getField('kegiatan_province');
            const regency = getField('kegiatan_regency');

            if (province && regency) {
                province.value = item.province_id ?? '';
                province.dispatchEvent(new Event('change'));

                const selectedRegency = String(
                    item.regency_id ?? ''
                );

                // Tunggu dropdown wilayah dinamis selesai.
                const observer = new MutationObserver(() => {
                    const exists = [...regency.options].some(
                        option => option.value === selectedRegency
                    );

                    if (exists) {
                        regency.value = selectedRegency;
                        observer.disconnect();
                    }
                });

                observer.observe(regency, { childList: true });

                if ([...regency.options].some(
                    option => option.value === selectedRegency
                )) {
                    regency.value = selectedRegency;
                    observer.disconnect();
                }

                setTimeout(() => observer.disconnect(), 10000);
            }

            kegiatanButton.textContent = 'Simpan Perubahan';
            batalEdit?.classList.remove('hidden');

            getField('sertifikat-kegiatan')?.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        kegiatanButton.addEventListener('click', async () => {
            if (kegiatanButton.disabled) return;

            const nama = getValue('kegiatan_nama');
            const tanggal = getValue('kegiatan_tanggal');

            if (!nama || !tanggal) {
                alert('Nama dan tanggal kegiatan wajib diisi.');
                return;
            }

            const data = new FormData();

            for (const [key, id] of Object.entries(
                kegiatanFields
            )) {
                const field = getField(id);
                if (!field) continue;

                if (field.type === 'file') {
                    if (field.files.length) {
                        data.append(key, field.files[0]);
                    }
                } else {
                    data.append(key, field.value);
                }
            }

            const isEdit = editingId !== null;

            if (isEdit) {
                data.append('_method', 'PUT');
            }

            const url = isEdit
                ? `${baseUrl}/${editingId}`
                : baseUrl;

            kegiatanButton.disabled = true;

            try {
                await apiRequest(url, {
                    method: 'POST',
                    body: data
                });

                await loadCertificates();
                resetKegiatan();

                alert(
                    isEdit
                        ? 'Sertifikat berhasil diperbarui.'
                        : 'Sertifikat berhasil disimpan.'
                );

            } catch (error) {
                console.error(error);
                alert(error.message);
            } finally {
                kegiatanButton.disabled = false;
            }
        });

                kegiatanTable.addEventListener('click', async event => {

            const editButton = event.target.closest('[data-edit]');

            if (editButton) {
                await editKegiatan(editButton.dataset.edit);
                return;
            }

            const deleteButton = event.target.closest('[data-delete]');

            if (!deleteButton) return;

            const id = deleteButton.dataset.delete;

            const item = certificates.find(
                row => String(row.id) === String(id)
            );

            const nama = item?.nama_kegiatan || 'sertifikat kegiatan ini';

            if (typeof window.confirmDelete !== 'function') {
                console.error('Fungsi konfirmasi hapus belum tersedia.');
                return;
            }

            const confirmed = await window.confirmDelete(nama);

            if (!confirmed) return;

            deleteButton.disabled = true;

            try {
                await apiRequest(
                    `${baseUrl}/${encodeURIComponent(id)}`,
                    { method: 'DELETE' }
                );

                await loadCertificates();

            } catch (error) {
                console.error('Gagal menghapus sertifikat:', error);
                alert(error.message);

            } finally {
                deleteButton.disabled = false;
            }
        });

        batalEdit?.addEventListener('click', resetKegiatan);

        loadCertificates().catch(error => {
            console.error('Gagal memuat sertifikat:', error);
        });

    }

    // =====================================================
    // 7. SIMPAN DATA PER BAGIAN
    // =====================================================


    // =====================================================
    // 7. SIMPAN DATA PER BAGIAN
    // =====================================================

    async function saveSection(button) {
        if (button.disabled) return;

        const bagian = String(button.dataset.bagian);
        const names = fieldGroups[bagian];

        const section = button.closest('.notaris-section');
        const status = section?.querySelector('[data-status-bagian]');

        if (!section || !names) {
            alert(`Konfigurasi bagian ${Number(bagian) + 1} belum tersedia.`);
            return;
        }

        if (!csrf) {
            alert('CSRF token tidak ditemukan. Muat ulang halaman.');
            return;
        }

        const payload = new FormData();
        payload.append('bagian', bagian);

        for (const name of names) {
            const fields = [
                ...section.querySelectorAll('[name]')
            ].filter(field => field.name === name && !field.disabled);

            for (const field of fields) {
                if (field.type === 'file') {
                    if (field.files?.length) {
                        payload.append(name, field.files[0]);
                    }
                } else if (field.type === 'checkbox' || field.type === 'radio') {
                    if (field.checked) {
                        payload.append(name, field.value);
                    }
                } else {
                    payload.append(name, field.value);
                }
            }
        }

        const originalText = button.textContent;

        button.disabled = true;
        button.textContent = 'Menyimpan...';

        if (status) {
            status.textContent = 'Menyimpan...';
            status.classList.remove('text-green-600', 'text-red-600');
        }

        try {
            const response = await fetch(
                '/input-data/notaris-ppat/simpan-bagian',
                {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    body: payload
                }
            );

            const result = await response.json().catch(() => ({}));

            if (!response.ok || !result.success) {
                const message = result.errors
                    ? Object.values(result.errors).flat().join('\n')
                    : result.message || `Gagal menyimpan (HTTP ${response.status}).`;

                throw new Error(message);
            }

            if (status) {
                status.textContent = '✓ Berhasil disimpan';
                status.classList.add('text-green-600');
            }

            // Perbarui profil lokal setelah penyimpanan berhasil.
            for (const [name, value] of payload.entries()) {
                if (name === 'bagian') continue;
                if (value instanceof File) continue;

                profile[name] = value;
            }

        } catch (error) {
            console.error(`Gagal menyimpan bagian ${bagian}:`, error);

            if (status) {
                status.textContent = 'Gagal menyimpan';
                status.classList.add('text-red-600');
            }

            alert(error.message || 'Terjadi kesalahan saat menyimpan.');

        } finally {
            button.disabled = false;
            button.textContent = originalText;
        }
    }

    buttons.forEach(button => {
        button.addEventListener('click', () => saveSection(button));
    });

    // =====================================================
    // 8. CEGAH SUBMIT FORM TANPA PARAMETER BAGIAN
    // =====================================================

    form.addEventListener('submit', event => {
        event.preventDefault();

        const message = document.getElementById('pesan-simpan-notaris');

        if (message) {
            message.classList.remove('hidden');
            message.textContent =
                'Gunakan tombol Simpan pada masing-masing bagian formulir.';
        }
    });

    
    // =====================================================
    // 9. NAVIGASI DROPDOWN NOTARIS & PPAT
    // =====================================================

    const sectionDropdown = document.getElementById(
        'notaris-pilih-bagian'
    );

    const activeTitle = document.getElementById(
        'notaris-active-title'
    );

    const prevButton = document.getElementById(
        'notaris-prev-section'
    );

    const nextButton = document.getElementById(
        'notaris-next-section'
    );

    let activeIndex = 0;

    function showDashboardSection(index) {
        if (!Number.isInteger(index) ||
            index < 0 ||
            index >= sections.length) {
            return;
        }

        activeIndex = index;

        // Tampilkan hanya bagian yang dipilih
        sections.forEach((section, i) => {
            const isActive = i === index;

            section.hidden = !isActive;
            section.open = isActive;
        });

        // Sinkronkan pilihan dropdown
        if (sectionDropdown) {
            sectionDropdown.value = String(index);
        }

        // Perbarui judul bagian aktif
        if (activeTitle && sectionDropdown) {
            const selectedOption =
                sectionDropdown.options[index];

            if (selectedOption) {
                activeTitle.textContent =
                    selectedOption.textContent
                        .trim()
                        .replace(/\s+/g, ' ');
            }
        }

        // Atur tombol sebelumnya
        if (prevButton) {
            prevButton.disabled = index === 0;
        }

        // Atur tombol selanjutnya
        if (nextButton) {
            nextButton.disabled =
                index === sections.length - 1;
        }
    }

    // Ketika pengguna memilih dropdown
    sectionDropdown?.addEventListener('change', () => {
        showDashboardSection(
            Number(sectionDropdown.value)
        );
    });

    // Tombol sebelumnya
    prevButton?.addEventListener('click', () => {
        showDashboardSection(activeIndex - 1);
    });

    // Tombol selanjutnya
    nextButton?.addEventListener('click', () => {
        showDashboardSection(activeIndex + 1);
    });

    // Tampilkan bagian pertama saat halaman dibuka
    if (sectionDropdown && sections.length) {
        showDashboardSection(0);
    }

});

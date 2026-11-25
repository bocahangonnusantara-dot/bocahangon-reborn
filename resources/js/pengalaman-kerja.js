
document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('pengalaman-kerja');
    if (!root) return;

    const get = id => document.getElementById(id);

    const fields = {
        jenis: get('pengalaman_jenis'),
        instansi: get('pengalaman_instansi'),
        jabatan: get('pengalaman_jabatan'),
        mulai: get('pengalaman_mulai'),
        selesai: get('pengalaman_selesai'),
        aktif: get('pengalaman_aktif'),
        province: get('pengalaman_province'),
        regency: get('pengalaman_regency'),
        uraian: get('pengalaman_uraian'),
        file: get('pengalaman_file')
    };

    const tbody = get('tabel-pengalaman-kerja');
    const tambah = get('tambah-pengalaman');
    const batal = get('batal-edit-pengalaman');

    const baseUrl = '/input-data/notaris-ppat/work-experiences';
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    let daftar = [];
    let editId = null;
    let busy = false;
    let regencyController = null;
    let regencyRequest = 0;

    function setBusy(value) {
        busy = value;
        tambah.disabled = value;
        batal.disabled = value;
        tambah.classList.toggle('opacity-50', value);
    }

    function tanggalInput(value) {
        if (!value) return '';
        return String(value).slice(0, 10);
    }

    function formatTanggal(value) {
        const date = tanggalInput(value);
        if (!date) return '-';

        const parts = date.split('-');
        if (parts.length !== 3) return date;

        return `${parts[2]}-${parts[1]}-${parts[0]}`;
    }

    async function api(url, options = {}) {
        const headers = {
            Accept: 'application/json',
            ...options.headers
        };

        if (csrf) {
            headers['X-CSRF-TOKEN'] = csrf;
        }

        const response = await fetch(url, {
            credentials: 'same-origin',
            ...options,
            headers
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok || result.success === false) {
            const errors = result.errors
                ? Object.values(result.errors).flat().join('\n')
                : '';

            throw new Error(
                errors ||
                result.message ||
                `HTTP ${response.status}`
            );
        }

        return result;
    }

    async function loadOptions(url, select, placeholder, signal) {
        select.disabled = true;
        select.replaceChildren(new Option('Memuat data...', ''));

        const response = await fetch(url, {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
            signal
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const data = await response.json();

        if (!Array.isArray(data)) {
            throw new Error('Format data wilayah tidak sesuai.');
        }

        select.replaceChildren(new Option(placeholder, ''));

        data.forEach(item => {
            select.add(new Option(item.name, String(item.id)));
        });

        select.disabled = false;
    }

    function resetRegency() {
        regencyController?.abort();
        regencyController = null;
        regencyRequest++;

        fields.regency.replaceChildren(
            new Option('Pilih Kabupaten/Kota', '')
        );

        fields.regency.disabled = true;
    }

    async function loadRegencies(provinceId) {
        resetRegency();

        if (!provinceId) return false;

        const requestId = regencyRequest;
        const controller = new AbortController();
        regencyController = controller;

        try {
            await loadOptions(
                `/wilayah/regencies/${encodeURIComponent(provinceId)}`,
                fields.regency,
                'Pilih Kabupaten/Kota',
                controller.signal
            );

            return (
                !controller.signal.aborted &&
                requestId === regencyRequest
            );
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error(error);
                alert('Gagal memuat Kabupaten/Kota.');
            }

            return false;
        } finally {
            if (regencyController === controller) {
                regencyController = null;
            }
        }
    }

    fields.province.addEventListener('change', () => {
        loadRegencies(fields.province.value);
    });

    function toggleTanggalSelesai() {
        if (fields.aktif.checked) {
            fields.selesai.value = '';
        }

        fields.selesai.disabled = fields.aktif.checked;
    }

    fields.aktif.addEventListener('change', toggleTanggalSelesai);

    function resetForm() {
        Object.values(fields).forEach(field => {
            if (field.type === 'checkbox') {
                field.checked = false;
            } else {
                field.value = '';
            }
        });

        resetRegency();
        toggleTanggalSelesai();

        editId = null;
        tambah.textContent = '+ Tambah ke Tabel';
        batal.classList.add('hidden');
    }

    function cell(tr, value) {
        const td = document.createElement('td');
        td.className = 'border p-3';
        td.textContent = value ?? '-';
        tr.appendChild(td);
    }

    function render() {
        tbody.replaceChildren();

        daftar.forEach((item, index) => {
            const tr = document.createElement('tr');

            [
                index + 1,
                item.jenis,
                item.instansi,
                item.jabatan,
                formatTanggal(item.tanggal_mulai),
                item.masih_bekerja
                    ? 'Masih Bekerja'
                    : formatTanggal(item.tanggal_selesai),
                item.regency_name || '-'
            ].forEach(value => cell(tr, value));

            const td = document.createElement('td');
            td.className = 'border p-3 whitespace-nowrap';

            const edit = document.createElement('button');
            edit.type = 'button';
            edit.textContent = 'Edit';
            edit.className = 'text-blue-700 mr-3';

            edit.addEventListener('click', () => {
                if (!busy) editData(item.id);
            });

            const hapus = document.createElement('button');
            hapus.type = 'button';
            hapus.textContent = 'Hapus';
            hapus.className = 'text-red-600';

            hapus.addEventListener('click', () => {
                if (!busy) hapusData(item.id);
            });

            td.append(edit, hapus);
            tr.appendChild(td);
            tbody.appendChild(tr);
        });
    }

    async function loadData() {
        const result = await api(baseUrl);

        daftar = result.data || [];
        render();
    }

    async function editData(id) {
        const item = daftar.find(row => String(row.id) === String(id));
        if (!item) return;

        editId = item.id;

        fields.jenis.value = item.jenis ?? '';
        fields.instansi.value = item.instansi ?? '';
        fields.jabatan.value = item.jabatan ?? '';
        fields.mulai.value = tanggalInput(item.tanggal_mulai);
        fields.selesai.value = tanggalInput(item.tanggal_selesai);
        fields.aktif.checked = Boolean(Number(item.masih_bekerja));
        fields.uraian.value = item.uraian ?? '';
        fields.file.value = '';

        toggleTanggalSelesai();

        fields.province.value = String(item.province_id ?? '');

        tambah.textContent = 'Simpan Perubahan';
        batal.classList.remove('hidden');

        const loaded = await loadRegencies(fields.province.value);

        if (
            loaded &&
            editId === item.id &&
            fields.province.value === String(item.province_id ?? '')
        ) {
            fields.regency.value = String(item.regency_id ?? '');
        }

        root.scrollIntoView({ behavior: 'smooth' });
    }

    function validasiForm() {
        if (
            !fields.jenis.value ||
            !fields.instansi.value.trim() ||
            !fields.jabatan.value.trim() ||
            !fields.mulai.value
        ) {
            alert('Jenis, instansi, jabatan, dan tanggal mulai wajib diisi.');
            return false;
        }

        if (
            !fields.aktif.checked &&
            fields.selesai.value &&
            fields.selesai.value < fields.mulai.value
        ) {
            alert('Tanggal selesai tidak boleh sebelum tanggal mulai.');
            return false;
        }

        if (!fields.province.value || !fields.regency.value) {
            alert('Pilih Provinsi dan Kabupaten/Kota.');
            return false;
        }

        const file = fields.file.files[0];

        if (file && file.size > 5 * 1024 * 1024) {
            alert('Ukuran dokumen maksimal 5 MB.');
            return false;
        }

        return true;
    }

    function buatFormData() {
        const form = new FormData();

        form.append('jenis', fields.jenis.value);
        form.append('instansi', fields.instansi.value.trim());
        form.append('jabatan', fields.jabatan.value.trim());
        form.append('tanggal_mulai', fields.mulai.value);

        form.append(
            'tanggal_selesai',
            fields.aktif.checked ? '' : fields.selesai.value
        );

        form.append(
            'masih_bekerja',
            fields.aktif.checked ? '1' : '0'
        );

        form.append('province_id', fields.province.value);
        form.append('regency_id', fields.regency.value);
        form.append('uraian', fields.uraian.value.trim());

        if (fields.file.files[0]) {
            form.append('file_pengalaman', fields.file.files[0]);
        }

        return form;
    }

    tambah.addEventListener('click', async () => {
        if (busy || !validasiForm()) return;

        const sedangEdit = editId !== null;
        const url = sedangEdit
            ? `${baseUrl}/${editId}`
            : baseUrl;

        setBusy(true);

        try {
            await api(url, {
                method: 'POST',
                body: buatFormData()
            });

            await loadData();
            resetForm();

            alert(
                sedangEdit
                    ? 'Pengalaman kerja berhasil diperbarui.'
                    : 'Pengalaman kerja berhasil disimpan.'
            );
        } catch (error) {
            console.error(error);
            alert('Gagal menyimpan: ' + error.message);
        } finally {
            setBusy(false);
        }
    });

    
async function hapusData(id) {
    if (busy) return;

    const item = daftar.find(
        row => String(row.id) === String(id)
    );

    if (!item) return;

    if (typeof window.confirmDelete !== 'function') {
        console.error('Fungsi konfirmasi hapus belum tersedia.');
        return;
    }

    const confirmed = await window.confirmDelete(
        item.instansi || 'pengalaman kerja ini'
    );

    if (!confirmed) return;

    setBusy(true);

    try {
        await api(`${baseUrl}/${id}`, {
            method: 'DELETE'
        });

        await loadData();

        if (String(editId) === String(id)) {
            resetForm();
        }

        const Swal = (await import('sweetalert2')).default;

        await Swal.fire({
            icon: 'success',
            title: 'Berhasil Dihapus',
            text: 'Riwayat pengalaman kerja berhasil dihapus.',
            confirmButtonText: 'OK',
            confirmButtonColor: '#4f46e5'
        });

    } catch (error) {
        console.error(error);

        const Swal = (await import('sweetalert2')).default;

        await Swal.fire({
            icon: 'error',
            title: 'Gagal Menghapus',
            text: error.message
        });

    } finally {
        setBusy(false);
    }
}
// INISIALISASI DROPDOWN WILAYAH PENGALAMAN KERJA
async function initWilayahPengalaman() {
    try {
        await loadOptions(
            '/wilayah/provinces',
            fields.province,
            'Pilih Provinsi'
        );
    } catch (error) {
        console.error(
            'Gagal memuat Provinsi Pengalaman Kerja:',
            error
        );

        fields.province.replaceChildren(
            new Option('Gagal memuat Provinsi', '')
        );

        fields.province.disabled = true;
    }
}

// Jalankan saat halaman siap
initWilayahPengalaman();
});

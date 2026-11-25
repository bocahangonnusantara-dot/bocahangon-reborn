import Swal from 'sweetalert2';
document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('riwayat-rekanan-bank');
    if (!root) return;

    const get = id => document.getElementById(id);

    const fields = {
        jenis: get('rekanan_jenis'),
        nama: get('rekanan_nama'),
        cabang: get('rekanan_cabang'),
        nomorPks: get('rekanan_nomor_pks'),
        status: get('rekanan_status'),
        mulai: get('rekanan_mulai'),
        akhir: get('rekanan_akhir'),
        province: get('rekanan_province'),
        regency: get('rekanan_regency'),
        pic: get('rekanan_pic'),
        telepon: get('rekanan_telepon'),
        keterangan: get('rekanan_keterangan'),
        file: get('rekanan_file')
    };

    const tbody = get('tabel-riwayat-rekanan');
    const tambah = get('tambah-rekanan');
    const batal = get('batal-edit-rekanan');

    const baseUrl = '/input-data/notaris-ppat/bank-partners';
    const csrf = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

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
        return value ? String(value).slice(0, 10) : '';
    }

    function formatTanggal(value) {
        const date = tanggalInput(value);
        if (!date) return '-';

        const parts = date.split('-');
        if (parts.length !== 3) return date;

        return `${parts[2]}-${parts[1]}-${parts[0]}`;
    }

    async function api(url, options = {}) {
        const response = await fetch(url, {
            credentials: 'same-origin',
            ...options,
            headers: {
                Accept: 'application/json',
                ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
                ...options.headers
            }
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok || result.success === false) {
            const errors = result.errors
                ? Object.values(result.errors).flat().join('\n')
                : '';

            throw new Error(
                errors || result.message || `HTTP ${response.status}`
            );
        }

        return result;
    }

    async function loadOptions(url, select, placeholder, signal) {
        select.disabled = true;
        select.replaceChildren(new Option('Memuat data...', ''));

        const response = await fetch(url, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' },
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

    function resetForm() {
        Object.values(fields).forEach(field => {
            field.value = '';
        });

        resetRegency();
        editId = null;

        tambah.textContent = '+ Tambah ke Tabel';
        batal.classList.add('hidden');
    }

    function cell(tr, value) {
        const td = document.createElement('td');
        td.className = 'border p-3';
        td.textContent = value === null ||
            value === undefined || value === '' ? '-' : value;
        tr.appendChild(td);
    }

    function render() {
        tbody.replaceChildren();

        daftar.forEach((item, index) => {
            const tr = document.createElement('tr');

            [
                index + 1,
                item.nama,
                item.cabang,
                formatTanggal(item.tanggal_mulai),
                formatTanggal(item.tanggal_akhir),
                item.regency_name,
                item.status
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
        const item = daftar.find(
            row => String(row.id) === String(id)
        );
        if (!item) return;

        editId = item.id;

        fields.jenis.value = item.jenis ?? '';
        fields.nama.value = item.nama ?? '';
        fields.cabang.value = item.cabang ?? '';
        fields.nomorPks.value = item.nomor_pks ?? '';
        fields.status.value = item.status ?? '';
        fields.mulai.value = tanggalInput(item.tanggal_mulai);
        fields.akhir.value = tanggalInput(item.tanggal_akhir);
        fields.pic.value = item.pic ?? '';
        fields.telepon.value = item.telepon ?? '';
        fields.keterangan.value = item.keterangan ?? '';
        fields.file.value = '';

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
            !fields.nama.value.trim() ||
            !fields.status.value ||
            !fields.mulai.value
        ) {
            alert(
                'Jenis lembaga, nama bank, status, dan tanggal mulai wajib diisi.'
            );
            return false;
        }

        if (
            fields.akhir.value &&
            fields.akhir.value < fields.mulai.value
        ) {
            alert('Tanggal berakhir tidak boleh sebelum tanggal mulai.');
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

        if (file) {
            const allowed = ['pdf', 'jpg', 'jpeg', 'png'];
            const extension = file.name.split('.').pop()?.toLowerCase();

            if (!allowed.includes(extension)) {
                alert('Format dokumen harus PDF, JPG, atau PNG.');
                return false;
            }
        }

        return true;
    }

    function buatFormData() {
        const form = new FormData();

        form.append('jenis', fields.jenis.value);
        form.append('nama', fields.nama.value.trim());
        form.append('cabang', fields.cabang.value.trim());
        form.append('nomor_pks', fields.nomorPks.value.trim());
        form.append('status', fields.status.value);
        form.append('tanggal_mulai', fields.mulai.value);
        form.append('tanggal_akhir', fields.akhir.value);
        form.append('province_id', fields.province.value);
        form.append('regency_id', fields.regency.value);
        form.append('pic', fields.pic.value.trim());
        form.append('telepon', fields.telepon.value.trim());
        form.append('keterangan', fields.keterangan.value.trim());

        if (fields.file.files[0]) {
            form.append('file_pks', fields.file.files[0]);
        }

        return form;
    }

    
    // ==========================================
    // TAMBAH DAN EDIT REKANAN BANK
    // ==========================================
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

            await Swal.fire({
                icon: 'success',
                title: sedangEdit
                    ? 'Berhasil Diperbarui'
                    : 'Berhasil Disimpan',
                text: sedangEdit
                    ? 'Data rekanan bank berhasil diperbarui.'
                    : 'Data rekanan bank berhasil disimpan.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#4f46e5'
            });

        } catch (error) {
            console.error(error);

            await Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan',
                text: error.message,
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc2626'
            });

        } finally {
            setBusy(false);
        }
    });

    // ==========================================
    // HAPUS REKANAN BANK
    // ==========================================
    async function hapusData(id) {
        if (busy) return;

        const item = daftar.find(
            row => String(row.id) === String(id)
        );

        if (!item) return;

        const nama = item.nama || 'rekanan bank ini';

        const confirmed = await window.confirmDelete(nama);

        if (!confirmed || busy) return;

        setBusy(true);

        try {
            await api(`${baseUrl}/${id}`, {
                method: 'DELETE'
            });

            await loadData();
            resetForm();

            await Swal.fire({
                icon: 'success',
                title: 'Berhasil Dihapus',
                text: 'Data rekanan bank berhasil dihapus.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#4f46e5'
            });

        } catch (error) {
            console.error(error);

            await Swal.fire({
                icon: 'error',
                title: 'Gagal Menghapus',
                text: error.message,
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc2626'
            });

        } finally {
            setBusy(false);
        }
    }

    // ==========================================
    // BATAL EDIT
    // ==========================================
    batal.addEventListener('click', () => {
        if (!busy) resetForm();
    });

    // ==========================================
    // INISIALISASI
    // ==========================================
    async function init() {
        resetRegency();

        try {
            await Promise.all([
                loadOptions(
                    '/wilayah/provinces',
                    fields.province,
                    'Pilih Provinsi'
                ),
                loadData()
            ]);

        } catch (error) {
            console.error(error);

            await Swal.fire({
                icon: 'error',
                title: 'Gagal Memuat Data',
                text: error.message,
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc2626'
            });
        }
    }

    init();
});

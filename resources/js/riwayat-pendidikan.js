document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('riwayat-pendidikan');
    if (!root) return;

    const get = id => document.getElementById(id);
    const api = '/input-data/notaris-ppat/educations';

    const fields = {
        jenjang: get('pendidikan_jenjang'),
        institusi: get('pendidikan_institusi'),
        fakultas: get('pendidikan_fakultas'),
        jurusan: get('pendidikan_jurusan'),
        gelar: get('pendidikan_gelar'),
        masuk: get('pendidikan_masuk'),
        lulus: get('pendidikan_lulus'),
        nomorIjazah: get('pendidikan_nomor_ijazah'),
        tanggalIjazah: get('pendidikan_tanggal_ijazah'),
        province: get('pendidikan_province'),
        regency: get('pendidikan_regency'),
        file: get('pendidikan_file')
    };

    const tbody = get('tabel-riwayat-pendidikan');
    const tambah = get('tambah-pendidikan');
    const batal = get('batal-edit-pendidikan');

    const csrf = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    let daftar = [];
    let editId = null;
    let busy = false;
    let regencyController = null;

    if (!csrf) {
        console.error('Meta CSRF token tidak ditemukan.');
    }

    async function request(url, options = {}) {
        const response = await fetch(url, {
            credentials: 'same-origin',
            ...options,
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf || '',
                ...(options.headers || {})
            }
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok || result.success === false) {
            const errors = result.errors
                ? Object.values(result.errors).flat().join('\n')
                : null;

            throw new Error(
                errors || result.message ||
                `Permintaan gagal (HTTP ${response.status})`
            );
        }

        return result;
    }

    function setBusy(value) {
        busy = value;
        tambah.disabled = value;
        batal.disabled = value;
        tambah.classList.toggle('opacity-50', value);
    }

    async function loadOptions(url, select, placeholder, signal) {
        select.disabled = true;
        select.replaceChildren(new Option('Memuat...', ''));

        const result = await request(url, { signal });

        if (!Array.isArray(result)) {
            throw new Error('Format data wilayah tidak sesuai.');
        }

        select.replaceChildren(new Option(placeholder, ''));

        result.forEach(item => {
            select.add(new Option(item.name, String(item.id)));
        });

        select.disabled = false;
    }

    function resetRegency() {
        regencyController?.abort();
        regencyController = null;

        fields.regency.replaceChildren(
            new Option('Pilih Kabupaten/Kota', '')
        );

        fields.regency.disabled = true;
    }

    async function loadRegencies(provinceId) {
        resetRegency();
        if (!provinceId) return false;

        const controller = new AbortController();
        regencyController = controller;

        try {
            await loadOptions(
                `/wilayah/regencies/${encodeURIComponent(provinceId)}`,
                fields.regency,
                'Pilih Kabupaten/Kota',
                controller.signal
            );

            return !controller.signal.aborted;
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error(error);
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

    function dateInput(value) {
        if (!value) return '';
        return String(value).substring(0, 10);
    }

    function dateDisplay(value) {
        const date = dateInput(value);
        if (!/^\d{4}-\d{2}-\d{2}$/.test(date)) return '-';

        const [year, month, day] = date.split('-');
        return `${day}-${month}-${year}`;
    }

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
        td.textContent = value ?? '-';
        tr.appendChild(td);
    }

    function render() {
        tbody.replaceChildren();

        daftar.forEach((item, index) => {
            const tr = document.createElement('tr');

            [
                index + 1,
                item.jenjang,
                item.institusi,
                item.jurusan,
                item.gelar,
                item.tahun_masuk,
                item.tahun_lulus,
                item.regency_name || '-'
            ].forEach(value => cell(tr, value));

            const td = document.createElement('td');
            td.className = 'border p-3 whitespace-nowrap';

            const edit = document.createElement('button');
            edit.type = 'button';
            edit.textContent = 'Edit';
            edit.className = 'text-blue-700 mr-3';
            edit.addEventListener('click', () => editData(item.id));

            const hapus = document.createElement('button');
            hapus.type = 'button';
            hapus.textContent = 'Hapus';
            hapus.className = 'text-red-600';
            hapus.addEventListener('click', () => deleteData(item.id));

            td.append(edit, hapus);
            tr.appendChild(td);
            tbody.appendChild(tr);
        });
    }

    async function loadData() {
    try {
        const result = await request(api);

        if (!Array.isArray(result.data)) {
            throw new Error(
                'Format data pendidikan dari server tidak sesuai.'
            );
        }

        daftar = result.data;
        render();

        return true;

    } catch (error) {
        console.error('Gagal memuat pendidikan:', error);

        alert(
            'Gagal memuat riwayat pendidikan: ' +
            error.message
        );

        return false;
    }
}

    async function editData(id) {
        const item = daftar.find(row => String(row.id) === String(id));
        if (!item || busy) return;

        editId = id;

        fields.jenjang.value = item.jenjang || '';
        fields.institusi.value = item.institusi || '';
        fields.fakultas.value = item.fakultas || '';
        fields.jurusan.value = item.jurusan || '';
        fields.gelar.value = item.gelar || '';
        fields.masuk.value = item.tahun_masuk || '';
        fields.lulus.value = item.tahun_lulus || '';
        fields.nomorIjazah.value = item.nomor_ijazah || '';
        fields.tanggalIjazah.value = dateInput(item.tanggal_ijazah);
        fields.file.value = '';

        fields.province.value = String(item.province_id || '');

        tambah.textContent = 'Simpan Perubahan';
        batal.classList.remove('hidden');

        const loaded = await loadRegencies(item.province_id);

        if (loaded && String(editId) === String(id)) {
            fields.regency.value = String(item.regency_id || '');
        }

        root.scrollIntoView({ behavior: 'smooth' });
    }

    function buildFormData() {
        const data = new FormData();

        const values = {
            jenjang: fields.jenjang.value,
            institusi: fields.institusi.value.trim(),
            fakultas: fields.fakultas.value.trim(),
            jurusan: fields.jurusan.value.trim(),
            gelar: fields.gelar.value.trim(),
            tahun_masuk: fields.masuk.value,
            tahun_lulus: fields.lulus.value,
            nomor_ijazah: fields.nomorIjazah.value.trim(),
            tanggal_ijazah: fields.tanggalIjazah.value,
            province_id: fields.province.value,
            regency_id: fields.regency.value
        };

        Object.entries(values).forEach(([key, value]) => {
            data.append(key, value);
        });

        if (fields.file.files.length) {
            data.append('file_ijazah', fields.file.files[0]);
        }

        return data;
    }

    tambah.addEventListener('click', async () => {
        if (busy) return;

        if (!fields.jenjang.value || !fields.institusi.value.trim()) {
            alert('Jenjang dan nama institusi wajib diisi.');
            return;
        }

        if (
            fields.masuk.value &&
            fields.lulus.value &&
            Number(fields.lulus.value) < Number(fields.masuk.value)
        ) {
            alert('Tahun lulus tidak boleh sebelum tahun masuk.');
            return;
        }

        if (!fields.province.value || !fields.regency.value) {
            alert('Pilih Provinsi dan Kabupaten/Kota.');
            return;
        }

        setBusy(true);

        try {
            const url = editId === null
                ? api
                : `${api}/${encodeURIComponent(editId)}`;

            await request(url, {
                method: 'POST',
                body: buildFormData()
            });

           resetForm();

const loaded = await loadData();

if (loaded) {
    alert('Riwayat pendidikan berhasil disimpan.');
}
        } catch (error) {
            alert('Gagal menyimpan: ' + error.message);
        } finally {
            setBusy(false);
        }
    });

   
async function deleteData(id) {
    if (busy) return;

    const item = daftar.find(
        row => String(row.id) === String(id)
    );

    if (!item) return;

    if (typeof window.confirmDelete !== 'function') {
        console.error('Fungsi konfirmasi hapus belum tersedia.');
        return;
    }

    const nama = item.institusi || 'riwayat pendidikan ini';

    const confirmed = await window.confirmDelete(nama);

    if (!confirmed) return;

    setBusy(true);

    try {
        await request(`${api}/${encodeURIComponent(id)}`, {
            method: 'DELETE'
        });

        resetForm();

        const loaded = await loadData();

        if (loaded) {
            alert('Riwayat pendidikan berhasil dihapus.');
        }

    } catch (error) {
        console.error('Gagal menghapus pendidikan:', error);
        alert('Gagal menghapus: ' + error.message);

    } finally {
        setBusy(false);
    }
}


    batal.addEventListener('click', () => {
        if (!busy) resetForm();
    });

    async function init() {
        resetRegency();

        try {
            await loadOptions(
                '/wilayah/provinces',
                fields.province,
                'Pilih Provinsi'
            );
        } catch (error) {
            console.error(error);
        }

        await loadData();
    }

    init();
});

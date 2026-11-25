
document.addEventListener('DOMContentLoaded', () => {

    // Dropdown Wilayah Kerja Rekanan Notaris & PPAT
    const provinsi = document.getElementById('wilayah_province_id');
    const kabupaten = document.getElementById('wilayah_regency_id');

    // Tidak dijalankan pada halaman lain
    if (!provinsi || !kabupaten) return;

    const selectedProvinsi = provinsi.dataset.selected || '';
    const selectedKabupaten = kabupaten.dataset.selected || '';

    // Mengambil data dari API wilayah Laravel
    async function ambilWilayah(url) {
        const response = await fetch(url, {
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error(
                `Gagal mengambil data wilayah: ${response.status}`
            );
        }

        const result = await response.json();

        if (Array.isArray(result)) {
            return result;
        }

        if (Array.isArray(result.data)) {
            return result.data;
        }

        return [];
    }

    // Mengisi pilihan dropdown
    function isiDropdown(element, data, selected = '') {
        data.forEach(item => {
            const option = document.createElement('option');

            option.value = item.id;
            option.textContent = item.name;

            if (String(item.id) === String(selected)) {
                option.selected = true;
            }

            element.appendChild(option);
        });
    }

    // Mengosongkan Kabupaten/Kota
    function resetKabupaten() {
        kabupaten.innerHTML =
            '<option value="">Pilih Kabupaten/Kota</option>';

        kabupaten.disabled = true;
    }

    // Memuat Kabupaten/Kota sesuai Provinsi
    async function muatKabupaten(provinceId, selected = '') {
        resetKabupaten();

        if (!provinceId) return;

        try {
            const data = await ambilWilayah(
                `/wilayah/regencies/${encodeURIComponent(provinceId)}`
            );

            isiDropdown(kabupaten, data, selected);

            kabupaten.disabled = false;

        } catch (error) {
            console.error(
                'Gagal memuat Kabupaten/Kota Wilayah Kerja:',
                error
            );
        }
    }

    // Memuat daftar Provinsi
    async function muatProvinsi() {
        try {
            provinsi.disabled = true;

            const data = await ambilWilayah('/wilayah/provinces');

            provinsi.innerHTML =
                '<option value="">Pilih Provinsi</option>';

            isiDropdown(provinsi, data, selectedProvinsi);

            provinsi.disabled = false;

            if (selectedProvinsi) {
                await muatKabupaten(
                    selectedProvinsi,
                    selectedKabupaten
                );
            }

        } catch (error) {
            console.error(
                'Gagal memuat Provinsi Wilayah Kerja:',
                error
            );

            provinsi.disabled = false;
        }
    }

    // Ketika Provinsi diganti
    provinsi.addEventListener('change', () => {
        muatKabupaten(provinsi.value);
    });

    resetKabupaten();
    muatProvinsi();

});

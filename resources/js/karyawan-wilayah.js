
document.addEventListener('DOMContentLoaded', () => {
    const province = document.getElementById('province_id');
    const regency = document.getElementById('regency_id');
    const district = document.getElementById('district_id');
    const village = document.getElementById('village_id');

    if (!province || !regency || !district || !village) {
        return;
    }

    const baseUrl = '/wilayah';

    function resetSelect(select, placeholder) {
        select.replaceChildren(new Option(placeholder, ''));
        select.disabled = true;
    }

    async function loadOptions(select, url, placeholder, selected = '') {
        resetSelect(select, 'Memuat data...');

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const result = await response.json();

            // Mendukung array langsung maupun objek {data: [...]}
            const items = Array.isArray(result)
                ? result
                : result.data;

            if (!Array.isArray(items)) {
                throw new Error('Format data wilayah tidak sesuai');
            }

            resetSelect(select, placeholder);

            items.forEach(item => {
                select.add(new Option(item.name, item.id));
            });

            select.disabled = false;

            if (selected) {
                select.value = String(selected);
            }

        } catch (error) {
            resetSelect(select, 'Gagal memuat data');
            console.error('Wilayah:', error);
        }
    }

    province.addEventListener('change', async () => {
        resetSelect(regency, 'Pilih Kabupaten/Kota');
        resetSelect(district, 'Pilih Kecamatan');
        resetSelect(village, 'Pilih Desa/Kelurahan');

        if (province.value) {
            await loadOptions(
                regency,
                `${baseUrl}/regencies/${encodeURIComponent(province.value)}`,
                'Pilih Kabupaten/Kota'
            );
        }
    });

    regency.addEventListener('change', async () => {
        resetSelect(district, 'Pilih Kecamatan');
        resetSelect(village, 'Pilih Desa/Kelurahan');

        if (regency.value) {
            await loadOptions(
                district,
                `${baseUrl}/districts/${encodeURIComponent(regency.value)}`,
                'Pilih Kecamatan'
            );
        }
    });

    district.addEventListener('change', async () => {
        resetSelect(village, 'Pilih Desa/Kelurahan');

        if (district.value) {
            await loadOptions(
                village,
                `${baseUrl}/villages/${encodeURIComponent(district.value)}`,
                'Pilih Desa/Kelurahan'
            );
        }
    });

    loadOptions(
        province,
        `${baseUrl}/provinces`,
        'Pilih Provinsi'
    );
});

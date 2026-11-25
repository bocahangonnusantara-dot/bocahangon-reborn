
document.addEventListener('DOMContentLoaded', async () => {

    // Hanya berjalan pada halaman Klien Perorangan
    if (!document.querySelector('[data-klien-perorangan]')) {
        return;
    }

    const province = document.getElementById('province_id');
    const regency = document.getElementById('regency_id');
    const district = document.getElementById('district_id');
    const village = document.getElementById('village_id');

    // Hanya berjalan pada halaman yang memiliki form wilayah.
    if (!province || !regency || !district || !village) return;

    const fields = [province, regency, district, village];

    const placeholders = [
        'Pilih Provinsi',
        'Pilih Kabupaten / Kota',
        'Pilih Kecamatan',
        'Pilih Desa / Kelurahan'
    ];

    const selected = fields.map(
        field => field.dataset.selected || field.value || ''
    );

    function reset(field, placeholder) {
        field.innerHTML = '';
        field.add(new Option(placeholder, ''));
    }

    function resetBelow(level) {
        for (let i = level; i < fields.length; i++) {
            reset(fields[i], placeholders[i]);
        }
    }

    async function loadOptions(field, url, placeholder, value = '') {
        reset(field, placeholder);

        const response = await fetch(url, {
            headers: { Accept: 'application/json' }
        });

        if (!response.ok) {
            throw new Error(`Gagal memuat wilayah: ${url}`);
        }

        const result = await response.json();

        const items = Array.isArray(result)
            ? result
            : (result.data ?? []);

        items.forEach(item => {
            field.add(new Option(item.name, String(item.id)));
        });

        if (value) {
            field.value = String(value);
        }
    }

    province.addEventListener('change', async () => {
        resetBelow(1);

        if (!province.value) return;

        try {
            await loadOptions(
                regency,
                `/wilayah/regencies/${encodeURIComponent(province.value)}`,
                placeholders[1]
            );
        } catch (error) {
            console.error(error);
        }
    });

    regency.addEventListener('change', async () => {
        resetBelow(2);

        if (!regency.value) return;

        try {
            await loadOptions(
                district,
                `/wilayah/districts/${encodeURIComponent(regency.value)}`,
                placeholders[2]
            );
        } catch (error) {
            console.error(error);
        }
    });

    district.addEventListener('change', async () => {
        resetBelow(3);

        if (!district.value) return;

        try {
            await loadOptions(
                village,
                `/wilayah/villages/${encodeURIComponent(district.value)}`,
                placeholders[3]
            );
        } catch (error) {
            console.error(error);
        }
    });

    try {
        await loadOptions(
            province,
            '/wilayah/provinces',
            placeholders[0],
            selected[0]
        );

        if (province.value && selected[1]) {
            await loadOptions(
                regency,
                `/wilayah/regencies/${encodeURIComponent(province.value)}`,
                placeholders[1],
                selected[1]
            );
        }

        if (regency.value && selected[2]) {
            await loadOptions(
                district,
                `/wilayah/districts/${encodeURIComponent(regency.value)}`,
                placeholders[2],
                selected[2]
            );
        }

        if (district.value && selected[3]) {
            await loadOptions(
                village,
                `/wilayah/villages/${encodeURIComponent(district.value)}`,
                placeholders[3],
                selected[3]
            );
        }
    } catch (error) {
        console.error('Gagal menginisialisasi wilayah:', error);
    }
});

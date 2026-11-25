
document.addEventListener('DOMContentLoaded', () => {

    const labels = {
        province: 'Pilih Provinsi',
        regency: 'Pilih Kabupaten/Kota',
        district: 'Pilih Kecamatan',
        village: 'Pilih Desa/Kelurahan'
    };

    const urls = {
        province: () => '/wilayah/provinces',
        regency: id =>
            `/wilayah/regencies/${encodeURIComponent(id)}`,
        district: id =>
            `/wilayah/districts/${encodeURIComponent(id)}`,
        village: id =>
            `/wilayah/villages/${encodeURIComponent(id)}`
    };

    function initWilayah(fields, saved = {}) {

        if (!fields.province || !fields.regency) return;

        const keys = [
            'province',
            'regency',
            'district',
            'village'
        ];

        const requests = {};

        function reset(key) {
            const select = fields[key];
            if (!select) return;

            if (requests[key]) {
                requests[key].abort();
                delete requests[key];
            }

            select.replaceChildren(
                new Option(labels[key], '')
            );

            select.disabled = true;
        }

        async function load(key, url, selectedValue = '') {

            const select = fields[key];
            if (!select) return false;

            reset(key);

            const controller = new AbortController();
            requests[key] = controller;

            select.options[0].text = 'Memuat data...';

            try {
                const response = await fetch(url, {
                    signal: controller.signal,
                    headers: {
                        Accept: 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const data = await response.json();

                if (!Array.isArray(data)) {
                    throw new Error('Format JSON tidak sesuai');
                }

                if (requests[key] !== controller) {
                    return false;
                }

                select.replaceChildren(
                    new Option(labels[key], '')
                );

                data.forEach(item => {
                    select.add(
                        new Option(item.name, String(item.id))
                    );
                });

                if (selectedValue !== '') {
                    const value = String(selectedValue);

                    if ([...select.options].some(
                        option => option.value === value
                    )) {
                        select.value = value;
                    }
                }

const selected = select.dataset.selected;

if (selected) {
    const exists = Array.from(select.options)
        .some(option => option.value === selected);

    if (exists) {
        select.value = selected;
    }
}


                select.disabled = false;
                return true;

            } catch (error) {

                if (error.name !== 'AbortError') {
                    console.error(
                        `Gagal memuat ${key}:`,
                        error
                    );

                    if (requests[key] === controller) {
                        select.options[0].text =
                            'Gagal memuat data';
                    }
                }

                return false;

            } finally {
                if (requests[key] === controller) {
                    delete requests[key];
                }
            }
        }

        
function resetChildren(key) {
    const index = keys.indexOf(key);

    keys.slice(index + 1).forEach(child => {
        reset(child);

        if (fields[child]) {
            delete fields[child].dataset.selected;
        }
    });
}


        fields.province.addEventListener('change', async () => {
            resetChildren('province');

            if (fields.province.value) {
                await load(
                    'regency',
                    urls.regency(fields.province.value)
                );
            }
        });

        fields.regency.addEventListener('change', async () => {
            resetChildren('regency');

            if (fields.regency.value && fields.district) {
                await load(
                    'district',
                    urls.district(fields.regency.value)
                );
            }
        });

        fields.district?.addEventListener('change', async () => {
            resetChildren('district');

            if (fields.district.value && fields.village) {
                await load(
                    'village',
                    urls.village(fields.district.value)
                );
            }
        });

        async function initialize() {

            const loaded = await load(
                'province',
                urls.province(),
                saved.province || ''
            );

            if (!loaded || !fields.province.value) return;

            if (!fields.regency) return;

            const regencyLoaded = await load(
                'regency',
                urls.regency(fields.province.value),
                saved.regency || ''
            );

            if (!regencyLoaded || !fields.regency.value) return;

            if (!fields.district) return;

            const districtLoaded = await load(
                'district',
                urls.district(fields.regency.value),
                saved.district || ''
            );

            if (!districtLoaded || !fields.district.value) return;

            if (!fields.village) return;

            await load(
                'village',
                urls.village(fields.district.value),
                saved.village || ''
            );
        }

        initialize();
    }

    /*
    |--------------------------------------------------------------------------
    | ALAMAT RUMAH DAN ALAMAT KANTOR
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(
        '[data-wilayah-group]'
    ).forEach(group => {

        const fields = {
            province: group.querySelector(
                '[data-wilayah="province"]'
            ),
            regency: group.querySelector(
                '[data-wilayah="regency"]'
            ),
            district: group.querySelector(
                '[data-wilayah="district"]'
            ),
            village: group.querySelector(
                '[data-wilayah="village"]'
            )
        };

        
const saved = {
    province:
        group.dataset.province ||
        fields.province?.dataset.selected || '',

    regency:
        group.dataset.regency ||
        fields.regency?.dataset.selected || '',

    district:
        group.dataset.district ||
        fields.district?.dataset.selected || '',

    village:
        group.dataset.village ||
        fields.village?.dataset.selected || ''
};


        initWilayah(fields, saved);
    });

    /*
    |--------------------------------------------------------------------------
    | WILAYAH JABATAN NOTARIS
    |--------------------------------------------------------------------------
    */

    const notarisProvince = document.getElementById(
        'notaris_province'
    );

    const notarisRegency = document.getElementById(
        'notaris_regency'
    );

    if (notarisProvince && notarisRegency) {

        const alreadyHandled = notarisProvince.closest(
            '[data-wilayah-group]'
        );

        if (!alreadyHandled) {
            initWilayah({
                province: notarisProvince,
                regency: notarisRegency
            });
        }
    }

});

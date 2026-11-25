
document.addEventListener('DOMContentLoaded', async () => {

    const wilayah = [
        {
            element: 'detail-wilayah-province',
            url: '/wilayah/provinces'
        },
        {
            element: 'detail-wilayah-regency',
            parent: 'detail-wilayah-province',
            url: '/wilayah/regencies/'
        },
        {
            element: 'detail-province',
            url: '/wilayah/provinces'
        },
        {
            element: 'detail-regency',
            parent: 'detail-province',
            url: '/wilayah/regencies/'
        },
        {
            element: 'detail-district',
            parent: 'detail-regency',
            url: '/wilayah/districts/'
        },
        {
            element: 'detail-village',
            parent: 'detail-district',
            url: '/wilayah/villages/'
        }
    ];

    // Hanya berjalan pada halaman detail rekanan.
    if (!document.getElementById('detail-wilayah-province')) {
        return;
    }

    for (const item of wilayah) {

        const element = document.getElementById(item.element);

        if (!element) continue;

        const id = element.dataset.id;

        if (!id) {
            element.textContent = '-';
            continue;
        }

        let url = item.url;

        if (item.parent) {

            const parent = document.getElementById(item.parent);

            if (!parent?.dataset.id) continue;

            url += encodeURIComponent(parent.dataset.id);
        }

        try {

            const response = await fetch(url, {
                headers: {
                    Accept: 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const result = await response.json();

            const data = Array.isArray(result)
                ? result
                : (result.data ?? []);

            const selected = data.find(
                wilayah => String(wilayah.id) === String(id)
            );

            element.textContent = selected
                ? selected.name
                : id;

        } catch (error) {
            console.error('Gagal memuat detail wilayah:', error);
        }
    }

});

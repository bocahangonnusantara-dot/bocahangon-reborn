
/* =========================================
   ESTIMASI BIAYA - WILAYAH DATA OBJEK
   Dropdown bertingkat dan pemulihan Edit
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const provinsi = document.getElementById('objek_provinsi');
    const kabupaten = document.getElementById('objek_kabupaten');
    const kecamatan = document.getElementById('objek_kecamatan');
    const kelurahan = document.getElementById('objek_kelurahan');

    if (!provinsi || !kabupaten || !kecamatan || !kelurahan) {
        return;
    }

    let versiPermintaan = 0;
    let sedangMemulihkan = false;

    const tombolSimpan = document.getElementById(
        'estimasiSimpanObjek'
    );

    function kosongkan(select, placeholder) {
        select.replaceChildren(new Option(placeholder, ''));
        select.disabled = true;
    }

    function aturStatusSimpan() {
        if (tombolSimpan) {
            tombolSimpan.disabled = sedangMemulihkan;
        }
    }

    async function muatWilayah(select, url, placeholder, versi) {

        kosongkan(select, 'Memuat data...');

        try {
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(
                    'Gagal memuat wilayah: ' + response.status
                );
            }

            const data = await response.json();

            // Abaikan respons dari permintaan lama.
            if (versi !== versiPermintaan) {
                return false;
            }

            kosongkan(select, placeholder);

            data.forEach(function (wilayah) {
                select.add(
                    new Option(wilayah.name, wilayah.id)
                );
            });

            select.disabled = false;

            return true;

        } catch (error) {

            if (versi === versiPermintaan) {
                console.error(error);
                kosongkan(select, 'Gagal memuat wilayah');
            }

            return false;
        }
    }

    // =====================================
    // PERUBAHAN PROVINSI
    // =====================================

    provinsi.addEventListener('change', async function () {

        const versi = ++versiPermintaan;

        kosongkan(kabupaten, '-- Pilih Kabupaten/Kota --');
        kosongkan(kecamatan, '-- Pilih Kecamatan --');
        kosongkan(kelurahan, '-- Pilih Desa/Kelurahan --');

        if (!provinsi.value) return;

        await muatWilayah(
            kabupaten,
            '/wilayah/regencies/' +
                encodeURIComponent(provinsi.value),
            '-- Pilih Kabupaten/Kota --',
            versi
        );
    });

    // =====================================
    // PERUBAHAN KABUPATEN/KOTA
    // =====================================

    kabupaten.addEventListener('change', async function () {

        const versi = ++versiPermintaan;

        kosongkan(kecamatan, '-- Pilih Kecamatan --');
        kosongkan(kelurahan, '-- Pilih Desa/Kelurahan --');

        if (!kabupaten.value) return;

        await muatWilayah(
            kecamatan,
            '/wilayah/districts/' +
                encodeURIComponent(kabupaten.value),
            '-- Pilih Kecamatan --',
            versi
        );
    });

    // =====================================
    // PERUBAHAN KECAMATAN
    // =====================================

    kecamatan.addEventListener('change', async function () {

        const versi = ++versiPermintaan;

        kosongkan(kelurahan, '-- Pilih Desa/Kelurahan --');

        if (!kecamatan.value) return;

        await muatWilayah(
            kelurahan,
            '/wilayah/villages/' +
                encodeURIComponent(kecamatan.value),
            '-- Pilih Desa/Kelurahan --',
            versi
        );
    });

    // =====================================
    // PULIHKAN WILAYAH SAAT EDIT
    // =====================================

    document.addEventListener(
        'estimasi:pulihkan-wilayah-objek',
        async function (event) {

            const objek = event.detail?.objek;

            if (!objek) return;

            const versi = ++versiPermintaan;

            sedangMemulihkan = true;
            aturStatusSimpan();

            kosongkan(kabupaten, '-- Pilih Kabupaten/Kota --');
            kosongkan(kecamatan, '-- Pilih Kecamatan --');
            kosongkan(kelurahan, '-- Pilih Desa/Kelurahan --');

            try {

                const berhasilProvinsi = await muatWilayah(
                    provinsi,
                    '/wilayah/provinces',
                    '-- Pilih Provinsi --',
                    versi
                );

                if (!berhasilProvinsi || versi !== versiPermintaan) {
                    return;
                }

                provinsi.value = objek.provinsiId || '';

                if (!provinsi.value) return;

                const berhasilKabupaten = await muatWilayah(
                    kabupaten,
                    '/wilayah/regencies/' +
                        encodeURIComponent(provinsi.value),
                    '-- Pilih Kabupaten/Kota --',
                    versi
                );

                if (!berhasilKabupaten || versi !== versiPermintaan) {
                    return;
                }

                kabupaten.value = objek.kabupatenId || '';

                if (!kabupaten.value) return;

                const berhasilKecamatan = await muatWilayah(
                    kecamatan,
                    '/wilayah/districts/' +
                        encodeURIComponent(kabupaten.value),
                    '-- Pilih Kecamatan --',
                    versi
                );

                if (!berhasilKecamatan || versi !== versiPermintaan) {
                    return;
                }

                kecamatan.value = objek.kecamatanId || '';

                if (!kecamatan.value) return;

                const berhasilKelurahan = await muatWilayah(
                    kelurahan,
                    '/wilayah/villages/' +
                        encodeURIComponent(kecamatan.value),
                    '-- Pilih Desa/Kelurahan --',
                    versi
                );

                if (!berhasilKelurahan || versi !== versiPermintaan) {
                    return;
                }

                kelurahan.value = objek.kelurahanId || '';

            } finally {

                if (versi === versiPermintaan) {
                    sedangMemulihkan = false;
                    aturStatusSimpan();
                }
            }
        }
    );

    // =====================================
    // RESET DROPDOWN SAAT FORM DIKOSONGKAN
    // =====================================

    document.addEventListener(
        'estimasi:reset-wilayah-objek',
        function () {

            ++versiPermintaan;
            sedangMemulihkan = false;
            aturStatusSimpan();

            provinsi.value = '';

            kosongkan(kabupaten, '-- Pilih Kabupaten/Kota --');
            kosongkan(kecamatan, '-- Pilih Kecamatan --');
            kosongkan(kelurahan, '-- Pilih Desa/Kelurahan --');
        }
    );

    // =====================================
    // MUAT PROVINSI SAAT HALAMAN DIBUKA
    // =====================================

    muatWilayah(
        provinsi,
        '/wilayah/provinces',
        '-- Pilih Provinsi --',
        versiPermintaan
    );

});

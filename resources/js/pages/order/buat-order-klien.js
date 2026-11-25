/* =========================================
   BUAT ORDER - IDENTITAS KLIEN
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formBuatOrder');

    if (!form) return;


    /* =========================================
       01. ELEMENT FORMULIR
    ========================================= */

    const jenisKlien = form.querySelector('#jenis_klien');

    const pilihKlien = form.querySelector('#klien_id');

    const sumberKlien = form.querySelectorAll(
        'input[name="sumber_klien"]'
    );

    const namaKlien = form.querySelector('#order_nama_klien');

    const kontakKlien = form.querySelector('#order_kontak_klien');

    const emailKlien = form.querySelector('#order_email_klien');

    const alamatKlien = form.querySelector('#order_alamat_klien');

    if (
        !jenisKlien ||
        !pilihKlien ||
        !namaKlien ||
        !kontakKlien ||
        !emailKlien ||
        !alamatKlien
    ) return;

    let daftarKlien = [];

    let versiPermintaan = 0;


    /* =========================================
       02. KOSONGKAN IDENTITAS KLIEN
    ========================================= */

    function kosongkanIdentitas() {

        namaKlien.value = '';

        kontakKlien.value = '';

        emailKlien.value = '';

        alamatKlien.value = '';

    }


    /* =========================================
       03. SUMBER KLIEN AKTIF
    ========================================= */

    function sumberAktif() {

        return form.querySelector(
            'input[name="sumber_klien"]:checked'
        )?.value;

    }


    /* =========================================
       04. AMBIL DATA KLIEN DARI DATABASE
    ========================================= */

    async function muatDaftarKlien(klienIdAwal = null) {

        const versi = ++versiPermintaan;

        daftarKlien = [];

        kosongkanIdentitas();

        pilihKlien.replaceChildren(
            new Option('-- Memuat Data Klien --', '')
        );

        pilihKlien.disabled = true;

        try {

            const url = new URL(
                pilihKlien.dataset.url,
                window.location.origin
            );

            url.searchParams.set(
                'jenis',
                jenisKlien.value
            );

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-store'
            });

            if (!response.ok) {

                throw new Error(
                    'Gagal mengambil data klien.'
                );

            }

            const data = await response.json();

            if (
                versi !== versiPermintaan ||
                sumberAktif() !== 'terdaftar'
            ) return;

            if (!Array.isArray(data)) {

                throw new Error(
                    'Format data klien tidak sesuai.'
                );

            }

            daftarKlien = data;

            pilihKlien.replaceChildren(
                new Option('-- Pilih Klien --', '')
            );

            if (daftarKlien.length === 0) {

                pilihKlien.replaceChildren(
                    new Option(
                        '-- Belum Ada Klien Terdaftar --',
                        ''
                    )
                );

                return;

            }

            daftarKlien.forEach(function (klien) {

                const option = new Option(
                    klien.nama,
                    String(klien.id)
                );

                pilihKlien.appendChild(option);

            });
            // PEMULIHAN PILIHAN KLIEN DARI ESTIMASI ASAL

if (klienIdAwal !== null) {

    pilihKlien.value = String(klienIdAwal);

    tampilkanIdentitasKlien();

}

        } catch (error) {

            if (
                versi !== versiPermintaan ||
                sumberAktif() !== 'terdaftar'
            ) return;

            console.error(error);

            pilihKlien.replaceChildren(
                new Option(
                    '-- Gagal Memuat Data Klien --',
                    ''
                )
            );

        } finally {

            if (
                versi === versiPermintaan &&
                sumberAktif() === 'terdaftar'
            ) {

                pilihKlien.disabled = false;

            }

        }

    }


    /* =========================================
       05. TAMPILKAN IDENTITAS KLIEN
    ========================================= */

    function tampilkanIdentitasKlien() {

        kosongkanIdentitas();

        const klien = daftarKlien.find(function (item) {

            return String(item.id) === pilihKlien.value;

        });

        if (!klien) return;

        namaKlien.value = klien.nama ?? '';

        kontakKlien.value = klien.kontak ?? '';

        emailKlien.value = klien.email ?? '';

        alamatKlien.value = klien.alamat ?? '';

    }


    /* =========================================
       06. PERUBAHAN JENIS KLIEN
    ========================================= */

    jenisKlien.addEventListener('change', function () {

        if (sumberAktif() === 'terdaftar') {

            muatDaftarKlien();

        }

    });


    /* =========================================
       07. PERUBAHAN PILIHAN KLIEN
    ========================================= */

    pilihKlien.addEventListener(
        'change',
        tampilkanIdentitasKlien
    );


    /* =========================================
       08. PERUBAHAN SUMBER KLIEN
    ========================================= */

    sumberKlien.forEach(function (radio) {

        radio.addEventListener('change', function () {

            if (sumberAktif() === 'terdaftar') {

                muatDaftarKlien();

            } else {

                versiPermintaan++;

                daftarKlien = [];

                pilihKlien.replaceChildren(
                    new Option('-- Pilih Klien --', '')
                );

                pilihKlien.disabled = true;

                kosongkanIdentitas();

            }

        });

    });
    /* =========================================
   PEMULIHAN KLIEN DARI ESTIMASI ASAL
========================================= */

document.addEventListener(
    'estimasi:muat-klien',
    function (event) {

        const klien = event.detail?.klien;

        if (!klien) return;


        // KHUSUS KLIEN TERDAFTAR

        if (klien.sumber_klien !== 'terdaftar') {

            versiPermintaan++;

            return;

        }


        // MUAT ULANG DAFTAR KLIEN

        queueMicrotask(function () {

            if (sumberAktif() !== 'terdaftar') {
                return;
            }

            muatDaftarKlien(
                klien.klien_id ?? null
            );

        });

    }
);


    /* =========================================
       09. INISIALISASI
    ========================================= */

    if (sumberAktif() === 'terdaftar') {

        muatDaftarKlien();

    }

});
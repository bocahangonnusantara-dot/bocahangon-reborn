
/* =========================================
   ESTIMASI BIAYA - IDENTITAS KLIEN
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const sumberKlien = document.querySelectorAll(
        'input[name="sumber_klien"]'
    );

    const jenisKlien = document.getElementById(
        "jenis_klien"
    );

    const klienTerdaftar = document.getElementById(
        "estimasiKlienTerdaftar"
    );

    const klienManual = document.getElementById(
        "estimasiKlienManual"
    );

    const labelNama = document.getElementById(
        "labelNamaKlien"
    );

    if (
        !sumberKlien.length ||
        !jenisKlien ||
        !klienTerdaftar ||
        !klienManual
    ) {
        return;
    }

    function updateSumberKlien() {

        const dipilih = document.querySelector(
            'input[name="sumber_klien"]:checked'
        );

        const manual = dipilih?.value === "manual";

        klienTerdaftar.hidden = manual;
        klienManual.hidden = !manual;

        klienTerdaftar.querySelectorAll(
            "input, select, textarea"
        ).forEach(function (field) {
            field.disabled = manual;
        });

        klienManual.querySelectorAll(
            "input, select, textarea"
        ).forEach(function (field) {
            field.disabled = !manual;
        });

    }

    function updateJenisKlien() {

        if (!labelNama) return;

        if (jenisKlien.value === "badan_hukum") {
            labelNama.textContent = "Nama Badan Hukum";
        } else {
            labelNama.textContent = "Nama Calon Klien";
        }

        // Nantinya pilihan klien terdaftar
        // difilter berdasarkan jenis klien.
    }

    sumberKlien.forEach(function (radio) {
        radio.addEventListener(
            "change",
            updateSumberKlien
        );
    });

    jenisKlien.addEventListener(
        "change",
        updateJenisKlien
    );

    /* =========================================
       PEMULIHAN IDENTITAS KLIEN - MODE EDIT
    ========================================= */

    document.addEventListener(
        "estimasi:muat-klien",
        function (event) {

            const data = event.detail?.klien;

            if (!data) return;

            // 1. Pulihkan sumber klien
            const sumber = data.sumber_klien || "manual";

            const radioSumber = document.querySelector(
                'input[name="sumber_klien"][value="' +
                sumber + '"]'
            );

            if (radioSumber) {
                radioSumber.checked = true;
            }

            // 2. Pulihkan jenis klien
            jenisKlien.value =
                data.jenis_klien || "perorangan";

            // 3. Pulihkan ID klien terdaftar
            const inputKlienId = document.getElementById(
                "klien_id"
            );

            if (inputKlienId && data.klien_id != null) {
                inputKlienId.value = String(data.klien_id);
            }

            // 4. Pulihkan identitas klien manual
            const isiField = function (id, nilai) {
                const field = document.getElementById(id);

                if (field) {
                    field.value = nilai ?? "";
                }
            };

            isiField(
                "nama_klien_manual",
                data.nama_klien
            );

            isiField(
                "kontak_klien_manual",
                data.kontak_klien
            );

            isiField(
                "email_klien_manual",
                data.email_klien
            );

            isiField(
                "alamat_klien_manual",
                data.alamat_klien
            );

            // 5. Perbarui tampilan
            updateSumberKlien();
            updateJenisKlien();

        }
    );

    updateSumberKlien();
    updateJenisKlien();

});
/* =========================================
   ESTIMASI BIAYA - REFERENSI KLIEN DATABASE
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formEstimasiBiaya');

    if (!form) return;

    const jenisKlien = form.querySelector('#jenis_klien');

    const pilihKlien = form.querySelector('#klien_id');

    const sumberKlien = form.querySelectorAll(
        'input[name="sumber_klien"]'
    );

    if (
        !jenisKlien ||
        !pilihKlien ||
        !pilihKlien.dataset.url
    ) return;

    let versiPermintaan = 0;


    /* =========================================
       01. SUMBER KLIEN AKTIF
    ========================================= */

    function sumberAktif() {

        return form.querySelector(
            'input[name="sumber_klien"]:checked'
        )?.value;

    }


    /* =========================================
       02. MUAT DAFTAR KLIEN
    ========================================= */

    async function muatDaftarKlien(klienIdAwal = null) {

        const versi = ++versiPermintaan;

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

            pilihKlien.replaceChildren(
                new Option('-- Pilih Klien --', '')
            );

            if (data.length === 0) {

                pilihKlien.replaceChildren(
                    new Option(
                        '-- Belum Ada Klien Terdaftar --',
                        ''
                    )
                );

                return;

            }

            data.forEach(function (klien) {

                pilihKlien.appendChild(
                    new Option(
                        klien.nama,
                        String(klien.id)
                    )
                );

            });


            // PULIHKAN PILIHAN KLIEN MODE EDIT

            if (klienIdAwal !== null) {

                pilihKlien.value = String(klienIdAwal);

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
       03. PERUBAHAN JENIS KLIEN
    ========================================= */

    jenisKlien.addEventListener('change', function () {

        if (sumberAktif() === 'terdaftar') {

            muatDaftarKlien();

        }

    });


    /* =========================================
       04. PERUBAHAN SUMBER KLIEN
    ========================================= */

    sumberKlien.forEach(function (radio) {

        radio.addEventListener('change', function () {

            if (sumberAktif() === 'terdaftar') {

                muatDaftarKlien();

            } else {

                versiPermintaan++;

                pilihKlien.replaceChildren(
                    new Option('-- Pilih Klien --', '')
                );

                pilihKlien.disabled = true;

            }

        });

    });


    /* =========================================
       05. PEMULIHAN KLIEN MODE EDIT
    ========================================= */

    document.addEventListener(
        'estimasi:muat-klien',
        function (event) {

            const klien = event.detail?.klien;

            if (!klien) return;

            if (klien.sumber_klien !== 'terdaftar') {

                versiPermintaan++;

                return;

            }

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
       06. INISIALISASI
    ========================================= */

    if (sumberAktif() === 'terdaftar') {

        muatDaftarKlien(
            pilihKlien.value || null
        );

    }

});
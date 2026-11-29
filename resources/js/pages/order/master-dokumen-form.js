import Swal from 'sweetalert2';


function initMasterDokumenForm() {

    /* =========================================
       01. IDENTIFIKASI ELEMEN
    ========================================= */

    const form = document.getElementById(
        'masterDokumenForm'
    );

    if (!form) return;

    const namaDokumen = document.getElementById(
        'mdfNamaDokumen'
    );

    const singkatan = document.getElementById(
        'mdfSingkatan'
    );

    const satuan = document.getElementById(
        'mdfSatuan'
    );

    const tombolSimpan = document.getElementById(
        'mdfBtnSimpan'
    );

    if (
        !namaDokumen ||
        !singkatan ||
        !satuan ||
        !tombolSimpan
    ) {
        return;
    }


    /* =========================================
       02. STATUS FORMULIR
    ========================================= */

    const mode = form.dataset.mode;

    const modeEdit = mode === 'edit';

    const teksTombolAwal =
        tombolSimpan.textContent.trim();

    let sedangKonfirmasi = false;

    let sedangMenyimpan = false;


    /* =========================================
       03. NORMALISASI INPUT
    ========================================= */

    function normalisasiInput() {

        namaDokumen.value = namaDokumen.value
            .trim()
            .replace(/\s+/g, ' ');

        singkatan.value = singkatan.value.trim();

    }


    /* =========================================
       04. VALIDASI FORMULIR
    ========================================= */

    function validasiFormulir() {

        if (namaDokumen.value.trim() === '') {

            return {
                pesan: 'Nama dokumen wajib diisi.',
                elemen: namaDokumen
            };

        }

        if (namaDokumen.value.length > 255) {

            return {
                pesan: 'Nama dokumen maksimal 255 karakter.',
                elemen: namaDokumen
            };

        }

        if (singkatan.value.length > 100) {

            return {
                pesan: 'Singkatan maksimal 100 karakter.',
                elemen: singkatan
            };

        }

        const satuanValid = [
            'lembar',
            'berkas',
            'buah'
        ];

        if (!satuanValid.includes(satuan.value)) {

            return {
                pesan: 'Silakan pilih satuan dokumen.',
                elemen: satuan
            };

        }

        return null;

    }


    /* =========================================
       05. NORMALISASI SAAT BLUR
    ========================================= */

    namaDokumen.addEventListener('blur', function () {

        namaDokumen.value = namaDokumen.value
            .trim()
            .replace(/\s+/g, ' ');

    });

    singkatan.addEventListener('blur', function () {

        singkatan.value = singkatan.value.trim();

    });


    /* =========================================
       06. KONFIRMASI PENYIMPANAN
    ========================================= */

    async function konfirmasiPenyimpanan() {

        return Swal.fire({

            icon: 'question',

            title: modeEdit
                ? 'Simpan Perubahan?'
                : 'Simpan Master Dokumen?',

            text: modeEdit
                ? `Perubahan dokumen "${namaDokumen.value}" akan disimpan.`
                : `Dokumen "${namaDokumen.value}" akan ditambahkan ke Master Dokumen.`,

            showCancelButton: true,

            confirmButtonText: modeEdit
                ? 'Ya, Simpan Perubahan'
                : 'Ya, Simpan',

            cancelButtonText: 'Batal',

            confirmButtonColor: '#303658',

            cancelButtonColor: '#64748b',

            reverseButtons: true,

            focusCancel: true,

            allowOutsideClick: false

        });

    }


    /* =========================================
       07. PROSES SUBMIT FORMULIR
    ========================================= */

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (
            sedangKonfirmasi ||
            sedangMenyimpan
        ) {
            return;
        }

        normalisasiInput();

        const kesalahan = validasiFormulir();

        if (kesalahan) {

            sedangKonfirmasi = true;

            try {

                await Swal.fire({

                    icon: 'warning',

                    title: 'Data Belum Lengkap',

                    text: kesalahan.pesan,

                    confirmButtonColor: '#303658'

                });

            } finally {

                sedangKonfirmasi = false;

                kesalahan.elemen.focus();

            }

            return;

        }

        if (!form.reportValidity()) {
            return;
        }

        sedangKonfirmasi = true;

        tombolSimpan.disabled = true;

        try {

            const hasil = await konfirmasiPenyimpanan();

            if (!hasil.isConfirmed) {
                return;
            }

            normalisasiInput();

            if (
                validasiFormulir() ||
                !form.reportValidity()
            ) {
                return;
            }

            sedangMenyimpan = true;

            tombolSimpan.disabled = true;

            tombolSimpan.textContent =
                'Sedang Menyimpan...';

            HTMLFormElement.prototype.submit.call(form);

        } catch (error) {

            sedangMenyimpan = false;

            console.error(
                'Kesalahan penyimpanan Master Dokumen:',
                error
            );

            await Swal.fire({

                icon: 'error',

                title: 'Terjadi Kesalahan',

                text: 'Periksa kembali data sebelum mencoba menyimpan.',

                confirmButtonColor: '#303658'

            });

        } finally {

            sedangKonfirmasi = false;

            if (!sedangMenyimpan) {

                tombolSimpan.disabled = false;

                tombolSimpan.textContent =
                    teksTombolAwal;

            }

        }

    });


    /* =========================================
       08. PEMULIHAN STATUS FORMULIR
    ========================================= */

    window.addEventListener('pageshow', function (event) {

        if (event.persisted) {

            sedangKonfirmasi = false;

            sedangMenyimpan = false;

            tombolSimpan.disabled = false;

            tombolSimpan.textContent =
                teksTombolAwal;

        }

    });

}


/* =========================================
   09. INISIALISASI
========================================= */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initMasterDokumenForm
    );

} else {

    initMasterDokumenForm();

}
/* =========================================
   BUAT ORDER - PEMULIHAN ESTIMASI ASAL
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formBuatOrder');

if (!form) {
    return;
}

const modeEdit = form.dataset.mode === 'edit';

const sumberData = document.getElementById(
    modeEdit
        ? 'orderDataEdit'
        : 'orderDataEstimasiAsal'
);

if (!sumberData) {
    return;
}

    /* =========================================
       01. BACA DATA ESTIMASI ASAL
    ========================================= */

    let data;

    try {

        data = JSON.parse(sumberData.textContent);

    } catch (error) {

        console.error(
    'Data pemulihan Order tidak valid.',
    error
);

        return;

    }


    /* =========================================
       02. FUNGSI PENGIRIMAN EVENT
    ========================================= */

    function kirimEvent(nama, detail) {

        document.dispatchEvent(
            new CustomEvent(nama, { detail })
        );

    }


    /* =========================================
       03. PEMULIHAN DATA ESTIMASI ASAL
    ========================================= */

    queueMicrotask(function () {

        // IDENTITAS KLIEN

        kirimEvent('estimasi:muat-klien', {
            klien: data.klien || {}
        });


        // DAFTAR LAYANAN

        kirimEvent('estimasi:muat-layanan', {
            layanan: data.layanan || []
        });


        // DATA OBJEK

        kirimEvent('estimasi:muat-objek', {
            objek: data.objek || []
        });


        // RINCIAN BIAYA

        kirimEvent('estimasi:muat-rincian', {
            rincian: data.rincian || []
        });


        // KOMPONEN PAJAK

        kirimEvent('estimasi:muat-pajak', {
            pajak: data.pajak || []
        });


        console.log(
            'Event pemulihan Estimasi asal telah dikirim.'
        );

    });

});
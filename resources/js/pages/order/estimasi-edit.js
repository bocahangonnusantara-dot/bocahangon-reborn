
/* =========================================
   ESTIMASI BIAYA - MODE EDIT
   MEMULIHKAN DATA DARI DATABASE
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formEstimasiBiaya');
    const sumberData = document.getElementById('estimasiDataEdit');

    if (!form || form.dataset.mode !== 'edit' || !sumberData) {
        return;
    }

    let data;

    try {
        data = JSON.parse(sumberData.textContent);
    } catch (error) {
        console.error('Data estimasi Edit tidak valid.', error);
        return;
    }

    function kirimEvent(nama, detail) {
        document.dispatchEvent(
            new CustomEvent(nama, { detail })
        );
    }

    // Pemulihan harus dilakukan setelah modul-modul
    // lain selesai memasang event listener.
    queueMicrotask(function () {

        // 1. Identitas klien
        kirimEvent('estimasi:muat-klien', {
            klien: data.klien || {}
        });

        // 2. Layanan terlebih dahulu
        kirimEvent('estimasi:muat-layanan', {
            layanan: data.layanan || []
        });

        // 3. Objek setelah layanan
        kirimEvent('estimasi:muat-objek', {
            objek: data.objek || []
        });

        // 4. Pengaturan rincian biaya
        kirimEvent('estimasi:muat-rincian', {
            rincian: data.rincian || []
        });

        // 5. Pajak paling akhir
        kirimEvent('estimasi:muat-pajak', {
            pajak: data.pajak || []
        });

        console.log('Data estimasi berhasil dimuat ke formulir Edit.');
    });

});

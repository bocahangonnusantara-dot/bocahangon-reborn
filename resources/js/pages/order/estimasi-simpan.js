import Swal from 'sweetalert2';
/* =========================================
   ESTIMASI BIAYA - PENGUMPUL DATA
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formEstimasiBiaya');

    if (!form) return;
    /* =========================================
   IDENTIFIKASI MODE TAMBAH / EDIT
========================================= */

const modeEstimasi = form.dataset.mode || 'create';

const estimasiId = form.dataset.estimasiId || '';

const sedangEdit = modeEstimasi === 'edit';

    // Data sementara dari Poin 3, 4, 5, dan 6
    let daftarLayanan = [];
    let daftarObjek = [];
    let daftarBiaya = [];
    let daftarPajak = [];

    // POIN 3 - LAYANAN
    document.addEventListener(
        'estimasi:layanan-berubah',
        function (event) {
            daftarLayanan = event.detail?.layanan || [];
        }
    );

    // POIN 4 - DATA OBJEK
    document.addEventListener(
        'estimasi:objek-berubah',
        function (event) {
            daftarObjek = event.detail?.objek || [];
        }
    );

    // POIN 5 - RINCIAN BIAYA
    document.addEventListener(
        'estimasi:biaya-berubah',
        function (event) {
            daftarBiaya = event.detail?.biaya || [];
        }
    );

    // POIN 5 - PAJAK
    document.addEventListener(
        'estimasi:pajak-berubah',
        function (event) {
            daftarPajak = event.detail?.pajak || [];
        }
    );

    // SEMENTARA: MENCEGAH FORM TERKIRIM
    form.addEventListener('submit', async function (event) {

        event.preventDefault();
        if (sedangEdit && !estimasiId) {
    await Swal.fire({
        icon: 'error',
        title: 'ID Estimasi Tidak Ditemukan',
        text: 'Data estimasi yang akan diedit tidak valid.'
    });

    return;
}

        const dataEstimasi = {

            nomor_estimasi:
                document.getElementById('nomor_estimasi')?.value || '',

            tanggal_estimasi:
                document.getElementById('tanggal_estimasi')?.value || '',

            dibuat_oleh:
                document.getElementById('dibuat_oleh')?.value || '',

            sumber_klien:
                document.querySelector(
                    'input[name="sumber_klien"]:checked'
                )?.value || '',

            jenis_klien:
                document.getElementById('jenis_klien')?.value || '',

            klien_id:
                document.getElementById('klien_id')?.value || null,

            nama_klien:
                document.getElementById('nama_klien_manual')?.value || '',

            kontak_klien:
                document.getElementById('kontak_klien_manual')?.value || '',

            email_klien:
                document.getElementById('email_klien_manual')?.value || '',

            alamat_klien:
                document.getElementById('alamat_klien_manual')?.value || '',

            layanan: daftarLayanan,
            objek: daftarObjek,
            rincian: daftarBiaya,
            pajak: daftarPajak
        };

        console.log('DATA ESTIMASI BIAYA:', dataEstimasi);

console.log(
    'NILAI PERNAH BPHTB:',
    dataEstimasi.pajak
        .filter(item => item.jenis === 'bphtb')
        .map(item => ({
            pernah: item.pernah,
            tipe: typeof item.pernah
        }))
);


        


const tombolSimpan = document.getElementById(
    'estimasiSimpanEstimasi'
);

try {
    if (tombolSimpan) {
        tombolSimpan.disabled = true;
        tombolSimpan.textContent = 'Memeriksa Data...';
    }

    const urlSimpan = sedangEdit
    ? `/order/estimasi-biaya/${encodeURIComponent(estimasiId)}`
    : '/order/estimasi-biaya';

const metodeSimpan = sedangEdit ? 'PUT' : 'POST';

const response = await fetch(
    urlSimpan,
    {
        method: metodeSimpan,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': form.querySelector(
                    'input[name="_token"]'
                )?.value || ''
            },
            credentials: 'same-origin',
            body: JSON.stringify(dataEstimasi)
        }
    );

    const hasil = await response.json();

    console.log('STATUS HTTP:', response.status);
    console.log('RESPONS CONTROLLER:', hasil);


console.log(
    'DETAIL OBJEK:',
    JSON.stringify(hasil.data?.objek, null, 2)
);

console.log(
    'DETAIL RINCIAN:',
    JSON.stringify(hasil.data?.rincian, null, 2)
);

console.log(
    'DETAIL PAJAK:',
    JSON.stringify(hasil.data?.pajak, null, 2)
);


    console.log('DETAIL DATA ESTIMASI:', JSON.stringify(hasil.data, null, 2));
    if (!response.ok) {
        if (response.status === 422) {
            console.table(hasil.errors || {});
        }

        throw new Error(
            hasil.message || 'Validasi data gagal.'
        );
    }

    
await Swal.fire({
    icon: 'success',
    title: sedangEdit
    ? 'Perubahan Estimasi Berhasil Disimpan'
    : 'Estimasi Biaya Berhasil Disimpan',
    html: `
        <p>Data estimasi biaya berhasil disimpan ke database.</p>
        <p><strong>Nomor Estimasi:</strong><br>
        ${hasil.estimasi.nomor_estimasi}</p>
    `,
    confirmButtonText: 'OK',
    confirmButtonColor: '#30365f'
});


} catch (error) {
    console.error('GAGAL MENGIRIM ESTIMASI:', error);

    await Swal.fire({
        icon: 'error',
        title: 'Validasi Estimasi Gagal',
        text: error.message,
        confirmButtonText: 'OK',
        confirmButtonColor: '#30365f'
    });

} finally {
    if (tombolSimpan) {
        tombolSimpan.disabled = false;
        tombolSimpan.textContent = sedangEdit
    ? 'Simpan Perubahan'
    : 'Simpan Estimasi Biaya';
    }
}




    });

});

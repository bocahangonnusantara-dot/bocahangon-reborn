
import Swal from 'sweetalert2';
import flatpickr from 'flatpickr';

/* =========================================
   FORMULIR BUAT SERAH TERIMA
========================================= */

/* =========================================
   FORMULIR BUAT DAN EDIT SERAH TERIMA
========================================= */

export function initSerahTerimaForm(mode = 'buat') {

    const modeEdit = mode === 'edit';

    const formId = modeEdit
        ? 'formEditSerahTerima'
        : 'formBuatSerahTerima';

    const form = document.getElementById(formId);

    if (!form) return;


    /* =========================================
       01. ELEMEN FORMULIR
    ========================================= */

    const el = id => document.getElementById(id);

    const tanggal = el('stTanggal');

    const panelOrder = el('stPanelOrder');
    const panelTanpaOrder = el('stPanelTanpaOrder');
    const panelKlien = el('stPanelKlienTerdaftar');

    const cariOrder = el('stCariOrder');
    const orderId = el('stOrderId');

    const sumberKlien = el('stSumberKlien');
    const jenisKlien = el('stJenisKlien');
    const klienId = el('stKlienId');

    const namaKlien = el('stNamaKlien');
    const kontakKlien = el('stKontakKlien');
    const alamatKlien = el('stAlamatKlien');

    const diserahkanOleh = el('stDiserahkanOleh');
    const diterimaOleh = el('stDiterimaOleh');

    const namaDokumen = el('stNamaDokumen');
    const cariMasterDokumen =
    el('stCariMasterDokumen');

const statusMasterDokumen =
    el('stStatusMasterDokumen');

const tombolTambahMasterDokumen =
    el('stTambahMasterDokumen');
    const nomorDokumen = el('stNomorDokumen');
    const atasNama = el('stAtasNama');
    const jenisDokumen = el('stJenisDokumen');
    const jumlahDokumen = el('stJumlahDokumen');
    const satuanDokumen = el('stSatuanDokumen');
    const keteranganDokumen = el('stKeteranganDokumen');

    const tombolTambah = el('stTambahDokumen');
    const tombolBatalEdit = el('stBatalEditDokumen');

    const tabelDokumen = el('stTabelDokumen');
    const totalDokumen = el('stTotalDokumen');
    const dataDokumen = el('stDataDokumen');

    const validasiForm = el('stValidasiForm');
    const tombolSimpan = el('stSimpan');
    // ELEMEN KHUSUS FORM EDIT

const elemenDataAwal = modeEdit
    ? el('stDataAwal')
    : null;

const versiData = modeEdit
    ? el('stVersiData')
    : null;

const alasanPerubahan = modeEdit
    ? el('stAlasanPerubahan')
    : null;

    const radioPenyerahan = form.querySelectorAll(
        'input[name="sumber_penyerahan"]'
    );

    const radioPilihanKlien = form.querySelectorAll(
        'input[name="pilihan_klien"]'
    );


    /* =========================================
       02. VARIABEL FORMULIR
    ========================================= */
    // DATA AWAL KHUSUS FORM EDIT

let dataAwal = null;

if (modeEdit) {

    try {

        if (
            !elemenDataAwal ||
            !versiData ||
            !alasanPerubahan
        ) {

            throw new Error(
                'Elemen Form Edit tidak lengkap.'
            );

        }

        dataAwal = JSON.parse(
            elemenDataAwal.textContent
        );

        if (
            !dataAwal ||
            typeof dataAwal !== 'object' ||
            !Number.isInteger(dataAwal.id) ||
            dataAwal.id < 1 ||
            !Array.isArray(dataAwal.dokumen)
        ) {

            throw new Error(
                'Struktur data awal tidak sesuai.'
            );

        }

        if (
            !/^[a-f0-9]{64}$/i.test(
                versiData.value.trim()
            )
        ) {

            throw new Error(
                'Versi data tidak valid.'
            );

        }

    } catch (error) {

        console.error(
            'Gagal membaca data awal Serah Terima:',
            error
        );

        tombolSimpan.disabled = true;

        validasiForm.textContent =
            'Data awal Serah Terima tidak dapat dimuat. Silakan muat ulang halaman.';

        validasiForm.classList.remove(
            'st-validation-success'
        );

        validasiForm.classList.add(
            'st-validation-error'
        );

        return;

    }

}

    const daftarOrder = Array.from(
        orderId.options
    ).filter(option => option.value !== '');

    let daftarKlien = [];

    // DAFTAR RINCIAN DOKUMEN

let daftarDokumen = modeEdit
    ? dataAwal.dokumen.map(function (dokumen) {

        return { ...dokumen };

    })
    : [];
// REFERENSI MASTER DOKUMEN

let daftarMasterDokumen = [];

let sedangMemuatMasterDokumen = false;

let masterDokumenSiap = false;

let sedangMenambahMasterDokumen = false;
    let indexEdit = null;

    let versiPermintaan = 0;

    let controllerKlien = null;

    let sedangMemuatKlien = false;


    // Diaktifkan setelah backend store() selesai.

    const penyimpananAktif = true;

let sedangMenyimpan = false;

let sedangKonfirmasi = false;

let formulirTerkunci = false;


    const sumberDokumen = el('stSumberDokumen');
    const dokumenAsal = el('stDokumenAsal');
    const referensiAsal = JSON.parse(el('stReferensiAsal').textContent);
    const teks = v => String(v ?? '').trim();
    function cocokAsal(d) {
        if (!namaKlien.value.trim() || !tanggal.value || d.tanggal_tanda_terima > tanggal.value) return false;
        if (d.order_pekerjaan_id && String(d.order_pekerjaan_id) !== orderId.value) return false;
        const id = sumberKlien.value === 'order' ? orderId.selectedOptions[0]?.dataset.klienId : sumberKlien.value === 'terdaftar' ? klienId.value : '';
        if (teks(d.klien_id) || teks(id)) return !!id && String(d.klien_id) === String(id) && d.jenis_klien === jenisKlien.value;
        return teks(d.jenis_klien) === jenisKlien.value && teks(d.nama_klien).toLowerCase() === teks(namaKlien.value).toLowerCase() && teks(d.kontak_klien) === teks(kontakKlien.value) && teks(d.alamat_klien) === teks(alamatKlien.value);
    }
    function sisaAsal(d, abaikan = indexEdit) {
        return Number(d.sisa) - daftarDokumen.reduce((n,r,i)=> n + (i !== abaikan && String(r.tanda_terima_dokumen_id) === String(d.id) ? Number(r.jumlah) : 0),0);
    }
    function refreshAsal() {
        const lama = dokumenAsal.value;
        dokumenAsal.replaceChildren(new Option('-- Pilih dokumen --',''));
        referensiAsal.filter(d=>cocokAsal(d) && sisaAsal(d)>0).forEach(d=>dokumenAsal.add(new Option(`${d.nomor_tanda_terima} | ${d.nama_dokumen} | ${d.nomor_dokumen ?? '-'} | Sisa ${sisaAsal(d)} ${d.satuan}`,String(d.id))));
        dokumenAsal.value = lama;
        el('stSisaDokumen').textContent = dokumenAsal.options.length > 1 ? 'Pilih dokumen yang akan dikembalikan.' : 'Tidak ada dokumen tersedia untuk identitas dan tanggal ini.';
    }
    function aturSumberDokumen() {
        const asal = sumberDokumen.value === 'tanda_terima';
        tampilkanPanel(el('stPanelAsal'),asal);
        tampilkanPanel(el('stPanelMaster'),!asal);
        nomorDokumen.readOnly = atasNama.readOnly = asal;
        jenisDokumen.disabled = satuanDokumen.disabled = asal;
        refreshAsal();
    }
    sumberDokumen.addEventListener('change',()=>{resetInputDokumen();aturSumberDokumen();});
    dokumenAsal.addEventListener('change',()=>{
        const d=referensiAsal.find(x=>String(x.id)===dokumenAsal.value);
        nomorDokumen.value=d?.nomor_dokumen ?? ''; atasNama.value=d?.atas_nama ?? ''; jenisDokumen.value=d?.jenis_dokumen ?? ''; satuanDokumen.value=d?.satuan ?? ''; jumlahDokumen.value='1';
        perbaruiValidasi();
    });
    /* =========================================
       03. FORMAT TANGGAL
    ========================================= */

    flatpickr(tanggal, {

    dateFormat: 'Y-m-d',

    altInput: true,

    altFormat: 'd-m-Y',

    allowInput: false,

    disableMobile: true,
    maxDate: tanggal.getAttribute("max"),

    ...(modeEdit ? {

        minDate: tanggal.getAttribute('min'),

        maxDate: tanggal.getAttribute('max')

    } : {}),

    onChange: function () {

        perbaruiValidasi();

    }

});


    /* =========================================
       04. FUNCTION BANTUAN
    ========================================= */

    function tampilkanPanel(element, tampil) {

        element.classList.toggle(
            'st-hidden',
            !tampil
        );

    }


    function penyerahanAktif() {

        return form.querySelector(
            'input[name="sumber_penyerahan"]:checked'
        )?.value;

    }


    function pilihanKlienAktif() {

        return form.querySelector(
            'input[name="pilihan_klien"]:checked'
        )?.value;

    }


    function kosongkanIdentitas() {

        namaKlien.value = '';

        kontakKlien.value = '';

        alamatKlien.value = '';

    }


    function aturIdentitasManual(manual) {

        namaKlien.readOnly = !manual;

        kontakKlien.readOnly = !manual;

        alamatKlien.readOnly = !manual;

    }


    function isiIdentitas(data) {

        namaKlien.value = data.nama ?? '';

        kontakKlien.value = data.kontak ?? '';

        alamatKlien.value = data.alamat ?? '';

    }


    function batalkanPermintaanKlien() {

        versiPermintaan++;

        if (controllerKlien) {

            controllerKlien.abort();

            controllerKlien = null;

        }

        sedangMemuatKlien = false;

    }


    function resetPilihanKlien() {

        batalkanPermintaanKlien();

        daftarKlien = [];

        klienId.replaceChildren(
            new Option('-- Pilih Klien --', '')
        );

        klienId.disabled = true;

        klienId.required = false;

    }


    function normalisasiPencarian(nilai) {

        return String(nilai ?? '')
            .trim()
            .toLowerCase();

    }


    /* =========================================
       05. LIVE SEARCH ORDER PEKERJAAN
    ========================================= */

    function filterDaftarOrder() {

        const kataKunci = normalisasiPencarian(
            cariOrder.value
        );

        const orderTerpilih = orderId.value;

        orderId.replaceChildren(
            new Option(
                '-- Pilih Order Pekerjaan --',
                ''
            )
        );

        let jumlahHasil = 0;

        daftarOrder.forEach(function (option) {

            const teks = normalisasiPencarian(
                option.textContent
            );

            if (
                teks.includes(kataKunci) ||
                option.value === orderTerpilih
            ) {

                orderId.appendChild(
                    option.cloneNode(true)
                );

                jumlahHasil++;

            }

        });

        orderId.value = orderTerpilih;

        if (jumlahHasil === 0) {

            orderId.replaceChildren(
                new Option(
                    '-- Order Tidak Ditemukan --',
                    ''
                )
            );

        }

        perbaruiValidasi();

    }


    cariOrder.addEventListener(
        'input',
        filterDaftarOrder
    );


    /* =========================================
       06. IDENTITAS KLIEN DARI ORDER
    ========================================= */

    function tampilkanIdentitasOrder() {

        kosongkanIdentitas();

        jenisKlien.value = '';

        const option =
            orderId.options[orderId.selectedIndex];

        if (!option || !option.value) {

            perbaruiValidasi();

            return;

        }

        isiIdentitas({

            nama: option.dataset.nama,

            kontak: option.dataset.kontak,

            alamat: option.dataset.alamat

        });

        jenisKlien.value =
            option.dataset.jenis ?? '';

        perbaruiValidasi();

    }


    orderId.addEventListener(
        'change',
        tampilkanIdentitasOrder
    );


    /* =========================================
       07. AMBIL KLIEN TERDAFTAR
    ========================================= */

    async function muatDaftarKlien(pertahankanDataAwal = false) {

    const inisialisasiEdit =
        modeEdit &&
        pertahankanDataAwal === true &&
        dataAwal.sumber_klien === 'terdaftar';

    const idKlienAwal = inisialisasiEdit
        ? String(dataAwal.klien_id ?? '')
        : '';

    resetPilihanKlien();

    if (!inisialisasiEdit) {

        kosongkanIdentitas();

    }
        if (!jenisKlien.value) {

            perbaruiValidasi();

            return;

        }

        const versi = versiPermintaan;

        controllerKlien = new AbortController();

        sedangMemuatKlien = true;

        klienId.replaceChildren(
            new Option(
                '-- Memuat Data Klien --',
                ''
            )
        );

        perbaruiValidasi();

        try {

            const url = new URL(
                klienId.dataset.url,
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

                credentials: 'same-origin',

                cache: 'no-store',

                signal: controllerKlien.signal

            });

            if (!response.ok) {

                throw new Error(
                    'Gagal mengambil data Klien.'
                );

            }

            const data = await response.json();

            if (
                versi !== versiPermintaan ||
                sumberKlien.value !== 'terdaftar'
            ) {

                return;

            }

            if (!Array.isArray(data)) {

                throw new Error(
                    'Format data Klien tidak sesuai.'
                );

            }

            daftarKlien = data;

            klienId.replaceChildren(
                new Option('-- Pilih Klien --', '')
            );

            if (daftarKlien.length === 0) {

                klienId.replaceChildren(
                    new Option(
                        '-- Belum Ada Klien Terdaftar --',
                        ''
                    )
                );

                return;

            }

            daftarKlien.forEach(function (klien) {

                klienId.appendChild(
                    new Option(
                        klien.nama,
                        String(klien.id)
                    )
                );

            });
            // PILIH KLIEN EXISTING PADA INISIALISASI EDIT

if (inisialisasiEdit) {

    const klienExisting = daftarKlien.find(
        item => String(item.id) === idKlienAwal
    );

    if (klienExisting) {

        klienId.value = idKlienAwal;

        // Pertahankan snapshot identitas Serah Terima.

        namaKlien.value =
            dataAwal.nama_klien ?? '';

        kontakKlien.value =
            dataAwal.kontak_klien ?? '';

        alamatKlien.value =
            dataAwal.alamat_klien ?? '';

    } else {

        klienId.value = '';

        console.warn(
            'Klien existing tidak ditemukan dalam referensi Klien.'
        );

    }

}

        } catch (error) {

            if (
                error.name === 'AbortError' ||
                versi !== versiPermintaan
            ) {

                return;

            }

            console.error(
                'Referensi Klien Serah Terima:',
                error
            );

            klienId.replaceChildren(
                new Option(
                    '-- Gagal Memuat Data Klien --',
                    ''
                )
            );

        } finally {

            if (versi === versiPermintaan) {

                sedangMemuatKlien = false;

                controllerKlien = null;

                klienId.disabled =
                    daftarKlien.length === 0;

                klienId.required = true;

                perbaruiValidasi();

            }

        }

    }


    /* =========================================
       08. IDENTITAS KLIEN TERDAFTAR
    ========================================= */

    klienId.addEventListener('change', function () {

        kosongkanIdentitas();

        const klien = daftarKlien.find(
            item => String(item.id) === klienId.value
        );

        if (klien) {

            isiIdentitas(klien);

        }

        perbaruiValidasi();

    });


    jenisKlien.addEventListener('change', function () {

        if (sumberKlien.value === 'terdaftar') {

            muatDaftarKlien();

        } else {

            perbaruiValidasi();

        }

    });


    /* =========================================
       09. SUMBER PENERIMAAN DOKUMEN
    ========================================= */

    function aturSumberPenyerahan() {

        resetPilihanKlien();

        kosongkanIdentitas();

        jenisKlien.value = '';

        const denganOrder =
            penyerahanAktif() === 'dengan_order';

        tampilkanPanel(
            panelOrder,
            denganOrder
        );

        tampilkanPanel(
            panelTanpaOrder,
            !denganOrder
        );

        orderId.disabled = !denganOrder;

        orderId.required = denganOrder;

        radioPilihanKlien.forEach(function (radio) {

            radio.disabled = denganOrder;

        });

        if (denganOrder) {

            sumberKlien.value = 'order';

            jenisKlien.disabled = true;

            jenisKlien.required = false;

            tampilkanPanel(panelKlien, false);

            aturIdentitasManual(false);

            tampilkanIdentitasOrder();

        } else {

            orderId.value = '';

            cariOrder.value = '';

            filterDaftarOrder();

            aturPilihanKlien();

        }

        perbaruiValidasi();

    }


    /* =========================================
       10. PILIHAN KLIEN TANPA ORDER
    ========================================= */

    function aturPilihanKlien() {

        resetPilihanKlien();

        kosongkanIdentitas();

        jenisKlien.value = '';

        jenisKlien.disabled = false;

        jenisKlien.required = true;

        const terdaftar =
            pilihanKlienAktif() === 'terdaftar';

        sumberKlien.value = terdaftar
            ? 'terdaftar'
            : 'manual';

        tampilkanPanel(
            panelKlien,
            terdaftar
        );

        aturIdentitasManual(!terdaftar);

        perbaruiValidasi();

    }

/* =========================================
   10.1. INISIALISASI IDENTITAS FORM EDIT
========================================= */

function inisialisasiIdentitasEdit() {

    const denganOrder =
        dataAwal.sumber_penyerahan === 'dengan_order';

    const terdaftar =
        dataAwal.sumber_klien === 'terdaftar';

    const manual =
        dataAwal.sumber_klien === 'manual';


    // SUMBER PENERIMAAN

    radioPenyerahan.forEach(function (radio) {

        radio.checked =
            radio.value === dataAwal.sumber_penyerahan;

    });


    // PANEL SUMBER PENERIMAAN

    tampilkanPanel(
        panelOrder,
        denganOrder
    );

    tampilkanPanel(
        panelTanpaOrder,
        !denganOrder
    );


    // ORDER PEKERJAAN

    orderId.disabled = !denganOrder;

    orderId.required = denganOrder;

    orderId.value = denganOrder
        ? String(dataAwal.order_pekerjaan_id ?? '')
        : '';


    // PILIHAN SUMBER IDENTITAS KLIEN

    radioPilihanKlien.forEach(function (radio) {

        radio.disabled = denganOrder;

        radio.checked = denganOrder
            ? radio.value === 'terdaftar'
            : radio.value === dataAwal.sumber_klien;

    });


    // SUMBER DAN JENIS KLIEN

    sumberKlien.value =
        dataAwal.sumber_klien;

    jenisKlien.value =
        dataAwal.jenis_klien ?? '';

    jenisKlien.disabled = denganOrder;

    jenisKlien.required = !denganOrder;


    // PANEL KLIEN TERDAFTAR

    tampilkanPanel(
        panelKlien,
        terdaftar
    );

    klienId.disabled = !terdaftar;

    klienId.required = terdaftar;

    klienId.value = terdaftar
        ? String(dataAwal.klien_id ?? '')
        : '';


    // PERTAHANKAN SNAPSHOT IDENTITAS KLIEN

    namaKlien.value =
        dataAwal.nama_klien ?? '';

    kontakKlien.value =
        dataAwal.kontak_klien ?? '';

    alamatKlien.value =
        dataAwal.alamat_klien ?? '';


    // STATUS EDITABILITAS IDENTITAS

aturIdentitasManual(manual);


// MUAT REFERENSI KLIEN TERDAFTAR

if (terdaftar) {

    muatDaftarKlien(true);

}

}
    radioPenyerahan.forEach(function (radio) {

        radio.addEventListener(
            'change',
            aturSumberPenyerahan
        );

    });


    radioPilihanKlien.forEach(function (radio) {

        radio.addEventListener(
            'change',
            aturPilihanKlien
        );

    });

/* =========================================
   10A. AMBIL REFERENSI MASTER DOKUMEN
========================================= */

async function muatMasterDokumen() {

    if (sedangMemuatMasterDokumen) return false;

    sedangMemuatMasterDokumen = true;

    masterDokumenSiap = false;

    namaDokumen.disabled = true;

    cariMasterDokumen.disabled = true;

    namaDokumen.replaceChildren(
        new Option(
            '-- Memuat Master Dokumen --',
            ''
        )
    );

    statusMasterDokumen.textContent =
        'Sedang memuat referensi Master Dokumen...';

    perbaruiValidasi();

    try {

        const response = await fetch(
            namaDokumen.dataset.url,
            {
                method: 'GET',

                headers: {
                    'Accept': 'application/json'
                },

                credentials: 'same-origin',

                cache: 'no-store'
            }
        );

        if (!response.ok) {

            throw new Error(
                'Gagal mengambil Master Dokumen.'
            );

        }

        const data = await response.json();

        if (!Array.isArray(data)) {

            throw new Error(
                'Format Master Dokumen tidak sesuai.'
            );

        }

        daftarMasterDokumen = data;

masterDokumenSiap = true;

filterMasterDokumen();

return true;

    } catch (error) {

        console.error(
            'Referensi Master Dokumen:',
            error
        );

        daftarMasterDokumen = [];

        masterDokumenSiap = false;

        namaDokumen.replaceChildren(
            new Option(
                '-- Gagal Memuat Master Dokumen --',
                ''
            )
        );

        statusMasterDokumen.textContent =
            'Referensi Master Dokumen gagal dimuat.';

        return false;

    } finally {

        sedangMemuatMasterDokumen = false;

        namaDokumen.disabled =
            !masterDokumenSiap ||
            daftarMasterDokumen.length === 0;

       cariMasterDokumen.disabled =
    !masterDokumenSiap;

tombolTambahMasterDokumen.disabled =
    !masterDokumenSiap ||
    sedangMenambahMasterDokumen ||
    sedangMenyimpan ||
    formulirTerkunci;

perbaruiValidasi();

    }

}
/* =========================================
   10B. LIVE SEARCH MASTER DOKUMEN
========================================= */

function filterMasterDokumen() {

    if (!masterDokumenSiap) return;

    const kataKunci = normalisasiPencarian(
        cariMasterDokumen.value
    );

    const dokumenTerpilih = namaDokumen.value;

    namaDokumen.replaceChildren(
        new Option(
            '-- Pilih Nama Dokumen --',
            ''
        )
    );

    let jumlahHasil = 0;

    daftarMasterDokumen.forEach(function (dokumen) {

        const nama = normalisasiPencarian(
            dokumen.nama_dokumen
        );

        const singkatan = normalisasiPencarian(
            dokumen.singkatan
        );

        const id = String(dokumen.id);

        if (
            nama.includes(kataKunci) ||
            singkatan.includes(kataKunci) ||
            id === dokumenTerpilih
        ) {

            const label = dokumen.singkatan
                ? dokumen.nama_dokumen +
                  ' (' + dokumen.singkatan + ')'
                : dokumen.nama_dokumen;

            const option = new Option(
                label,
                id
            );

            namaDokumen.appendChild(option);

            jumlahHasil++;

        }

    });

    if (jumlahHasil === 0) {

        namaDokumen.replaceChildren(
            new Option(
                '-- Dokumen Tidak Ditemukan --',
                ''
            )
        );

    }

    namaDokumen.value = dokumenTerpilih;

    statusMasterDokumen.textContent =
        jumlahHasil.toLocaleString('id-ID') +
        ' dari ' +
        daftarMasterDokumen.length.toLocaleString('id-ID') +
        ' referensi dokumen ditampilkan.';

    perbaruiValidasi();

}


cariMasterDokumen.addEventListener(
    'input',
    filterMasterDokumen
);
/* =========================================
   10C. PENGISIAN SATUAN OTOMATIS
========================================= */

function ambilMasterDokumenTerpilih() {

    return daftarMasterDokumen.find(
        function (dokumen) {

            return String(dokumen.id) ===
                namaDokumen.value;

        }
    ) || null;

}


namaDokumen.addEventListener(
    'change',
    function () {

        const masterDokumen =
            ambilMasterDokumenTerpilih();

        satuanDokumen.value = masterDokumen
            ? masterDokumen.satuan_default
            : '';

        perbaruiValidasi();

    }
);
/* =========================================
   10D. FORMULIR QUICK ADD MASTER DOKUMEN
========================================= */

async function bukaFormMasterDokumen() {

    return Swal.fire({

        title: 'Tambah Master Dokumen',

        html: `
            <div class="st-quick-master-form">

                <div class="st-quick-master-field">

                    <label for="stQuickNamaDokumen">
                        Nama Dokumen *
                    </label>

                    <input
                        type="text"
                        id="stQuickNamaDokumen"
                        maxlength="255"
                        placeholder="Masukkan nama dokumen"
                        autocomplete="off">

                </div>

                <div class="st-quick-master-field">

                    <label for="stQuickSingkatan">
                        Singkatan
                    </label>

                    <input
                        type="text"
                        id="stQuickSingkatan"
                        maxlength="100"
                        placeholder="Masukkan singkatan"
                        autocomplete="off">

                </div>

                <div class="st-quick-master-field">

                    <label for="stQuickSatuan">
                        Satuan *
                    </label>

                    <select id="stQuickSatuan">

                        <option value="">
                            -- Pilih Satuan --
                        </option>

                        <option value="lembar">
                            Lembar
                        </option>

                        <option value="berkas">
                            Berkas
                        </option>

                        <option value="buah">
                            Buah
                        </option>

                    </select>

                </div>

            </div>
        `,

        width: 550,

        showCancelButton: true,

        confirmButtonText: 'Simpan Dokumen',

        cancelButtonText: 'Batal',

        confirmButtonColor: '#303658',

        cancelButtonColor: '#64748b',

        focusConfirm: false,

        allowOutsideClick: false,

        didOpen: function () {

            document.getElementById(
                'stQuickNamaDokumen'
            ).focus();

        },

        preConfirm: function () {

            const nama = document.getElementById(
                'stQuickNamaDokumen'
            ).value.trim().replace(/\s+/g, ' ');

            const singkatan = document.getElementById(
                'stQuickSingkatan'
            ).value.trim();

            const satuan = document.getElementById(
                'stQuickSatuan'
            ).value;

            if (!nama) {

                Swal.showValidationMessage(
                    'Nama Dokumen wajib diisi.'
                );

                return false;

            }

            if (
                !['lembar', 'berkas', 'buah']
                    .includes(satuan)
            ) {

                Swal.showValidationMessage(
                    'Satuan wajib dipilih.'
                );

                return false;

            }

            return {

                nama_dokumen: nama,

                singkatan: singkatan || null,

                satuan_default: satuan

            };

        }

    });

}
/* =========================================
   10E. PENYIMPANAN QUICK ADD MASTER DOKUMEN
========================================= */

async function simpanMasterDokumenBaru(data) {

    const csrfToken = form.querySelector(
        'input[name="_token"]'
    )?.value;

    if (!csrfToken) {

        throw new Error(
            'Token keamanan tidak ditemukan.'
        );

    }

    const response = await fetch(
        tombolTambahMasterDokumen.dataset.url,
        {
            method: 'POST',

            headers: {

                'Accept': 'application/json',

                'Content-Type': 'application/json',

                'X-CSRF-TOKEN': csrfToken,

                'X-Requested-With': 'XMLHttpRequest'

            },

            credentials: 'same-origin',

            body: JSON.stringify(data)

        }
    );

    const payload = await response.json()
        .catch(() => null);


    // VALIDASI BACKEND

    if (response.status === 422) {

        const pesan = Object.values(
            payload?.errors || {}
        ).flat().join('\n');

        throw new Error(
            pesan ||
            payload?.message ||
            'Data Master Dokumen tidak valid.'
        );

    }


    // VALIDASI SESI

    if (
        response.status === 419 ||
        response.status === 401
    ) {

        throw new Error(
            'Sesi telah berakhir. Penyimpanan tidak dapat dilanjutkan.'
        );

    }


    // VALIDASI AKSES

    if (response.status === 403) {

        throw new Error(
            'Penyimpanan Master Dokumen tidak diizinkan.'
        );

    }


    // VALIDASI HASIL PENYIMPANAN

    if (
        !response.ok ||
        payload?.success !== true ||
        !payload?.data?.id
    ) {

        throw new Error(
            'Penyimpanan belum dapat dikonfirmasi. ' +
            'Periksa Master Dokumen sebelum mencoba kembali.'
        );

    }

    return payload.data;

}
/* =========================================
   10F. PERBARUI REFERENSI MASTER DOKUMEN
========================================= */

function pilihMasterDokumenBaru(dokumen) {

    const idDokumen = String(dokumen.id);


    // PERIKSA REFERENSI YANG SUDAH ADA

    const indexMaster = daftarMasterDokumen.findIndex(
        function (item) {

            return String(item.id) === idDokumen;

        }
    );


    // PERBARUI ATAU TAMBAHKAN REFERENSI

    if (indexMaster !== -1) {

        daftarMasterDokumen[indexMaster] = dokumen;

    } else {

        daftarMasterDokumen.push(dokumen);

    }


    // URUTKAN BERDASARKAN NAMA DOKUMEN

    daftarMasterDokumen.sort(
        function (a, b) {

            return a.nama_dokumen.localeCompare(
                b.nama_dokumen,
                'id',
                {
                    sensitivity: 'base'
                }
            );

        }
    );


    // RESET PENCARIAN

    cariMasterDokumen.value = '';

    masterDokumenSiap = true;


    // PERBARUI DROPDOWN

    filterMasterDokumen();

    namaDokumen.disabled = false;

    cariMasterDokumen.disabled = false;


    // PILIH DOKUMEN BARU

    namaDokumen.value = idDokumen;


    // ISI SATUAN OTOMATIS

    satuanDokumen.value =
        dokumen.satuan_default;


    // PERBARUI VALIDASI

    perbaruiValidasi();

}
/* =========================================
   10G. AKTIVASI QUICK ADD MASTER DOKUMEN
========================================= */

tombolTambahMasterDokumen.addEventListener(
    'click',
    async function () {

        if (
            sedangMemuatMasterDokumen ||
            !masterDokumenSiap ||
            sedangMenambahMasterDokumen ||
            sedangMenyimpan ||
            sedangKonfirmasi ||
            formulirTerkunci
        ) {

            return;

        }


        // KUNCI PROSES QUICK ADD

        sedangMenambahMasterDokumen = true;

        tombolTambahMasterDokumen.disabled = true;

        perbaruiValidasi();


        try {

            // BUKA FORMULIR POPUP

            const hasil = await bukaFormMasterDokumen();

            if (!hasil.isConfirmed) {

                return;

            }


            // TAMPILKAN PROSES PENYIMPANAN

            Swal.fire({

                title: 'Menyimpan Master Dokumen...',

                text: 'Mohon tunggu sebentar.',

                allowOutsideClick: false,

                allowEscapeKey: false,

                showConfirmButton: false,

                didOpen: function () {

                    Swal.showLoading();

                }

            });


            // SIMPAN KE DATABASE

            const dokumenBaru =
                await simpanMasterDokumenBaru(
                    hasil.value
                );


            // PERBARUI REFERENSI

            pilihMasterDokumenBaru(dokumenBaru);


            // NOTIFIKASI BERHASIL

            await Swal.fire({

                icon: 'success',

                title: 'Master Dokumen Berhasil Ditambahkan',

                text: dokumenBaru.nama_dokumen +
                    ' telah tersimpan dan otomatis dipilih.',

                confirmButtonText: 'OK',

                confirmButtonColor: '#303658'

            });

        } catch (error) {

            console.error(
                'Quick Add Master Dokumen:',
                error
            );

            await Swal.fire({

                icon: 'error',

                title: 'Penyimpanan Tidak Dapat Dilanjutkan',

                text: error.message ||
                    'Periksa Master Dokumen sebelum mencoba kembali.',

                confirmButtonText: 'OK',

                confirmButtonColor: '#303658'

            });

        } finally {

            // BUKA KEMBALI PROSES QUICK ADD

            sedangMenambahMasterDokumen = false;

            tombolTambahMasterDokumen.disabled =
                !masterDokumenSiap ||
                sedangMemuatMasterDokumen ||
                sedangMenyimpan ||
                formulirTerkunci;

            perbaruiValidasi();

        }

    }
);
    /* =========================================
       11. VALIDASI INPUT DOKUMEN
    ========================================= */

   function ambilInputDokumen() {

    if (sumberDokumen.value === 'tanda_terima') {
        const d=referensiAsal.find(x=>String(x.id)===dokumenAsal.value);
        return {sumber_dokumen:'tanda_terima',tanda_terima_dokumen_id:d ? Number(d.id):null,master_dokumen_id:d?.master_dokumen_id ?? null,nama_dokumen:d?.nama_dokumen ?? '',nomor_dokumen:d?.nomor_dokumen ?? '',atas_nama:d?.atas_nama ?? '',jenis_dokumen:d?.jenis_dokumen ?? '',satuan:d?.satuan ?? '',jumlah:Number(jumlahDokumen.value),keterangan:keteranganDokumen.value.trim()};
    }
    const masterDokumen =
        ambilMasterDokumenTerpilih();

    return {

        sumber_dokumen: "hasil_pekerjaan",
        tanda_terima_dokumen_id: null,
        master_dokumen_id: masterDokumen
            ? Number(masterDokumen.id)
            : null,

        nama_dokumen: masterDokumen
            ? masterDokumen.nama_dokumen
            : '',

        nomor_dokumen:
            nomorDokumen.value.trim(),

        atas_nama:
            atasNama.value.trim(),

        jenis_dokumen:
            jenisDokumen.value,

        jumlah:
            Number(jumlahDokumen.value),

        satuan:
            satuanDokumen.value,

        keterangan:
            keteranganDokumen.value.trim()

    };

}

   function validasiInputDokumen(data) {
    if(data.sumber_dokumen==='tanda_terima') {
        const d=referensiAsal.find(x=>Number(x.id)===data.tanda_terima_dokumen_id);
        if(!d || !cocokAsal(d)) return 'Pilih dokumen Tanda Terima yang sesuai.';
        if(!Number.isInteger(data.jumlah)||data.jumlah<1||data.jumlah>999999||data.jumlah>sisaAsal(d)) return 'Jumlah melebihi sisa dokumen atau tidak valid.';
        return null;
    }

    if (sedangMemuatMasterDokumen) {

        return 'Referensi Master Dokumen sedang dimuat.';

    }

    if (!masterDokumenSiap) {

        return 'Referensi Master Dokumen belum tersedia.';

    }

    if (
        !Number.isInteger(data.master_dokumen_id) ||
        data.master_dokumen_id < 1 ||
        !data.nama_dokumen
    ) {

        return 'Nama Dokumen wajib dipilih dari Master Dokumen.';

    }

    if (!data.jenis_dokumen) {

        return 'Jenis Dokumen wajib dipilih.';

    }

    if (
        !Number.isInteger(data.jumlah) ||
        data.jumlah < 1 ||
        data.jumlah > 999999
    ) {

        return 'Jumlah Dokumen harus antara 1 sampai 999999.';

    }

    if (
        !['lembar', 'berkas', 'buah'].includes(
            data.satuan
        )
    ) {

        return 'Satuan Dokumen wajib dipilih.';

    }

    return null;

}


    /* =========================================
       12. RESET INPUT DOKUMEN
    ========================================= */

    function resetInputDokumen() {
    dokumenAsal.value = "";

    // RESET PENCARIAN MASTER DOKUMEN

    cariMasterDokumen.value = '';

    namaDokumen.value = '';

    filterMasterDokumen();


    // RESET RINCIAN DOKUMEN

    nomorDokumen.value = '';

    atasNama.value = '';

    jenisDokumen.value = '';

    jumlahDokumen.value = '1';

    satuanDokumen.value = '';

    keteranganDokumen.value = '';


    // RESET STATUS EDIT

    indexEdit = null;

    tombolTambah.textContent =
        '+ Tambah ke Tabel';

    tampilkanPanel(
        tombolBatalEdit,
        false
    );


    // PERBARUI VALIDASI

    perbaruiValidasi();

}


    /* =========================================
       13. TAMBAH / SIMPAN PERUBAHAN DOKUMEN
    ========================================= */

    tombolTambah.addEventListener(
        'click',
        async function () {

            const data = ambilInputDokumen();

            const kesalahan =
                validasiInputDokumen(data);

            if (kesalahan) {

                await Swal.fire({

                    icon: 'warning',

                    title: 'Data Belum Lengkap',

                    text: kesalahan,

                    confirmButtonText: 'OK',

                    confirmButtonColor: '#303658'

                });

                return;

            }

            if (indexEdit !== null) {

                const dokumenSebelumnya =
    daftarDokumen[indexEdit];

const masterDokumenSama =
    String(dokumenSebelumnya.master_dokumen_id) ===
    String(data.master_dokumen_id);

daftarDokumen[indexEdit] = {

    ...dokumenSebelumnya,

    ...data,

    nama_dokumen: data.nama_dokumen

};

            } else {

                daftarDokumen.push(data);

            }

            resetInputDokumen();

            renderTabelDokumen();

        }
    );


    /* =========================================
       14. LABEL JENIS DAN SATUAN DOKUMEN
    ========================================= */

    function ambilLabel(select, nilai) {

        const option = Array.from(
            select.options
        ).find(item => item.value === nilai);

        return option
            ? option.textContent.trim()
            : nilai;

    }


    /* =========================================
       15. RENDER TABEL DOKUMEN
    ========================================= */

    function renderTabelDokumen() {

        tabelDokumen.replaceChildren();

        if (daftarDokumen.length === 0) {

            const tr = document.createElement('tr');

            const td = document.createElement('td');

            td.colSpan = 9;

            td.className = 'st-table-empty';

            td.textContent =
                'Belum ada dokumen ditambahkan.';

            tr.appendChild(td);

            tabelDokumen.appendChild(tr);

        }

        daftarDokumen.forEach(function (data, index) {

            const tr = document.createElement('tr');

            const kolom = [

                index + 1,

                data.nama_dokumen + (data.sumber_dokumen === "tanda_terima" ? " — " + (referensiAsal.find(d=>Number(d.id)===data.tanda_terima_dokumen_id)?.nomor_tanda_terima ?? "Tanda Terima") : " — Hasil Pekerjaan"),

                data.nomor_dokumen || '-',

                data.atas_nama || '-',

                ambilLabel(
                    jenisDokumen,
                    data.jenis_dokumen
                ),

                data.jumlah.toLocaleString('id-ID'),

                ambilLabel(
                    satuanDokumen,
                    data.satuan
                ),

                data.keterangan || '-'

            ];

            kolom.forEach(function (nilai) {

                const td =
                    document.createElement('td');

                td.textContent = String(nilai);

                tr.appendChild(td);

            });


            // KOLOM AKSI

            const tdAksi =
                document.createElement('td');

            const aksi =
                document.createElement('div');

            aksi.className =
                'st-document-row-actions';


            // TOMBOL EDIT

            const edit =
                document.createElement('button');

            edit.type = 'button';

            edit.className = 'st-btn-edit';

            edit.textContent = 'Edit';

            edit.addEventListener(
                'click',
                function () {

                    editDokumen(index);

                }
            );


            // TOMBOL HAPUS

            const hapus =
                document.createElement('button');

            hapus.type = 'button';

            hapus.className = 'st-btn-delete';

            hapus.textContent = 'Hapus';

            hapus.addEventListener(
                'click',
                function () {

                    hapusDokumen(index);

                }
            );

            aksi.append(edit, hapus);

            tdAksi.appendChild(aksi);

            tr.appendChild(tdAksi);

            tabelDokumen.appendChild(tr);

        });


        // TOTAL ITEM DOKUMEN

        totalDokumen.textContent =
            daftarDokumen.length.toLocaleString('id-ID');


        // DATA JSON UNTUK BACKEND

        dataDokumen.value = JSON.stringify(
            daftarDokumen.map(function (data, index) {

                return {

                    ...data,

                    urutan: index + 1

                };

            })
        );

        perbaruiValidasi();

    }


    /* =========================================
       16. EDIT DOKUMEN
    ========================================= */

    async function editDokumen(index) {

        const data = daftarDokumen[index];

        if (!data) return;

        if (
            indexEdit !== null ||
            adaInputDokumen()
        ) {

            const konfirmasi = await Swal.fire({

                icon: 'warning',

                title: 'Ganti Isian Dokumen?',

                text: 'Isian dokumen yang belum dimasukkan ke tabel akan diganti.',

                showCancelButton: true,

                confirmButtonText: 'Ya, Lanjutkan',

                cancelButtonText: 'Kembali',

                confirmButtonColor: '#303658'

            });

            if (!konfirmasi.isConfirmed) return;

        }

        indexEdit = index;
        sumberDokumen.value = data.sumber_dokumen;
        aturSumberDokumen();
        dokumenAsal.value = String(data.tanda_terima_dokumen_id ?? '');

        // PILIH KEMBALI REFERENSI MASTER DOKUMEN

cariMasterDokumen.value = '';

filterMasterDokumen();

namaDokumen.value = String(
    data.master_dokumen_id
);

        nomorDokumen.value =
            data.nomor_dokumen;

        atasNama.value =
            data.atas_nama;

        jenisDokumen.value =
            data.jenis_dokumen;

        jumlahDokumen.value =
            data.jumlah;

        satuanDokumen.value =
            data.satuan;

        keteranganDokumen.value =
            data.keterangan;

        tombolTambah.textContent =
            'Simpan Perubahan';

        tampilkanPanel(
            tombolBatalEdit,
            true
        );

        namaDokumen.focus();

        perbaruiValidasi();

    }


    /* =========================================
       17. BATAL EDIT DOKUMEN
    ========================================= */

    tombolBatalEdit.addEventListener(
        'click',
        resetInputDokumen
    );


    /* =========================================
       18. HAPUS DOKUMEN
    ========================================= */

    async function hapusDokumen(index) {

        const data = daftarDokumen[index];

        if (!data) return;

        const hasil = await Swal.fire({

            icon: 'warning',

            title: 'Hapus Dokumen?',

            text: data.nama_dokumen,

            showCancelButton: true,

            confirmButtonText: 'Ya, Hapus',

            cancelButtonText: 'Kembali',

            confirmButtonColor: '#dc2626',

            cancelButtonColor: '#64748b'

        });

        if (!hasil.isConfirmed) return;

        if (daftarDokumen[index] !== data) return;

        daftarDokumen.splice(index, 1);

        if (indexEdit === index) {

            resetInputDokumen();

        } else if (
            indexEdit !== null &&
            indexEdit > index
        ) {

            indexEdit--;

        }

        renderTabelDokumen();

    }


    /* =========================================
       19. DETEKSI INPUT DOKUMEN BELUM DITAMBAHKAN
    ========================================= */

    function adaInputDokumen() {
    if(sumberDokumen.value === "tanda_terima") return !!dokumenAsal.value || jumlahDokumen.value !== "1" || !!keteranganDokumen.value.trim();

    return (

        namaDokumen.value !== '' ||

        nomorDokumen.value.trim() !== '' ||

        atasNama.value.trim() !== '' ||

        jenisDokumen.value !== '' ||

        jumlahDokumen.value !== '1' ||

        satuanDokumen.value !== '' ||

        keteranganDokumen.value.trim() !== ''

    );

}


    /* =========================================
       20. VALIDASI FORMULIR KESELURUHAN
    ========================================= */
/* =========================================
   20A. NORMALISASI DATA PEMBANDING EDIT
========================================= */

function normalisasiTeksPembanding(nilai) {

    return String(nilai ?? '').trim();

}


function normalisasiIdPembanding(nilai) {

    if (
        nilai === null ||
        nilai === undefined ||
        nilai === ''
    ) {

        return null;

    }

    return String(nilai);

}


function normalisasiDokumenPembanding(dokumen) {

    return dokumen.map(function (item, index) {

        return {

            id:
                normalisasiIdPembanding(item.id),

            sumber_dokumen: item.sumber_dokumen,
            tanda_terima_dokumen_id: normalisasiIdPembanding(item.tanda_terima_dokumen_id),
            master_dokumen_id:
                normalisasiIdPembanding(
                    item.master_dokumen_id
                ),

            nama_dokumen:
                normalisasiTeksPembanding(
                    item.nama_dokumen
                ),

            nomor_dokumen:
                normalisasiTeksPembanding(
                    item.nomor_dokumen
                ),

            atas_nama:
                normalisasiTeksPembanding(
                    item.atas_nama
                ),

            jenis_dokumen:
                normalisasiTeksPembanding(
                    item.jenis_dokumen
                ),

            jumlah:
                Number(item.jumlah),

            satuan:
                normalisasiTeksPembanding(
                    item.satuan
                ),

            keterangan:
                normalisasiTeksPembanding(
                    item.keterangan
                ),

            urutan:
                index + 1

        };

    });

}
function normalisasiSerahTerimaPembanding(data) {

    const denganOrder =
        data.sumber_penyerahan === 'dengan_order';

    const terdaftar =
        data.sumber_klien === 'terdaftar';

    const manual =
        data.sumber_klien === 'manual';

    return {

        tanggal_serah_terima:
            normalisasiTeksPembanding(
                data.tanggal_serah_terima
            ),

        sumber_penyerahan:
            normalisasiTeksPembanding(
                data.sumber_penyerahan
            ),

        order_pekerjaan_id:
            denganOrder
                ? normalisasiIdPembanding(
                    data.order_pekerjaan_id
                )
                : null,

        sumber_klien:
            normalisasiTeksPembanding(
                data.sumber_klien
            ),

        jenis_klien:
            denganOrder
                ? null
                : normalisasiTeksPembanding(
                    data.jenis_klien
                ),

        klien_id:
            terdaftar
                ? normalisasiIdPembanding(
                    data.klien_id
                )
                : null,

        nama_klien:
            manual
                ? normalisasiTeksPembanding(
                    data.nama_klien
                )
                : null,

        kontak_klien:
            manual
                ? normalisasiTeksPembanding(
                    data.kontak_klien
                )
                : null,

        alamat_klien:
            manual
                ? normalisasiTeksPembanding(
                    data.alamat_klien
                )
                : null,

        diserahkan_oleh:
            normalisasiTeksPembanding(
                data.diserahkan_oleh
            ),

        diterima_oleh:
            normalisasiTeksPembanding(
                data.diterima_oleh
            ),

        keterangan:
            normalisasiTeksPembanding(
                data.keterangan
            ),

        dokumen:
            normalisasiDokumenPembanding(
                data.dokumen
            )

    };

}
/* =========================================
   20B. AMBIL KONDISI FORMULIR EDIT
========================================= */

function ambilDataPerubahanSerahTerima() {

    return {

        tanggal_serah_terima:
            tanggal.value,

        sumber_penyerahan:
            penyerahanAktif(),

        order_pekerjaan_id:
            orderId.value,

        sumber_klien:
            sumberKlien.value,

        jenis_klien:
            jenisKlien.value,

        klien_id:
            klienId.value,

        nama_klien:
            namaKlien.value,

        kontak_klien:
            kontakKlien.value,

        alamat_klien:
            alamatKlien.value,

        diserahkan_oleh:
            diserahkanOleh.value,

        diterima_oleh:
            diterimaOleh.value,

        keterangan:
            form.querySelector(
                '[name="keterangan"]'
            ).value,

        dokumen:
            daftarDokumen

    };

}
/* =========================================
   20C. DETEKSI PERUBAHAN SERAH TERIMA
========================================= */

function adaPerubahanSerahTerima() {

    if (!modeEdit || !dataAwal) {

        return false;

    }

    const kondisiAwal =
        normalisasiSerahTerimaPembanding(
            dataAwal
        );

    const kondisiSekarang =
        normalisasiSerahTerimaPembanding(
            ambilDataPerubahanSerahTerima()
        );

    return JSON.stringify(kondisiAwal) !==
        JSON.stringify(kondisiSekarang);

}
    function periksaFormulir() {
    for(const r of daftarDokumen) if(r.sumber_dokumen==='tanda_terima') {
        const d=referensiAsal.find(x=>Number(x.id)===r.tanda_terima_dokumen_id);
        if(!d || !cocokAsal(d)) return 'Rincian Tanda Terima tidak sesuai identitas atau tanggal. Hapus atau sesuaikan rincian.';
        if(sisaAsal(d,-1)<0) return 'Jumlah rincian melebihi sisa dokumen.';
    }
        // VALIDASI REFERENSI MASTER DOKUMEN

if (sedangMemuatMasterDokumen) {

    return 'Referensi Master Dokumen sedang dimuat.';

}

if (!masterDokumenSiap) {

    return 'Referensi Master Dokumen belum tersedia.';

}

if (sedangMenambahMasterDokumen) {

    return 'Penambahan Master Dokumen sedang berlangsung.';

}

        if (!tanggal.value) {

            return 'Tanggal Serah Terima wajib diisi.';

        }
        // VALIDASI BATAS TANGGAL FORM EDIT

if (modeEdit) {

    const tanggalMinimum =
        tanggal.getAttribute('min');

    const tanggalMaksimum =
        tanggal.getAttribute('max');

    if (
        !tanggalMinimum ||
        !tanggalMaksimum
    ) {

        return 'Batas tanggal Serah Terima tidak tersedia.';

    }

    if (
        tanggal.value < tanggalMinimum ||
        tanggal.value > tanggalMaksimum
    ) {

        return 'Tanggal Serah Terima harus berada dalam bulan dan tahun penomoran yang sama.';

    }

}

        if (
            sumberKlien.value === 'order' &&
            !orderId.value
        ) {

            return 'Pilih Order Pekerjaan terlebih dahulu.';

        }

        if (sedangMemuatKlien) {

            return 'Sedang memuat data Klien.';

        }

        if (
            sumberKlien.value !== 'order' &&
            !jenisKlien.value
        ) {

            return 'Jenis Klien wajib dipilih.';

        }

        if (
            sumberKlien.value === 'terdaftar' &&
            !klienId.value
        ) {

            return 'Pilih Klien Terdaftar terlebih dahulu.';

        }

        if (!namaKlien.value.trim()) {

            return 'Nama Klien wajib diisi.';

        }

        if (!diserahkanOleh.value.trim()) {

            return 'Nama pihak yang menyerahkan dokumen wajib diisi.';

        }

        if (!diterimaOleh.value.trim()) {

            return 'Nama petugas penerima dokumen wajib diisi.';

        }

        if (indexEdit !== null) {

            return 'Selesaikan atau batalkan perubahan rincian dokumen.';

        }

        if (adaInputDokumen()) {

            return 'Masukkan isian dokumen ke tabel terlebih dahulu.';

        }

        if (daftarDokumen.length === 0) {

    return 'Tambahkan minimal satu item dokumen.';

}


// VALIDASI KHUSUS FORM EDIT

if (modeEdit) {

    // VALIDASI VERSI DATA

    if (
        !versiData ||
        !/^[a-f0-9]{64}$/i.test(
            versiData.value.trim()
        )
    ) {

        return 'Versi data Serah Terima tidak valid. Silakan muat ulang halaman.';

    }


    // VALIDASI PERUBAHAN DATA

    if (!adaPerubahanSerahTerima()) {

        return 'Belum terdapat perubahan data Serah Terima.';

    }


    // VALIDASI ALASAN PERUBAHAN

    if (!alasanPerubahan.value.trim()) {

        return 'Alasan perubahan Serah Terima wajib diisi.';

    }

    if (alasanPerubahan.value.trim().length > 5000) {

        return 'Alasan perubahan maksimal 5000 karakter.';

    }

}

return null;

}


    /* =========================================
       21. STATUS VALIDASI DAN TOMBOL SIMPAN
    ========================================= */

    
function perbaruiValidasi() {
    refreshAsal();
    if (modeEdit && !penyimpananAktif) {
        tombolSimpan.disabled = true;
        validasiForm.textContent = 'Form Edit tersedia. Penyimpanan menunggu pengamanan backend Update.';
        return;
    }

    validasiForm.classList.remove(

        'st-validation-error',

        'st-validation-success'

    );

    if (formulirTerkunci) {

        tombolSimpan.disabled = true;

        validasiForm.textContent =
            'Penyimpanan telah selesai atau memerlukan pemeriksaan lebih lanjut.';

        return;

    }

    if (sedangMenyimpan) {

    tombolSimpan.disabled = true;

    validasiForm.textContent = modeEdit
        ? 'Sedang menyimpan perubahan Serah Terima...'
        : 'Sedang menyimpan Serah Terima...';

    return;

}

    if (sedangKonfirmasi) {

        tombolSimpan.disabled = true;

        return;

    }

    const kesalahan = periksaFormulir();

    if (kesalahan) {

        validasiForm.textContent = kesalahan;

        tombolSimpan.disabled = true;

        return;

    }

    validasiForm.classList.add(
        'st-validation-success'
    );

   validasiForm.textContent = modeEdit
    ? 'Perubahan data Serah Terima valid dan siap disimpan.'
    : 'Data Serah Terima lengkap dan siap disimpan.';

tombolSimpan.disabled = !penyimpananAktif;

}



    form.addEventListener(
        'input',
        perbaruiValidasi
    );

    form.addEventListener(
        'change',
        perbaruiValidasi
    );


    
/* =========================================
   22. PROSES PENYIMPANAN SERAH TERIMA
========================================= */

let dataPermintaanTerakhir = null;

let elemenTerkunci = [];


/* =========================================
   22.1 KUNCI FORMULIR
========================================= */

function kunciFormulir() {

    elemenTerkunci = Array.from(

        form.querySelectorAll(
            'input, select, textarea, button'
        )

    ).filter(element => !element.disabled);

    elemenTerkunci.forEach(function (element) {

        element.disabled = true;

    });

    tombolSimpan.disabled = true;

}


/* =========================================
   22.2 BUKA KUNCI FORMULIR
========================================= */

function bukaKunciFormulir() {

    elemenTerkunci.forEach(function (element) {

        element.disabled = false;

    });

    elemenTerkunci = [];

}


/* =========================================
   22.3 KONFIRMASI PENYIMPANAN
========================================= */

async function konfirmasiPenyimpanan() {

    const pesanKonfirmasi = modeEdit

        ? [
            'Nomor Serah Terima: ' +
                dataAwal.nomor_serah_terima,

            'Nama Klien: ' +
                namaKlien.value.trim(),

            'Jumlah Item Dokumen: ' +
                daftarDokumen.length,

            '',

            'Alasan Perubahan:',

            alasanPerubahan.value.trim(),

            '',

            'Nomor Serah Terima tetap dan perubahan akan dicatat dalam Riwayat Aktivitas.'

        ].join('\n')

        : 'Serah Terima atas nama ' +
            namaKlien.value.trim() +
            ' dengan ' +
            daftarDokumen.length +
            ' item dokumen akan disimpan.';


    return await Swal.fire({

        icon: modeEdit
            ? 'warning'
            : 'question',

        title: modeEdit
            ? 'Simpan Perubahan Serah Terima?'
            : 'Simpan Serah Terima?',

        text: pesanKonfirmasi,

        showCancelButton: true,

        confirmButtonText: modeEdit
            ? 'Ya, Simpan Perubahan'
            : 'Ya, Simpan',

        cancelButtonText: modeEdit
            ? 'Batal'
            : 'Kembali',

        confirmButtonColor: '#303658',

        cancelButtonColor: '#64748b',

        reverseButtons: true,

        allowOutsideClick: false,

        ...(modeEdit ? {

            focusCancel: true,

            didOpen: function () {

                const kontainer =
                    Swal.getHtmlContainer();

                if (kontainer) {

                    kontainer.style.whiteSpace =
                        'pre-wrap';

                    kontainer.style.textAlign =
                        'left';

                    kontainer.style.overflowWrap =
                        'anywhere';

                    kontainer.style.maxHeight =
                        '280px';

                    kontainer.style.overflowY =
                        'auto';

                }

            }

        } : {})

    });

}


/* =========================================
   22.4 KIRIM DATA KE BACKEND
========================================= */

async function kirimSerahTerima(formData) {

    const response = await fetch(form.action, {

        method: 'POST',

        headers: {

            'Accept': 'application/json',

            'X-Requested-With': 'XMLHttpRequest'

        },

        credentials: 'same-origin',

        body: formData

    });

    let payload = null;

    try {

        payload = await response.json();

    } catch {

        payload = null;

    }

    return {

        status: response.status,

        ok: response.ok,

        payload: payload

    };

}


/* =========================================
   22.5 PESAN VALIDASI BACKEND
========================================= */

function ambilPesanValidasi(payload) {

    if (payload?.errors) {

        const pesan = Object.values(
            payload.errors
        ).flat();

        if (pesan.length > 0) {

            return pesan.join('\n');

        }

    }

    return payload?.message
        || 'Data Serah Terima belum memenuhi ketentuan.';

}


/* =========================================
   22.6 TANGANI RESPONSE BACKEND
========================================= */

async function tanganiResponseBackend(hasil) {

    const { status, ok, payload } = hasil;


    /* PENYIMPANAN BERHASIL */

    if (ok && payload?.success === true) {

    // VERIFIKASI RESPONSE KHUSUS FORM EDIT

    if (modeEdit) {

        if (
            status !== 200 ||
            String(payload.data?.id ?? '') !==
                String(dataAwal.id) ||
            payload.data?.nomor_serah_terima !==
                dataAwal.nomor_serah_terima
        ) {

            throw new Error(
                'Response perubahan Serah Terima tidak sesuai dengan data awal.'
            );

        }

    }

    formulirTerkunci = true;

        tombolSimpan.textContent = 'Tersimpan';

        const tujuanDefault = modeEdit

    ? '/order/serah-terima/' + dataAwal.id

    : '/order/serah-terima';


const redirect = new URL(

    payload.redirect || tujuanDefault,

    window.location.origin

);


const tujuan =
    redirect.origin === window.location.origin

        ? redirect.href

        : new URL(
            tujuanDefault,
            window.location.origin
        ).href;

        await Swal.fire({

            icon: 'success',

            title: 'Berhasil',

            text:
    (
        payload.message ||

        (modeEdit

            ? 'Perubahan Serah Terima berhasil disimpan.'

            : 'Serah Terima berhasil disimpan.'

        )
    ) +

    '\nNomor: ' +

    (payload.data?.nomor_serah_terima || '-'),

            confirmButtonText: 'Kembali ke Daftar',

            confirmButtonColor: '#303658',

            allowOutsideClick: false,

            allowEscapeKey: false

        });

        window.location.assign(tujuan);

        return;

    }
/* KONFLIK VERSI DATA FORM EDIT */

if (modeEdit && status === 409) {

    formulirTerkunci = true;

    dataPermintaanTerakhir = null;

    await Swal.fire({

        icon: 'warning',

        title: 'Data Serah Terima Telah Berubah',

        text:
            'Data Serah Terima telah mengalami perubahan sejak formulir ini dibuka. Silakan muat ulang halaman untuk memperoleh data terbaru sebelum melakukan perubahan kembali.',

        confirmButtonText: 'OK',

        confirmButtonColor: '#303658',

        allowOutsideClick: false

    });

    return;

}
/* SERAH TERIMA TIDAK DITEMUKAN */

if (modeEdit && status === 404) {

    formulirTerkunci = true;

    dataPermintaanTerakhir = null;

    await Swal.fire({

        icon: 'error',

        title: 'Serah Terima Tidak Ditemukan',

        text:
            'Data Serah Terima tidak lagi tersedia atau telah dihapus. Silakan kembali ke daftar Serah Terima.',

        confirmButtonText: 'OK',

        confirmButtonColor: '#303658',

        allowOutsideClick: false

    });

    return;

}

    /* VALIDASI BACKEND */

    if (status === 422) {

        if (

    (!modeEdit && payload?.errors?.request_id) ||

    (modeEdit && payload?.errors?.versi_data)

) {

    formulirTerkunci = true;

}

        dataPermintaanTerakhir = null;

        await Swal.fire({

            icon: 'warning',

            title: 'Data Tidak Dapat Disimpan',

            text: ambilPesanValidasi(payload),

            confirmButtonText: 'OK',

            confirmButtonColor: '#303658'

        });

        return;

    }


    /* SESSION BERAKHIR */

    if (status === 419 || status === 401) {

        formulirTerkunci = true;

        await Swal.fire({

            icon: 'warning',

            title: 'Sesi Telah Berakhir',

            text: 'Periksa daftar Serah Terima sebelum memuat ulang halaman atau melakukan penyimpanan kembali.',

            confirmButtonText: 'OK',

            confirmButtonColor: '#303658'

        });

        return;

    }


    /* AKSES DITOLAK */

    if (status === 403) {

        formulirTerkunci = true;

        await Swal.fire({

            icon: 'error',

            title: 'Akses Ditolak',

            text: 'Permintaan penyimpanan tidak dapat diproses.',

            confirmButtonText: 'OK',

            confirmButtonColor: '#303658'

        });

        return;

    }


    /* RESPONSE TIDAK DAPAT DIPASTIKAN */

    throw new Error(
        'Hasil penyimpanan belum dapat dipastikan.'
    );

}


/* =========================================
   22.7 EVENT SUBMIT FORMULIR
========================================= */

form.addEventListener('submit', async function (event) {

    event.preventDefault();

    if (

        !penyimpananAktif ||

        sedangMenyimpan ||

        sedangKonfirmasi ||

        formulirTerkunci

    ) {

        return;

    }


    /* VALIDASI FORMULIR */

    const kesalahan = periksaFormulir();

    if (kesalahan) {

        perbaruiValidasi();

        await Swal.fire({

            icon: 'warning',

            title: 'Data Belum Lengkap',

            text: kesalahan,

            confirmButtonText: 'OK',

            confirmButtonColor: '#303658'

        });

        return;

    }

    if (!form.reportValidity()) {

        return;

    }


    /* KONFIRMASI */

    sedangKonfirmasi = true;

    perbaruiValidasi();

    try {

        const konfirmasi =
            await konfirmasiPenyimpanan();

        if (!konfirmasi.isConfirmed) {

            return;

        }


        /* VALIDASI ULANG SEBELUM DIKIRIM */

        const kesalahanTerakhir =
            periksaFormulir();

        if (kesalahanTerakhir) {

            await Swal.fire({

                icon: 'warning',

                title: 'Data Belum Lengkap',

                text: kesalahanTerakhir,

                confirmButtonText: 'OK',

                confirmButtonColor: '#303658'

            });

            return;

        }

        if (!form.reportValidity()) {

            return;

        }


        /* AMBIL DATA SEBELUM FORM DIKUNCI */

        dataPermintaanTerakhir = new FormData(form);

        sedangMenyimpan = true;

        kunciFormulir();

        tombolSimpan.textContent = modeEdit

    ? 'Menyimpan Perubahan...'

    : 'Sedang Menyimpan...';

        perbaruiValidasi();


        /* PROSES PENYIMPANAN */

        const hasil = await kirimSerahTerima(
            dataPermintaanTerakhir
        );

        await tanganiResponseBackend(hasil);

    } catch (error) {

        console.error(
            'Penyimpanan Serah Terima:',
            error
        );

        formulirTerkunci = true;

        await Swal.fire({

            icon: 'warning',

            title: modeEdit

    ? 'Hasil Perubahan Belum Diketahui'

    : 'Hasil Penyimpanan Belum Diketahui',

text: modeEdit

    ? 'Terjadi gangguan saat menyimpan perubahan. Periksa halaman Detail dan Riwayat Aktivitas Serah Terima terlebih dahulu. Jangan mengulangi penyimpanan sebelum memastikan hasil perubahan.'

    : 'Terjadi gangguan saat penyimpanan. Periksa daftar Serah Terima terlebih dahulu. Jangan membuat Serah Terima baru untuk dokumen yang sama sebelum memastikan hasil penyimpanan.',

            confirmButtonText: 'OK',

            confirmButtonColor: '#303658',

            allowOutsideClick: false

        });

    } finally {

        sedangMenyimpan = false;

        sedangKonfirmasi = false;

        if (!formulirTerkunci) {

    bukaKunciFormulir();

    tombolSimpan.textContent = modeEdit

        ? 'Simpan Perubahan'

        : 'Simpan Serah Terima';

} else {

            kunciFormulir();

            if (tombolSimpan.textContent !== 'Tersimpan') {

                tombolSimpan.textContent =
                    'Penyimpanan Terkunci';

            }

        }

        perbaruiValidasi();

    }

});



    /* =========================================
   23. INISIALISASI FORMULIR
========================================= */

if (modeEdit) {

    inisialisasiIdentitasEdit();

} else {

    aturSumberPenyerahan();

}

aturSumberDokumen();
renderTabelDokumen();

muatMasterDokumen();

perbaruiValidasi();
}


/* =========================================
   INISIALISASI FORM BUAT
========================================= */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            initSerahTerimaForm('buat');

        }
    );

} else {

    initSerahTerimaForm('buat');



}

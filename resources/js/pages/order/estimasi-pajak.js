import Swal from 'sweetalert2';
/* =========================================
   ESTIMASI BIAYA - BAGIAN 5
   PERHITUNGAN PPH DAN BPHTB
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const el = id => document.getElementById(id);
    const modeOrder = Boolean(el('formBuatOrder'));

    const panel = el('estimasiPajakPanel');
    const pesanKosong = el('estimasiPajakKosong');
    const pilihObjek = el('estimasiPajakObjek');
    const panelPerhitungan = el('estimasiPajakPerhitungan');

    const inputNJOP = el('estimasiPajakNJOP');
    const inputTransaksi = el('estimasiPajakTransaksi');

    const inputPPHDasar = el('estimasiPPHDasar');
    const inputPPHTarif = el('estimasiPPHTarif');
    const hasilPPH = el('estimasiPPHHasil');
    const jumlahPPH = el('estimasiPPHJumlah');

    const inputBPHTBDasar = el('estimasiBPHTBDasar');
    const inputBPHTBTarif = el('estimasiBPHTBTarif');
    const inputPernah = el('estimasiBPHTBPernah');
    const inputNPOPTKP = el('estimasiBPHTBNJOPTKP');
    const hasilBPHTB = el('estimasiBPHTBHasil');
    const jumlahBPHTB = el('estimasiBPHTBJumlah');

    const hasilTotal = el('estimasiPajakTotal');
    const tombolSimpan = el('estimasiPajakSimpan');

    const elemen = [
        panel, pesanKosong, pilihObjek,
        panelPerhitungan, inputNJOP,
        inputTransaksi, inputPPHDasar,
        inputPPHTarif, hasilPPH,
        inputBPHTBDasar, inputBPHTBTarif,
        inputPernah, inputNPOPTKP,
        hasilBPHTB, jumlahPPH, jumlahBPHTB,
        hasilTotal, tombolSimpan
    ];

    if (elemen.some(item => !item)) {
        console.warn('Elemen formulir pajak belum lengkap.');
        return;
    }

    let daftarLayanan = [];
    let daftarObjek = [];

    // Penyimpanan sementara per objek dan jenis pajak
    const daftarPajak = new Map();
    // Menyimpan nilai dasar objek terakhir
// untuk mendeteksi perubahan NJOP atau transaksi.
const nilaiDasarObjek = new Map();

    // Mode perhitungan hanya tampil bila AJB dan APHB sama-sama dipilih.
    // Bukan pilihan BPHTB biasa/waris; ini pemilihan layanan yang dihitung.
    const pilihanLayananPajak = document.createElement('div');
    pilihanLayananPajak.className = 'estimasi-form-group';
    pilihanLayananPajak.style.marginBottom = '16px';
    const labelMode = document.createElement('label');
    labelMode.textContent = 'Layanan yang Dihitung';
    const modePajak = document.createElement('select');
    modePajak.id = 'estimasiPajakModeLayanan';
    pilihanLayananPajak.append(labelMode, modePajak);
    panelPerhitungan.prepend(pilihanLayananPajak);

    // Form tambahan APHB dibuat di bawah pilihan objek, tanpa input wilayah baru.
    const formAPHB = document.createElement('div');
    formAPHB.className = 'estimasi-pajak-grid estimasi-pajak-grid-3';
    formAPHB.style.margin = '14px 0';
    function inputAPHB(id, judul, readonly = false) {
        const grup = document.createElement('div');
        grup.className = 'estimasi-form-group';
        const label = document.createElement('label');
        label.htmlFor = id;
        label.textContent = judul;
        const input = document.createElement('input');
        input.id = id;
        input.type = 'number';
        input.min = '0';
        input.step = '1';
        input.readOnly = readonly;
        grup.append(label, input);
        formAPHB.appendChild(grup);
        return input;
    }
    const jumlahAhliWaris = inputAPHB('estimasiAPHBJumlahAhliWaris', 'Jumlah Ahli Waris');
    const jumlahPenerima = inputAPHB('estimasiAPHBJumlahPenerima', 'Yang Menerima Hak');
    const sisaAhliWaris = inputAPHB('estimasiAPHBSisaAhliWaris', 'Sisa Ahli Waris', true);
    const bagianPPH = el('estimasiPPHForm');
    if (bagianPPH) bagianPPH.before(formAPHB);
    else panelPerhitungan.appendChild(formAPHB);

    function layananAPHB(item) {
        const nama = String(item.uraian || '').toLowerCase().trim();
        return /\baphb\b/.test(nama) || nama.includes('akta pembagian hak bersama');
    }
    function adaLayananAPHB() { return daftarLayanan.some(layananAPHB); }
    function modeAktif() {
        return modePajak.value === 'aphb' ? 'aphb' : 'ajb';
    }
    function perbaruiMode() {
        const sebelumnya = modePajak.value;
        modePajak.replaceChildren();
        if (adaLayananAJB()) modePajak.add(new Option('Akta Jual Beli (AJB)', 'ajb'));
        if (adaLayananAPHB()) modePajak.add(new Option('Akta Pembagian Hak Bersama (APHB)', 'aphb'));
        if ([...modePajak.options].some(o => o.value === sebelumnya)) modePajak.value = sebelumnya;
        pilihanLayananPajak.hidden = modePajak.options.length < 2;
        const aphb = modeAktif() === 'aphb';
        formAPHB.hidden = !aphb;
        if (bagianPPH) bagianPPH.hidden = aphb;
        const riwayat = inputPernah.closest('.estimasi-pajak-riwayat');
        if (riwayat) riwayat.hidden = aphb;
    }

document.querySelectorAll(
    'input[name="bphtb_pernah"]'
).forEach(function (radio) {

    radio.addEventListener('change', function () {

        if (!this.checked) return;

        inputPernah.value = this.value;

        inputPernah.dispatchEvent(
            new Event('change', { bubbles: true })
        );

    });

});
    /* =========================================
   REFERENSI NPOPTKP SEMENTARA
   Nantinya berasal dari database
========================================= */

const referensiNPOPTKP = {
    ajb: [
        { nilai: 80000000, label: 'Rp 80.000.000' },
        { nilai: 0, label: 'Rp 0 - Tanpa Pengurangan' }
    ],

    waris: [
        { nilai: 300000000, label: 'Rp 300.000.000' },
        { nilai: 400000000, label: 'Rp 400.000.000' },
        { nilai: 0, label: 'Rp 0 - Tanpa Pengurangan' }
    ]
};

    function formatRupiah(nilai) {
        return (modeOrder ? '' : 'Rp ') + Number(nilai || 0)
            .toLocaleString('id-ID', {
                maximumFractionDigits: 0
            });
    }

    function namaObjek(objek) {
        return (objek.alasHak || 'Objek') +
            ' No. ' + (objek.nomor || '-');
    }

    function namaKabupaten(objek) {
        return objek.kabupatenNama ||
            objek.namaKabupaten ||
            objek.kabupaten ||
            '';
    }

    function layananAJB(item) {
        const uraian = String(item.uraian || '')
            .toLowerCase().trim();

        return /\bajb\b/.test(uraian) ||
            uraian.includes('akta jual beli');
    }

    function adaLayananAJB() {
        return daftarLayanan.some(layananAJB);
    }

    function objekTerpilih() {
        return daftarObjek.find(objek =>
            String(objek.id) === pilihObjek.value
        );
    }

    function kunciPajak(objekId, jenis) {
        return String(objekId) + ':' + jenis;
    }

    function kirimPerubahanPajak() {
        document.dispatchEvent(
            new CustomEvent('estimasi:pajak-berubah', {
                detail: {
                    pajak: Array.from(
                        daftarPajak.values(),
                        item => ({ ...item })
                    )
                }
            })
        );
    }

    function perbaruiPilihanObjek() {
        const sebelumnya = pilihObjek.value;

        pilihObjek.replaceChildren(
            new Option('-- Pilih Objek --', '')
        );

        daftarObjek.forEach(objek => {
            const wilayah = namaKabupaten(objek);

            const label = namaObjek(objek) +
                (wilayah ? ' — ' + wilayah : '');

            pilihObjek.add(
                new Option(label, String(objek.id))
            );
        });

        if (daftarObjek.some(objek =>
            String(objek.id) === sebelumnya
        )) {
            pilihObjek.value = sebelumnya;
        }

        perbaruiForm();
    }

    function perbaruiPanel() {
        const tampil = adaLayananAJB() || adaLayananAPHB();
        perbaruiMode();

        panel.hidden = !tampil;
        pesanKosong.hidden = tampil;

        perbaruiForm();
    }

    /* =========================================
       NPOPTKP BERDASARKAN WILAYAH
    ========================================= */

    function ketentuanNPOPTKP(objek) {

    if (!objek) return [];

    // Untuk tahap pengujian AJB
    if (modeAktif() === 'aphb') {
        return referensiNPOPTKP.waris;
    }
    if (adaLayananAJB()) {
        return referensiNPOPTKP.ajb;
    }

    return [];
}
function isiDropdownNPOPTKP(objek) {

    const pilihanSebelumnya = inputNPOPTKP.value;

    inputNPOPTKP.replaceChildren(
        new Option('-- Pilih NPOPTKP --', '')
    );

    const daftarPilihan = ketentuanNPOPTKP(objek);

    daftarPilihan.forEach(function (item) {

        inputNPOPTKP.add(
            new Option(
                modeOrder ? item.label.replace(/^Rp\s+/, '') : item.label,
                String(item.nilai)
            )
        );

    });

    const pilihanMasihAda = daftarPilihan.some(
        item => String(item.nilai) === pilihanSebelumnya
    );

    if (pilihanMasihAda) {
        inputNPOPTKP.value = pilihanSebelumnya;
    } else if (daftarPilihan.length > 0) {
        inputNPOPTKP.value = String(daftarPilihan[0].nilai);
    } else {
        inputNPOPTKP.value = '';
    }
}

    /* =========================================
       HITUNG PPH
    ========================================= */

    function hitungPPH(objek) {
        const dasar = Number(objek.nilaiTransaksi) || 0;
        const tarif = Number(inputPPHTarif.value);

        if (
            dasar <= 0 ||
            inputPPHTarif.value.trim() === '' ||
            !Number.isFinite(tarif) ||
            tarif <= 0 ||
            tarif > 100
        ) {
            return null;
        }

        return {
            objekId: String(objek.id),
            namaObjek: namaObjek(objek),
            kabupaten: namaKabupaten(objek),
            jenis: 'pph',
            dasar,
            tarif,
            pernah: null,
            npoptkp: 0,
            nilaiKenaPajak: dasar,
            jumlah: Math.round(dasar * tarif / 100)
        };
    }

    /* =========================================
       HITUNG BPHTB
    ========================================= */

    function hitungBPHTB(objek) {
        const njop = Number(objek.njop) || 0;
        const transaksi = Number(objek.nilaiTransaksi) || 0;
        const aphb = modeAktif() === 'aphb';
        const totalAhli = Number(jumlahAhliWaris.value);
        const penerima = Number(jumlahPenerima.value);
        const sisa = totalAhli - penerima;
        const validAPHB = Number.isInteger(totalAhli) && totalAhli > 0 &&
            Number.isInteger(penerima) && penerima > 0 && sisa > 0;
        const dasar = aphb
            ? (validAPHB ? njop / sisa * totalAhli : 0)
            : Math.max(njop, transaksi);

        const tarif = Number(inputBPHTBTarif.value);
        const pernah = inputPernah.value;

        const ketentuan = inputNPOPTKP.value === ''
            ? null
            : Number(inputNPOPTKP.value);

        if (
            dasar <= 0 ||
            inputBPHTBTarif.value.trim() === '' ||
            !Number.isFinite(tarif) ||
            tarif <= 0 ||
            tarif > 100 ||
            (!aphb && !pernah) ||
            (aphb && !validAPHB) ||
            ketentuan === null
        ) {
            return null;
        }

        // Besaran pengurangan mengikuti pilihan NPOPTKP pengguna.
        const pengurangan = ketentuan;

        const nilaiKenaPajak = Math.max(
            0,
            dasar - pengurangan
        );

        return {
            objekId: String(objek.id),
            namaObjek: namaObjek(objek),
            kabupaten: namaKabupaten(objek),
            jenis: 'bphtb',
            layananPajak: aphb ? 'aphb' : 'ajb',
            jumlahAhliWaris: aphb ? totalAhli : null,
            jumlahPenerima: aphb ? penerima : null,
            sisaAhliWaris: aphb ? sisa : null,
            dasar,
            tarif,
            pernah,
            npoptkp: pengurangan,
            nilaiKenaPajak,
            jumlah: Math.round(
                nilaiKenaPajak * tarif / 100
            )
        };
    }

    /* =========================================
       PREVIEW PERHITUNGAN
    ========================================= */

    function tampilkanPreview() {
        const objek = objekTerpilih();

        hasilPPH.replaceChildren();
        hasilBPHTB.replaceChildren();
        hasilTotal.replaceChildren();

        tombolSimpan.disabled = true;

        if (!objek) {
            jumlahPPH.textContent = formatRupiah(0);
            jumlahBPHTB.textContent = formatRupiah(0);
            return;
        }

        const njop = Number(objek.njop) || 0;
        const transaksi = Number(objek.nilaiTransaksi) || 0;

        inputNJOP.value = formatRupiah(njop);
        inputTransaksi.value = formatRupiah(transaksi);

        inputPPHDasar.value = formatRupiah(transaksi);

        const aphb = modeAktif() === 'aphb';
        const totalAhli = Number(jumlahAhliWaris.value);
        const penerima = Number(jumlahPenerima.value);
        const sisa = totalAhli - penerima;
        sisaAhliWaris.value = jumlahAhliWaris.value !== '' &&
            jumlahPenerima.value !== '' && sisa >= 0 ? String(sisa) : '';
        inputBPHTBDasar.value = aphb
            ? (sisa > 0 ? formatRupiah(njop / sisa * totalAhli) : formatRupiah(0))
            : formatRupiah(Math.max(njop, transaksi));

        const ketentuan = inputNPOPTKP.value === ''
            ? null
            : Number(inputNPOPTKP.value);

        const pph = aphb ? null : hitungPPH(objek);
        const bphtb = hitungBPHTB(objek);
        jumlahPPH.textContent = pph
            ? formatRupiah(pph.jumlah)
            : formatRupiah(0);

        jumlahBPHTB.textContent = bphtb
            ? formatRupiah(bphtb.jumlah)
            : formatRupiah(0);

        if (pph) {
            hasilPPH.textContent =
                formatRupiah(pph.dasar) +
                ' × ' + pph.tarif + '% = ' +
                formatRupiah(pph.jumlah);
        } else {
            hasilPPH.textContent =
                'Lengkapi data dan tarif PPh.';
        }

        if (aphb && (!jumlahAhliWaris.value || !jumlahPenerima.value || sisa <= 0)) {
            hasilBPHTB.textContent = 'Isi jumlah ahli waris dan penerima hak; sisa ahli waris harus lebih dari 0.';
        } else if (ketentuan === null) {
            hasilBPHTB.textContent = 'Pilih NPOPTKP terlebih dahulu.';
        } else if (bphtb) {
            hasilBPHTB.textContent =
                '(' + formatRupiah(bphtb.dasar) +
                ' - ' + formatRupiah(bphtb.npoptkp) +
                ') × ' + bphtb.tarif + '% = ' +
                formatRupiah(bphtb.jumlah);
        } else {
            hasilBPHTB.textContent = !inputPernah.value
                ? 'Pilih jawaban riwayat perolehan (Ya/Tidak) terlebih dahulu.'
                : 'Lengkapi data dan tarif BPHTB.';
        }

        if ((aphb || pph) && bphtb) {
            const total = (pph?.jumlah || 0) + bphtb.jumlah;
            hasilTotal.textContent = formatRupiah(total);
            tombolSimpan.disabled = false;
        } else {
            hasilTotal.textContent = 'Perhitungan belum lengkap.';
            tombolSimpan.disabled = true;
        }
    }

    /* =========================================
       PULIHKAN PENGATURAN PAJAK TERSIMPAN
    ========================================= */

    function pulihkanPengaturanPajak(objek) {

        if (!objek) return;

        const id = String(objek.id);

        // Cari BPHTB sesuai objek dan mode layanan.
        const bphtb = daftarPajak.get(
            kunciPajak(id, 'bphtb:' + modeAktif())
        );

        const pph = daftarPajak.get(
            kunciPajak(id, 'pph')
        );

        if (pph && modeAktif() !== 'aphb') {
            inputPPHTarif.value = String(pph.tarif);
        }

        if (bphtb) {

            inputBPHTBTarif.value = String(bphtb.tarif);

            // Pulihkan NPOPTKP apabila tersedia.
            const nilaiNPOPTKP = String(bphtb.npoptkp ?? 0);

            const tersedia = Array.from(
                inputNPOPTKP.options
            ).some(function (option) {
                return option.value === nilaiNPOPTKP;
            });

            if (tersedia) {
                inputNPOPTKP.value = nilaiNPOPTKP;
            } else {
                // Pertahankan nilai tersimpan meskipun
                // belum ada dalam referensi dropdown.
                inputNPOPTKP.add(
                    new Option(
                        formatRupiah(bphtb.npoptkp),
                        nilaiNPOPTKP
                    )
                );

                inputNPOPTKP.value = nilaiNPOPTKP;
            }

            // Pulihkan pilihan riwayat perolehan hak.
            if (bphtb.pernah !== null &&
                bphtb.pernah !== undefined) {

                inputPernah.value = String(bphtb.pernah);

                document.querySelectorAll(
                    'input[name="bphtb_pernah"]'
                ).forEach(function (radio) {
                    radio.checked =
                        radio.value === inputPernah.value;
                });
            }

            // Pulihkan parameter APHB.
            jumlahAhliWaris.value =
                bphtb.jumlahAhliWaris ?? '';

            jumlahPenerima.value =
                bphtb.jumlahPenerima ?? '';

            sisaAhliWaris.value =
                bphtb.sisaAhliWaris ?? '';
        }
    }

    function perbaruiForm() {
        const objek = objekTerpilih();

        const tampil = Boolean(
            (adaLayananAJB() || adaLayananAPHB()) && objek
        );

        panelPerhitungan.hidden = !tampil;

     if (tampil) {
    isiDropdownNPOPTKP(objek);
    pulihkanPengaturanPajak(objek);
    tampilkanPreview();

        } else {
            tombolSimpan.disabled = true;
            jumlahPPH.textContent = formatRupiah(0);
            jumlahBPHTB.textContent = formatRupiah(0);
            hasilPPH.textContent = '';
            hasilBPHTB.textContent = '';
            hasilTotal.textContent = '';
        }
    }

    /* =========================================
       EVENT FORMULIR
    ========================================= */

    pilihObjek.addEventListener('change', perbaruiForm);
   modePajak.addEventListener('change', function () {
    perbaruiMode();

    const objek = objekTerpilih();

    isiDropdownNPOPTKP(objek);
    pulihkanPengaturanPajak(objek);
    tampilkanPreview();
});
    [jumlahAhliWaris, jumlahPenerima].forEach(input =>
        input.addEventListener('input', tampilkanPreview)
    );

    inputPPHTarif.addEventListener(
        'input', tampilkanPreview
    );

    inputBPHTBTarif.addEventListener(
        'input', tampilkanPreview
    );

    inputPernah.addEventListener(
        'change', tampilkanPreview
    );
inputNPOPTKP.addEventListener(
    'change',
    tampilkanPreview
);
    /* =========================================
   SIMPAN PERHITUNGAN PAJAK
========================================= */

tombolSimpan.addEventListener('click', function () {

    const objek = objekTerpilih();

    if (!objek) {
        alert('Silakan pilih objek terlebih dahulu.');
        return;
    }

    const aphb = modeAktif() === 'aphb';
    const pph = aphb ? null : hitungPPH(objek);
    const bphtb = hitungBPHTB(objek);

    if ((!aphb && !pph) || !bphtb) {
        alert('Perhitungan pajak belum lengkap.');
        return;
    }

    // Simpan PPh berdasarkan ID objek
    if (pph) {
        daftarPajak.set(kunciPajak(objek.id, 'pph'), pph);
    }

    // Simpan BPHTB berdasarkan ID objek
    daftarPajak.set(
        kunciPajak(objek.id, 'bphtb:' + modeAktif()),
        bphtb
    );

    // Kirim hasil pajak ke modul lain
    kirimPerubahanPajak();

    Swal.fire({
    icon: 'success',
    title: 'Berhasil Disimpan',
    text: aphb ? 'BPHTB APHB berhasil disimpan.' : 'Perhitungan PPh dan BPHTB berhasil disimpan.',
    confirmButtonText: 'OK',
    confirmButtonColor: '#30345f',
    timer: 2200,
    timerProgressBar: true
});
});

    /* =========================================
       DATA DARI POIN 3
    ========================================= */

    document.addEventListener(
        'estimasi:layanan-berubah',
        function (event) {
            daftarLayanan = event.detail?.layanan || [];

            if (!adaLayananAJB() && !adaLayananAPHB() && daftarPajak.size) {
                daftarPajak.clear();
                kirimPerubahanPajak();
            }

            // Hapus hanya hasil pajak dari layanan yang tidak lagi dipilih.
            let berubah = false;
            for (const [key, item] of daftarPajak) {
                if ((item.layananPajak === 'aphb' && !adaLayananAPHB()) ||
                    (item.layananPajak === 'ajb' && !adaLayananAJB()) ||
                    (item.jenis === 'pph' && !adaLayananAJB())) {
                    daftarPajak.delete(key);
                    berubah = true;
                }
            }
            if (berubah) kirimPerubahanPajak();
            perbaruiPanel();
        }
    );

    /* =========================================
       DATA DARI POIN 4
    ========================================= */

    document.addEventListener(
        'estimasi:objek-berubah',
        function (event) {
            daftarObjek = event.detail?.objek || [];

            /* =========================================
               DETEKSI PERUBAHAN DASAR PAJAK
            ========================================= */

            let pajakPerluDiperbarui = false;

            const objekSekarang = new Set();

            daftarObjek.forEach(function (objek) {

                const id = String(objek.id);
                objekSekarang.add(id);

                const nilaiBaru = {
                    njop: Number(objek.njop) || 0,
                    transaksi: Number(objek.nilaiTransaksi) || 0
                };

                const nilaiLama = nilaiDasarObjek.get(id);

                if (nilaiLama && (
                    nilaiLama.njop !== nilaiBaru.njop ||
                    nilaiLama.transaksi !== nilaiBaru.transaksi
                )) {

                    for (const [kunci, pajak] of daftarPajak) {

                        if (String(pajak.objekId) === id) {
                            daftarPajak.delete(kunci);
                            pajakPerluDiperbarui = true;
                        }

                    }

                }

                nilaiDasarObjek.set(id, nilaiBaru);

            });

            // Bersihkan referensi objek yang dihapus.
            for (const id of nilaiDasarObjek.keys()) {

                if (!objekSekarang.has(id)) {
                    nilaiDasarObjek.delete(id);
                }

            }

            if (pajakPerluDiperbarui) {
                kirimPerubahanPajak();
            }


            // Hasil lama tidak boleh dipakai setelah
            // data objek berubah.

    // Hapus pajak hanya untuk objek yang sudah
    // tidak ada dalam daftar objek.

    const objekAktif = new Set(
        daftarObjek.map(objek => String(objek.id))
    );

    let pajakBerubah = false;

    for (const [kunci, pajak] of daftarPajak) {

        if (!objekAktif.has(String(pajak.objekId))) {
            daftarPajak.delete(kunci);
            pajakBerubah = true;
        }

    }

    if (pajakBerubah) {
        kirimPerubahanPajak();
    }


            perbaruiPilihanObjek();
        }
    );

    tombolSimpan.disabled = true;
    perbaruiPanel();

    /* =========================================
       PEMULIHAN PAJAK UNTUK MODE EDIT
    ========================================= */

    document.addEventListener(
        'estimasi:muat-pajak',
        function (event) {

            const dataPajak = event.detail?.pajak;

            if (!Array.isArray(dataPajak)) {
                return;
            }

            daftarPajak.clear();

            dataPajak.forEach(function (item) {

                const objekId =
                    item.objekId ?? item.objek_uuid;

                const jenis =
                    String(
                        item.jenis ?? item.jenis_pajak ?? ''
                    ).toLowerCase();

                if (!objekId ||
                    !['pph', 'bphtb'].includes(jenis)) {
                    return;
                }

                const layananPajak =
                    item.layananPajak ??
                    item.jenis_layanan_pajak ??
                    'ajb';

                const data = {
                    objekId: String(objekId),
                    namaObjek: item.namaObjek ?? '',
                    kabupaten: item.kabupaten ?? '',
                    jenis: jenis,
                    layananPajak:
                        jenis === 'bphtb'
                            ? layananPajak
                            : null,
                    dasar: Number(
                        item.dasar ??
                        item.dasar_pengenaan ??
                        0
                    ),
                    tarif: Number(item.tarif ?? 0),
                    pernah:
                        item.pernah ??
                        item.pernah_memperoleh_hak ??
                        null,
                    npoptkp: Number(item.npoptkp ?? 0),
                    nilaiKenaPajak: Number(
                        item.nilaiKenaPajak ??
                        item.nilai_kena_pajak ??
                        0
                    ),
                    jumlahAhliWaris:
                        item.jumlahAhliWaris ??
                        item.jumlah_ahli_waris ??
                        null,
                    jumlahPenerima:
                        item.jumlahPenerima ??
                        item.jumlah_penerima_hak ??
                        null,
                    sisaAhliWaris:
                        item.sisaAhliWaris ??
                        item.sisa_ahli_waris ??
                        null,
                    jumlah: Number(item.jumlah ?? 0)
                };

                const kunci = jenis === 'pph'
                    ? kunciPajak(objekId, 'pph')
                    : kunciPajak(
                        objekId,
                        'bphtb:' + layananPajak
                    );

                daftarPajak.set(kunci, data);

            });

            // Kirim data pajak yang dipulihkan
            // ke Ringkasan dan modul Simpan.
            kirimPerubahanPajak();

        }
    );

});

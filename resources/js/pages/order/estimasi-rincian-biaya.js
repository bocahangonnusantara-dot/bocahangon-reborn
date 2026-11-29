/* =========================================
   ESTIMASI BIAYA - BAGIAN 5
   RINCIAN BIAYA DAN PAJAK
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const tabel = document.getElementById(
        'estimasiDaftarRincian'
    );

    if (!tabel || document.getElementById('formBuatOrder')) return;

    let daftarLayanan = [];
    let daftarObjek = [];

    // Menyimpan pengaturan biaya berdasarkan ID layanan.
    const pengaturanBiaya = new Map();

    // ID objek tetap dipertahankan ketika objek diedit.
    const identitasObjek = new WeakMap();
    let nomorObjek = 0;

    let layananSedangDiedit = null;

    /* =========================================
       FUNGSI BANTU
    ========================================= */

    function buatSel(baris, nilai) {
        const sel = document.createElement('td');
        sel.textContent = nilai;
        baris.appendChild(sel);
        return sel;
    }

    function formatRupiah(nilai) {
        return 'Rp ' + Math.round(
            Number(nilai) || 0
        ).toLocaleString('id-ID');
    }

    function angkaRupiah(nilai) {
        return Number(
            String(nilai ?? '').replace(/\D/g, '')
        ) || 0;
    }

    function angkaDesimal(nilai) {
        return Number(
            String(nilai ?? '').replace(',', '.')
        );
    }

    function formatPersen(nilai) {
        return String(nilai).replace('.', ',');
    }

    function namaObjek(objek) {
        return objek.alasHak + ' No. ' + objek.nomor;
    }

    function buatPilihan(value, label) {
        const option = document.createElement('option');
        option.value = value;
        option.textContent = label;
        return option;
    }

    function buatInput(id, tipe = 'text') {
        const input = document.createElement('input');
        input.id = id;
        input.type = tipe;
        input.className = 'estimasi-input';
        return input;
    }

    function buatField(labelText, elemen) {
        const wrapper = document.createElement('div');
        wrapper.className = 'estimasi-form-group';

        const label = document.createElement('label');
        label.textContent = labelText;
        label.htmlFor = elemen.id;

        wrapper.appendChild(label);
        wrapper.appendChild(elemen);

        return wrapper;
    }

    /* =========================================
       IDENTITAS OBJEK

       Karena array Poin 4 belum mempunyai ID
       permanen, kita cocokkan objek berdasarkan
       referensi saat sinkronisasi.

       ID ini hanya digunakan di halaman.
    ========================================= */



        function sinkronkanObjek(dataBaru) {

    daftarObjek = dataBaru.map(function (objek) {
        return {
            id: String(objek.id),
            data: { ...objek }
        };
    });

    pengaturanBiaya.forEach(function (pengaturan) {
        if (
            pengaturan.objekId &&
            !daftarObjek.some(function (objek) {
                return objek.id === pengaturan.objekId;
            })
        ) {
            pengaturan.objekId = '';
        }
    });

    tampilkanRincian();
}

    /* =========================================
       PERHITUNGAN BIAYA
    ========================================= */

    function hitungBiaya(pengaturan) {

        if (!pengaturan || !pengaturan.dasar) {
            return null;
        }

        if (pengaturan.dasar === 'nominal') {

            const biaya = angkaRupiah(
                pengaturan.nominal
            );

            return {
                biaya: biaya,
                dasar: 'Nominal',
                rumus: 'Nominal manual: ' +
                    formatRupiah(biaya)
            };
        }

        const objek = daftarObjek.find(function (item) {
            return item.id === pengaturan.objekId;
        });

        if (!objek) return null;

        const data = objek.data;

        let nilaiDasar = 0;
        let namaDasar = '';

        if (pengaturan.dasar === 'njop') {
            nilaiDasar = Number(data.njop) || 0;
            namaDasar = 'Nilai NJOP';
        }

        if (pengaturan.dasar === 'transaksi') {
            nilaiDasar = Number(
                data.nilaiTransaksi
            ) || 0;
            namaDasar = 'Nilai Transaksi';
        }

        if (pengaturan.dasar === 'luas') {
            nilaiDasar = Number(
                data.luasTanah
            ) || 0;
            namaDasar = 'Luas Tanah';
        }

        let biaya = 0;
        let rumus = '';

        if (pengaturan.dasar === 'luas') {

            const tarif = angkaRupiah(
                pengaturan.tarif
            );

            biaya = nilaiDasar * tarif;

            rumus = nilaiDasar + ' m² × ' +
                formatRupiah(tarif) + '/m²';

        } else {

            const persen = angkaDesimal(
                pengaturan.persen
            );

            if (
                !Number.isFinite(persen) ||
                persen < 0
            ) {
                return null;
            }

            biaya = nilaiDasar * persen / 100;

            rumus = formatRupiah(nilaiDasar) +
                ' × ' + formatPersen(persen) + '%';
        }

        return {
            biaya: biaya,
            dasar: namaDasar,
            rumus: rumus,
            objek: namaObjek(data)
        };
    }

    /* =========================================
       FORM EDIT PERHITUNGAN
    ========================================= */

    function buatFormEdit(item) {

        const baris = document.createElement('tr');
        const sel = document.createElement('td');

        sel.colSpan = 5;

        const panel = document.createElement('div');
        panel.className = 'estimasi-form-content';

        const judul = document.createElement('h3');
        judul.textContent = 'Pengaturan Biaya: ' +
            item.uraian;

        panel.appendChild(judul);

        const tersimpan = pengaturanBiaya.get(
            String(item.id)
        ) || {};

        const pilihDasar = document.createElement('select');
        pilihDasar.id = 'rincianDasar';
        pilihDasar.className = 'estimasi-input';

        [
            ['', '-- Pilih Dasar Perhitungan --'],
            ['nominal', 'Nominal Manual'],
            ['njop', 'Nilai NJOP × Persentase'],
            ['transaksi', 'Nilai Transaksi × Persentase'],
            ['luas', 'Luas Tanah × Tarif per m²']
        ].forEach(function (pilihan) {
            pilihDasar.appendChild(
                buatPilihan(pilihan[0], pilihan[1])
            );
        });

        pilihDasar.value = tersimpan.dasar || '';

        const pilihObjek = document.createElement('select');
        pilihObjek.id = 'rincianObjek';
        pilihObjek.className = 'estimasi-input';

        pilihObjek.appendChild(
            buatPilihan('', '-- Pilih Data Objek --')
        );

        daftarObjek.forEach(function (objek) {
            pilihObjek.appendChild(
                buatPilihan(
                    objek.id,
                    namaObjek(objek.data)
                )
            );
        });

        pilihObjek.value = tersimpan.objekId || '';

        const inputPersen = buatInput(
            'rincianPersen',
            'text'
        );

        inputPersen.placeholder = 'Contoh: 0,5 atau 1';
        inputPersen.value = tersimpan.persen ?? '';

        const inputTarif = buatInput('rincianTarif');
        inputTarif.placeholder = 'Tarif per m²';
        inputTarif.value = tersimpan.tarif ?? '';

        const inputNominal = buatInput('rincianNominal');
        inputNominal.placeholder = 'Nominal biaya';
        inputNominal.value = tersimpan.nominal ?? '';

        [inputTarif, inputNominal].forEach(function (input) {
            input.addEventListener('input', function () {
                input.value = String(input.value)
                    .replace(/\D/g, '')
                    .replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            });
        });

        const fieldDasar = buatField(
            'Dasar Perhitungan',
            pilihDasar
        );

        const fieldObjek = buatField(
            'Pilih Objek dari Poin 4',
            pilihObjek
        );

        const fieldPersen = buatField(
            'Persentase Biaya (%) — Input Manual',
            inputPersen
        );

        const fieldTarif = buatField(
            'Tarif per m² (Rp)',
            inputTarif
        );

        const fieldNominal = buatField(
            'Nominal Biaya (Rp)',
            inputNominal
        );

        const informasi = document.createElement('p');

        const hasil = document.createElement('div');
        hasil.className = 'estimasi-rincian-preview';

        const tombolSimpan = document.createElement('button');
        tombolSimpan.type = 'button';
        tombolSimpan.textContent = 'Simpan Perhitungan';
        tombolSimpan.className = 'estimasi-btn-edit-objek';

        const tombolBatal = document.createElement('button');
        tombolBatal.type = 'button';
        tombolBatal.textContent = 'Batal';
        tombolBatal.className = 'estimasi-btn-batal-objek';

        function ambilPengaturan() {
            return {
                dasar: pilihDasar.value,
                objekId: pilihObjek.value,
                persen: inputPersen.value.trim(),
                tarif: inputTarif.value,
                nominal: inputNominal.value
            };
        }

        function perbaruiForm() {

            const dasar = pilihDasar.value;

            fieldObjek.hidden = (
                !dasar || dasar === 'nominal'
            );

            fieldPersen.hidden = !(
                dasar === 'njop' ||
                dasar === 'transaksi'
            );

            fieldTarif.hidden = dasar !== 'luas';
            fieldNominal.hidden = dasar !== 'nominal';

            const perhitungan = hitungBiaya(
                ambilPengaturan()
            );

            if (perhitungan) {
                hasil.textContent =
                    'Rumus: ' + perhitungan.rumus +
                    ' | Hasil: ' +
                    formatRupiah(perhitungan.biaya);
            } else {
                hasil.textContent =
                    'Lengkapi dasar perhitungan dan Data Objek.';
            }
        }

        [
            pilihDasar,
            pilihObjek,
            inputPersen,
            inputTarif,
            inputNominal
        ].forEach(function (field) {
            field.addEventListener(
                'input',
                perbaruiForm
            );
            field.addEventListener(
                'change',
                perbaruiForm
            );
        });

        tombolSimpan.addEventListener('click', function () {

            const pengaturan = ambilPengaturan();

            if (!pengaturan.dasar) {
                alert('Pilih Dasar Perhitungan.');
                return;
            }

            if (
                pengaturan.dasar !== 'nominal' &&
                !pengaturan.objekId
            ) {
                alert('Pilih Data Objek dari Poin 4.');
                return;
            }

            if (
                ['njop', 'transaksi'].includes(
                    pengaturan.dasar
                )
            ) {
                const persen = angkaDesimal(
                    pengaturan.persen
                );

                if (
                    pengaturan.persen === '' ||
                    !Number.isFinite(persen) ||
                    persen < 0
                ) {
                    alert('Masukkan persentase yang benar.');
                    return;
                }

                if (persen > 2.5) {
                    const lanjut = confirm(
                        'Persentase melebihi 2,5%. ' +
                        'Apakah tetap ingin melanjutkan?'
                    );

                    if (!lanjut) return;
                }
            }

            if (
                pengaturan.dasar === 'luas' &&
                pengaturan.tarif === ''
            ) {
                alert('Masukkan tarif per m².');
                return;
            }

            if (
                pengaturan.dasar === 'nominal' &&
                pengaturan.nominal === ''
            ) {
                alert('Masukkan nominal biaya.');
                return;
            }

            const perhitungan = hitungBiaya(
                pengaturan
            );

            if (!perhitungan) {
                alert('Perhitungan belum lengkap.');
                return;
            }

            pengaturanBiaya.set(
                String(item.id),
                pengaturan
            );

            layananSedangDiedit = null;
            tampilkanRincian();
        });

        tombolBatal.addEventListener('click', function () {
            layananSedangDiedit = null;
            tampilkanRincian();
        });

        const aksi = document.createElement('div');
        aksi.className = 'estimasi-objek-aksi';

        aksi.appendChild(tombolBatal);
        aksi.appendChild(tombolSimpan);

        panel.appendChild(fieldDasar);
        panel.appendChild(fieldObjek);
        panel.appendChild(fieldPersen);
        panel.appendChild(fieldTarif);
        panel.appendChild(fieldNominal);
        panel.appendChild(informasi);
        panel.appendChild(hasil);
        panel.appendChild(aksi);

        sel.appendChild(panel);
        baris.appendChild(sel);

        perbaruiForm();

        return baris;
    }
/* =========================================
   KIRIM BIAYA JASA KE POIN 6
========================================= */

function kirimPerubahanBiaya() {

    const rincian = daftarLayanan
        .map(function (item) {

            const pengaturan = pengaturanBiaya.get(
                String(item.id)
            );

            const perhitungan = hitungBiaya(pengaturan);

            if (!perhitungan) return null;


return {
    layananId: String(item.id),
    uraian: item.uraian,
    jenis: 'jasa',

    objekId: pengaturan.objekId || null,
    namaObjek: perhitungan.objek || '',

    dasarKode: pengaturan.dasar,
    dasar: perhitungan.dasar,

    persen: ['njop', 'transaksi'].includes(pengaturan.dasar)
        ? angkaDesimal(pengaturan.persen)
        : null,

    tarif: pengaturan.dasar === 'luas'
        ? angkaRupiah(pengaturan.tarif)
        : null,

    nominal: pengaturan.dasar === 'nominal'
        ? angkaRupiah(pengaturan.nominal)
        : null,

    rumus: perhitungan.rumus,
    jumlah: Math.round(perhitungan.biaya)
};


        })
        .filter(Boolean);

    document.dispatchEvent(
        new CustomEvent('estimasi:biaya-berubah', {
            detail: {
                biaya: rincian
            }
        })
    );
}
    /* =========================================
       TAMPILKAN TABEL RINCIAN
    ========================================= */

    function tampilkanRincian() {

        tabel.replaceChildren();

        if (daftarLayanan.length === 0) {

            const baris = document.createElement('tr');
            const sel = buatSel(
                baris,
                'Belum ada layanan dipilih.'
            );

            sel.colSpan = 5;
            sel.className = 'text-center';

            tabel.appendChild(baris);
            kirimPerubahanBiaya();
            return;
        }

        daftarLayanan.forEach(function (item, index) {

            const baris = document.createElement('tr');

            const pengaturan = pengaturanBiaya.get(
                String(item.id)

            );
            const perhitungan = hitungBiaya(
                pengaturan
            );

            buatSel(baris, index + 1);
            buatSel(baris, item.uraian);

            const selDasar = document.createElement('td');

            if (perhitungan) {

                const nama = document.createElement('strong');
                nama.textContent = perhitungan.dasar;

                const rumus = document.createElement('div');
                rumus.textContent = perhitungan.rumus;

                selDasar.appendChild(nama);

                if (perhitungan.objek) {
                    const objek = document.createElement('div');
                    objek.textContent =
                        'Objek: ' + perhitungan.objek;
                    selDasar.appendChild(objek);
                }

                selDasar.appendChild(rumus);

            } else {
                selDasar.textContent = pengaturan
                    ? 'Perlu diperbarui'
                    : '-';
            }

            baris.appendChild(selDasar);

            buatSel(
                baris,
                perhitungan
                    ? formatRupiah(perhitungan.biaya)
                    : '-'
            );

            const selAksi = document.createElement('td');

            const tombolEdit = document.createElement('button');
            tombolEdit.type = 'button';
            tombolEdit.textContent = pengaturan
                ? 'Edit'
                : 'Atur';

            tombolEdit.className =
                'estimasi-btn-edit-objek';

            tombolEdit.addEventListener('click', function () {
                layananSedangDiedit =
                    layananSedangDiedit === String(item.id)
                        ? null
                        : String(item.id);

                tampilkanRincian();
            });

            selAksi.appendChild(tombolEdit);
            baris.appendChild(selAksi);
            tabel.appendChild(baris);

            if (layananSedangDiedit === String(item.id)) {
                tabel.appendChild(buatFormEdit(item));
            }
        });

        kirimPerubahanBiaya();
    }

    /* =========================================
       TERIMA DATA DARI POIN 3
    ========================================= */

    document.addEventListener(
        'estimasi:layanan-berubah',
        function (event) {

            daftarLayanan = event.detail.layanan || [];

            // Hapus pengaturan untuk layanan yang
            // sudah tidak dipilih.
            const ids = new Set(
                daftarLayanan.map(function (item) {
                    return String(item.id);
                })
            );

            pengaturanBiaya.forEach(function (_, id) {
                if (!ids.has(id)) {
                    pengaturanBiaya.delete(id);
                }
            });

            if (
                layananSedangDiedit &&
                !ids.has(layananSedangDiedit)
            ) {
                layananSedangDiedit = null;
            }

            tampilkanRincian();
        }
    );

    /* =========================================
       TERIMA DATA DARI POIN 4
    ========================================= */

    document.addEventListener(
        'estimasi:objek-berubah',
        function (event) {

            sinkronkanObjek(event.detail.objek || []);

        }
    );

    tampilkanRincian();

    /* =========================================
       PEMULIHAN RINCIAN BIAYA UNTUK MODE EDIT
    ========================================= */

    document.addEventListener(
        'estimasi:muat-rincian',
        function (event) {

            const rincian = event.detail?.rincian;

            if (!Array.isArray(rincian)) {
                return;
            }

            pengaturanBiaya.clear();
            layananSedangDiedit = null;

            rincian.forEach(function (item) {

                const layananId =
                    item.layananId ?? item.layanan_id;

                if (!layananId) {
                    return;
                }

                const dasar =
                    item.dasarKode ??
                    item.dasar_perhitungan ??
                    '';

                const objekId =
                    item.objekId ??
                    item.objek_uuid ??
                    '';

                pengaturanBiaya.set(
                    String(layananId),
                    {
                        dasar: dasar,
                        objekId: objekId || '',
                        persen:
                            item.persen ??
                            item.persentase ??
                            '',
                        tarif:
                            item.tarif ??
                            item.tarif_per_m2 ??
                            '',
                        nominal:
                            item.nominal ??
                            item.nominal_manual ??
                            ''
                    }
                );

            });

            tampilkanRincian();

        }
    );

});

/* BUAT ORDER - MULTIOBJEK */
/* =========================================
   ESTIMASI BIAYA - BAGIAN 5
   RINCIAN BIAYA DAN PAJAK
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const tabel = document.getElementById(
        'estimasiDaftarRincian'
    );

    if (!tabel || !document.getElementById('formBuatOrder')) return;

    let daftarLayanan = [];
    let daftarObjek = [];

    // Menyimpan pengaturan biaya berdasarkan ID layanan.
    const pengaturanBiaya = new Map();

    // ID objek tetap dipertahankan ketika objek diedit.
    const identitasObjek = new WeakMap();
    let nomorObjek = 0;

    let layananSedangDiedit = null;
    let nomorRincian = 0;
    const kunciBaru = () => String(++nomorRincian);
    const rincianLayanan = item => [...pengaturanBiaya.entries()].filter(([, p]) => p.layananId === String(item.id));

    /* =========================================
       FUNGSI BANTU
    ========================================= */

    function buatSel(baris, nilai) {
        const sel = document.createElement('td');
        sel.textContent = nilai;
        baris.appendChild(sel);
        return sel;
    }

    function formatRupiah(nilai) {
        return Math.round(
            Number(nilai) || 0
        ).toLocaleString('id-ID');
    }

    function angkaRupiah(nilai) {
        return Number(
            String(nilai ?? '').replace(/\D/g, '')
        ) || 0;
    }

    function angkaDesimal(nilai) {
        return Number(
            String(nilai ?? '').replace(',', '.')
        );
    }

    function formatPersen(nilai) {
        return String(nilai).replace('.', ',');
    }

    function namaObjek(objek) {
        return objek.alasHak + ' No. ' + objek.nomor;
    }

    function buatPilihan(value, label) {
        const option = document.createElement('option');
        option.value = value;
        option.textContent = label;
        return option;
    }

    function buatInput(id, tipe = 'text') {
        const input = document.createElement('input');
        input.id = id;
        input.type = tipe;
        input.className = 'estimasi-input';
        return input;
    }

    function buatField(labelText, elemen) {
        const wrapper = document.createElement('div');
        wrapper.className = 'estimasi-form-group';

        const label = document.createElement('label');
        label.textContent = labelText;
        label.htmlFor = elemen.id;

        wrapper.appendChild(label);
        wrapper.appendChild(elemen);

        return wrapper;
    }

    /* =========================================
       IDENTITAS OBJEK

       Karena array Poin 4 belum mempunyai ID
       permanen, kita cocokkan objek berdasarkan
       referensi saat sinkronisasi.

       ID ini hanya digunakan di halaman.
    ========================================= */



        function sinkronkanObjek(dataBaru) {

    daftarObjek = dataBaru.map(function (objek) {
        return {
            id: String(objek.id),
            data: { ...objek }
        };
    });

    pengaturanBiaya.forEach(function (pengaturan) {
        if (
            pengaturan.objekId &&
            !daftarObjek.some(function (objek) {
                return objek.id === pengaturan.objekId;
            })
        ) {
            /* Keep original ID until explicitly edited or removed. */
        }
    });

    tampilkanRincian();
}

    /* =========================================
       PERHITUNGAN BIAYA
    ========================================= */

    function hitungBiaya(pengaturan) {

        if (!pengaturan || !pengaturan.dasar || (pengaturan.objekId && !daftarObjek.some(o => o.id === pengaturan.objekId))) {
            return null;
        }

        if (pengaturan.dasar === 'nominal') {

            const biaya = angkaRupiah(
                pengaturan.nominal
            );

            return {
                biaya: biaya,
                dasar: 'Nominal',
                rumus: 'Nominal manual: ' +
                    formatRupiah(biaya),
                objek: pengaturan.objekId ? namaObjek(daftarObjek.find(o => o.id === pengaturan.objekId).data) : ''
            };
        }

        const objek = daftarObjek.find(function (item) {
            return item.id === pengaturan.objekId;
        });

        if (!objek) return null;

        const data = objek.data;

        let nilaiDasar = 0;
        let namaDasar = '';

        if (pengaturan.dasar === 'njop') {
            nilaiDasar = Number(data.njop) || 0;
            namaDasar = 'Nilai NJOP';
        }

        if (pengaturan.dasar === 'transaksi') {
            nilaiDasar = Number(
                data.nilaiTransaksi
            ) || 0;
            namaDasar = 'Nilai Transaksi';
        }

        if (pengaturan.dasar === 'luas') {
            nilaiDasar = Number(
                data.luasTanah
            ) || 0;
            namaDasar = 'Luas Tanah';
        }

        let biaya = 0;
        let rumus = '';

        if (pengaturan.dasar === 'luas') {

            const tarif = angkaRupiah(
                pengaturan.tarif
            );

            biaya = nilaiDasar * tarif;

            rumus = nilaiDasar + ' m² × ' +
                formatRupiah(tarif) + '/m²';

        } else {

            const persen = angkaDesimal(
                pengaturan.persen
            );

            if (
                !Number.isFinite(persen) ||
                persen < 0
            ) {
                return null;
            }

            biaya = nilaiDasar * persen / 100;

            rumus = formatRupiah(nilaiDasar) +
                ' × ' + formatPersen(persen) + '%';
        }

        return {
            biaya: biaya,
            dasar: namaDasar,
            rumus: rumus,
            objek: namaObjek(data)
        };
    }

    /* =========================================
       FORM EDIT PERHITUNGAN
    ========================================= */

    function buatFormEdit(item, kunci) {

        const baris = document.createElement('tr');
        const sel = document.createElement('td');

        sel.colSpan = 5;

        const panel = document.createElement('div');
        panel.className = 'estimasi-form-content';

        const judul = document.createElement('h3');
        judul.textContent = 'Pengaturan Biaya: ' +
            item.uraian;

        panel.appendChild(judul);

        const tersimpan = pengaturanBiaya.get(
            kunci
        ) || {};

        const pilihDasar = document.createElement('select');
        pilihDasar.id = 'rincianDasar';
        pilihDasar.className = 'estimasi-input';

        [
            ['', '-- Pilih Dasar Perhitungan --'],
            ['nominal', 'Nominal Manual'],
            ['njop', 'Nilai NJOP × Persentase'],
            ['transaksi', 'Nilai Transaksi × Persentase'],
            ['luas', 'Luas Tanah × Tarif per m²']
        ].forEach(function (pilihan) {
            pilihDasar.appendChild(
                buatPilihan(pilihan[0], pilihan[1])
            );
        });

        pilihDasar.value = tersimpan.dasar || '';

        const pilihObjek = document.createElement('select');
        pilihObjek.id = 'rincianObjek';
        pilihObjek.className = 'estimasi-input';

        pilihObjek.appendChild(
            buatPilihan('', '-- Tanpa Objek / Pekerjaan Umum --')
        );

        daftarObjek.forEach(function (objek) {
            pilihObjek.appendChild(
                buatPilihan(
                    objek.id,
                    namaObjek(objek.data)
                )
            );
        });

        pilihObjek.value = tersimpan.objekId || '';

        const inputPersen = buatInput(
            'rincianPersen',
            'text'
        );

        inputPersen.placeholder = 'Contoh: 0,5 atau 1';
        inputPersen.value = tersimpan.persen ?? '';

        const inputTarif = buatInput('rincianTarif');
        inputTarif.placeholder = 'Tarif per m²';
        inputTarif.value = tersimpan.tarif ?? '';

        const inputNominal = buatInput('rincianNominal');
        inputNominal.placeholder = 'Nominal biaya';
        inputNominal.value = tersimpan.nominal ?? '';

        [inputTarif, inputNominal].forEach(function (input) {
            input.addEventListener('input', function () {
                input.value = String(input.value)
                    .replace(/\D/g, '')
                    .replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            });
        });

        const fieldDasar = buatField(
            'Dasar Perhitungan',
            pilihDasar
        );

        const fieldObjek = buatField(
            'Pilih Objek dari Poin 4',
            pilihObjek
        );

        const fieldPersen = buatField(
            'Persentase Biaya (%) — Input Manual',
            inputPersen
        );

        const fieldTarif = buatField(
            'Tarif per m² (Rp)',
            inputTarif
        );

        const fieldNominal = buatField(
            'Nominal Biaya (Rp)',
            inputNominal
        );

        const informasi = document.createElement('p');

        const hasil = document.createElement('div');
        hasil.className = 'estimasi-rincian-preview';

        const tombolSimpan = document.createElement('button');
        tombolSimpan.type = 'button';
        tombolSimpan.textContent = 'Simpan Perhitungan';
        tombolSimpan.className = 'estimasi-btn-edit-objek';

        const tombolBatal = document.createElement('button');
        tombolBatal.type = 'button';
        tombolBatal.textContent = 'Batal';
        tombolBatal.className = 'estimasi-btn-batal-objek';

        function ambilPengaturan() {
            return {
                layananId: String(item.id),
                dasar: pilihDasar.value,
                objekId: pilihObjek.value,
                persen: inputPersen.value.trim(),
                tarif: inputTarif.value,
                nominal: inputNominal.value
            };
        }

        function perbaruiForm() {

            const dasar = pilihDasar.value;

            fieldObjek.hidden = (
                !dasar
            );

            fieldPersen.hidden = !(
                dasar === 'njop' ||
                dasar === 'transaksi'
            );

            fieldTarif.hidden = dasar !== 'luas';
            fieldNominal.hidden = dasar !== 'nominal';

            const perhitungan = hitungBiaya(
                ambilPengaturan()
            );

            if (perhitungan) {
                hasil.textContent =
                    'Rumus: ' + perhitungan.rumus +
                    ' | Hasil: ' +
                    formatRupiah(perhitungan.biaya);
            } else {
                hasil.textContent =
                    'Lengkapi dasar perhitungan dan Data Objek.';
            }
        }

        [
            pilihDasar,
            pilihObjek,
            inputPersen,
            inputTarif,
            inputNominal
        ].forEach(function (field) {
            field.addEventListener(
                'input',
                perbaruiForm
            );
            field.addEventListener(
                'change',
                perbaruiForm
            );
        });

        tombolSimpan.addEventListener('click', function () {

            const pengaturan = ambilPengaturan();

            if (!pengaturan.dasar) {
                alert('Pilih Dasar Perhitungan.');
                return;
            }

            if (
                pengaturan.dasar !== 'nominal' &&
                !pengaturan.objekId
            ) {
                alert('Pilih Data Objek dari Poin 4.');
                return;
            }

            if (
                ['njop', 'transaksi'].includes(
                    pengaturan.dasar
                )
            ) {
                const persen = angkaDesimal(
                    pengaturan.persen
                );

                if (
                    pengaturan.persen === '' ||
                    !Number.isFinite(persen) ||
                    persen < 0
                ) {
                    alert('Masukkan persentase yang benar.');
                    return;
                }

                if (persen > 2.5) {
                    const lanjut = confirm(
                        'Persentase melebihi 2,5%. ' +
                        'Apakah tetap ingin melanjutkan?'
                    );

                    if (!lanjut) return;
                }
            }

            if (
                pengaturan.dasar === 'luas' &&
                pengaturan.tarif === ''
            ) {
                alert('Masukkan tarif per m².');
                return;
            }

            if (
                pengaturan.dasar === 'nominal' &&
                pengaturan.nominal === ''
            ) {
                alert('Masukkan nominal biaya.');
                return;
            }

            const perhitungan = hitungBiaya(
                pengaturan
            );

            if (!perhitungan) {
                alert('Perhitungan belum lengkap.');
                return;
            }

            if (rincianLayanan(item).some(([id, p]) => id !== kunci && (p.objekId || '') === (pengaturan.objekId || ''))) {
                alert('Rincian layanan untuk objek ini sudah ada. Gunakan Edit.');
                return;
            }
            pengaturanBiaya.set(kunci || kunciBaru(), pengaturan);

            layananSedangDiedit = null;
            tampilkanRincian();
        });

        tombolBatal.addEventListener('click', function () {
            layananSedangDiedit = null;
            tampilkanRincian();
        });

        const aksi = document.createElement('div');
        aksi.className = 'estimasi-objek-aksi';

        aksi.appendChild(tombolBatal);
        aksi.appendChild(tombolSimpan);

        panel.appendChild(fieldDasar);
        panel.appendChild(fieldObjek);
        panel.appendChild(fieldPersen);
        panel.appendChild(fieldTarif);
        panel.appendChild(fieldNominal);
        panel.appendChild(informasi);
        panel.appendChild(hasil);
        panel.appendChild(aksi);

        sel.appendChild(panel);
        baris.appendChild(sel);

        perbaruiForm();

        return baris;
    }
/* =========================================
   KIRIM BIAYA JASA KE POIN 6
========================================= */

function kirimPerubahanBiaya() {

    const rincian = daftarLayanan
        .flatMap(function (item) {
          return rincianLayanan(item).map(function ([kunci, pengaturan]) {

            const perhitungan = hitungBiaya(pengaturan);

            if (!perhitungan) return null;


return {
    layananId: String(item.id),
    uraian: item.uraian,
    jenis: 'jasa',

    objekId: pengaturan.objekId || null,
    namaObjek: perhitungan.objek || '',

    dasarKode: pengaturan.dasar,
    dasar: perhitungan.dasar,

    persen: ['njop', 'transaksi'].includes(pengaturan.dasar)
        ? angkaDesimal(pengaturan.persen)
        : null,

    tarif: pengaturan.dasar === 'luas'
        ? angkaRupiah(pengaturan.tarif)
        : null,

    nominal: pengaturan.dasar === 'nominal'
        ? angkaRupiah(pengaturan.nominal)
        : null,

    rumus: perhitungan.rumus,
    jumlah: Math.round(perhitungan.biaya)
};


          });
        })
        .filter(Boolean);

    document.dispatchEvent(
        new CustomEvent('estimasi:biaya-berubah', {
            detail: {
                biaya: rincian
            }
        })
    );
}
    /* =========================================
       TAMPILKAN TABEL RINCIAN
    ========================================= */

    function tampilkanRincian() {

        tabel.replaceChildren();

        if (daftarLayanan.length === 0) {

            const baris = document.createElement('tr');
            const sel = buatSel(
                baris,
                'Belum ada layanan dipilih.'
            );

            sel.colSpan = 5;
            sel.className = 'text-center';

            tabel.appendChild(baris);
            kirimPerubahanBiaya();
            return;
        }

        let nomor = 0;
        daftarLayanan.forEach(function (item) {
            const entries = rincianLayanan(item);
            const rows = entries.length ? entries : [[null, null]];
            rows.forEach(function ([kunci, pengaturan]) {
                const baris = document.createElement('tr');
            const perhitungan = hitungBiaya(
                pengaturan
            );

            buatSel(baris, ++nomor);
            buatSel(baris, item.uraian);

            const selDasar = document.createElement('td');

            if (perhitungan) {

                const nama = document.createElement('strong');
                nama.textContent = perhitungan.dasar;

                const rumus = document.createElement('div');
                rumus.textContent = perhitungan.rumus;

                selDasar.appendChild(nama);

                if (perhitungan.objek) {
                    const objek = document.createElement('div');
                    objek.textContent =
                        'Objek: ' + perhitungan.objek;
                    selDasar.appendChild(objek);
                }

                selDasar.appendChild(rumus);

            } else {
                selDasar.textContent = pengaturan
                    ? 'Perlu diperbarui'
                    : '-';
            }

            baris.appendChild(selDasar);

            buatSel(
                baris,
                perhitungan
                    ? formatRupiah(perhitungan.biaya)
                    : '-'
            );

            const selAksi = document.createElement('td');

            const tombolEdit = document.createElement('button');
            tombolEdit.type = 'button';
            tombolEdit.textContent = pengaturan
                ? 'Edit'
                : 'Atur';

            tombolEdit.className =
                'estimasi-btn-edit-objek';

            tombolEdit.addEventListener('click', function () {
                layananSedangDiedit = { layananId: String(item.id), kunci };
                tampilkanRincian();
            });
            selAksi.appendChild(tombolEdit);
            if (pengaturan) {
                const hapus = document.createElement('button');
                hapus.type = 'button';
                hapus.className = 'estimasi-btn-batal-objek';
                hapus.textContent = 'Hapus';
                hapus.addEventListener('click', function () {
                    if (!confirm('Hapus rincian biaya ini?')) return;
                    pengaturanBiaya.delete(kunci);
                    layananSedangDiedit = null;
                    tampilkanRincian();
                });
                selAksi.appendChild(hapus);
            }
            baris.appendChild(selAksi);
            tabel.appendChild(baris);
            if (layananSedangDiedit?.layananId === String(item.id) && layananSedangDiedit.kunci === kunci) {
                tabel.appendChild(buatFormEdit(item, kunci));
            }
            });
            if (entries.length) {
                const baris = document.createElement('tr');
                const sel = document.createElement('td');
                sel.colSpan = 5;
                const tambah = document.createElement('button');
                tambah.type = 'button';
                tambah.className = 'estimasi-btn-edit-objek';
                tambah.textContent = '+ Tambah Rincian ' + item.uraian;
                tambah.addEventListener('click', function () {
                    layananSedangDiedit = { layananId: String(item.id), kunci: null };
                    tampilkanRincian();
                });
                sel.appendChild(tambah);
                baris.appendChild(sel);
                tabel.appendChild(baris);
                if (layananSedangDiedit?.layananId === String(item.id) && layananSedangDiedit.kunci === null) {
                    tabel.appendChild(buatFormEdit(item, null));
                }
            }
        });

        kirimPerubahanBiaya();
    }

    /* =========================================
       TERIMA DATA DARI POIN 3
    ========================================= */

    document.addEventListener(
        'estimasi:layanan-berubah',
        function (event) {

            daftarLayanan = event.detail.layanan || [];

            // Hapus pengaturan untuk layanan yang
            // sudah tidak dipilih.
            const ids = new Set(
                daftarLayanan.map(function (item) {
                    return String(item.id);
                })
            );

            pengaturanBiaya.forEach(function (p, id) {
                if (!ids.has(p.layananId)) {
                    pengaturanBiaya.delete(id);
                }
            });

            if (
                layananSedangDiedit &&
                !ids.has(layananSedangDiedit.layananId)
            ) {
                layananSedangDiedit = null;
            }

            tampilkanRincian();
        }
    );

    /* =========================================
       TERIMA DATA DARI POIN 4
    ========================================= */

    document.addEventListener(
        'estimasi:objek-berubah',
        function (event) {

            sinkronkanObjek(event.detail.objek || []);

        }
    );

    tampilkanRincian();

    /* =========================================
       PEMULIHAN RINCIAN BIAYA UNTUK MODE EDIT
    ========================================= */

    document.addEventListener(
        'estimasi:muat-rincian',
        function (event) {

            const rincian = event.detail?.rincian;

            if (!Array.isArray(rincian)) {
                return;
            }

            pengaturanBiaya.clear();
            layananSedangDiedit = null;

            rincian.forEach(function (item) {

                const layananId =
                    item.layananId ?? item.layanan_id;

                if (!layananId) {
                    return;
                }

                const dasar =
                    item.dasarKode ??
                    item.dasar_perhitungan ??
                    '';

                const objekId =
                    item.objekId ??
                    item.objek_uuid ??
                    '';

                pengaturanBiaya.set(
                    kunciBaru(),
                    {
                        layananId: String(layananId),
                        dasar: dasar,
                        objekId: String(objekId || ''),
                        persen:
                            item.persen ??
                            item.persentase ??
                            '',
                        tarif:
                            item.tarif ?? (item.tarif_per_m2 == null ? '' : String(Number(item.tarif_per_m2))),
                        nominal:
                            item.nominal ?? (item.nominal_manual == null ? '' : String(Number(item.nominal_manual)))
                    }
                );

            });

            tampilkanRincian();

        }
    );

});

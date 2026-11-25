document.addEventListener('DOMContentLoaded', function () {

    const form =
    document.getElementById('formEstimasiBiaya') ||
    document.getElementById('formBuatOrder');

if (!form) return;

    /* =========================================
       ACCORDION FORMULIR
    ========================================= */

    const sections = form.querySelectorAll(
        '.estimasi-form-section'
    );

    const bukaSemua =
    document.getElementById('estimasiBukaSemua') ||
    document.getElementById('orderBukaSemua');

const tutupSemua =
    document.getElementById('estimasiTutupSemua') ||
    document.getElementById('orderTutupSemua');

    let aksiMassal = false;

    sections.forEach(function (section) {

        section.addEventListener('click', function (event) {

            if (!event.target.closest('summary')) return;

            if (!section.open && !aksiMassal) {

                sections.forEach(function (otherSection) {

                    if (otherSection !== section) {
                        otherSection.open = false;
                    }

                });

            }

        });

    });

    // BUKA SEMUA
    bukaSemua?.addEventListener('click', function () {

        aksiMassal = true;

        sections.forEach(function (section) {
            section.open = true;
        });

        aksiMassal = false;

    });

    // TUTUP SEMUA
    tutupSemua?.addEventListener('click', function () {

        aksiMassal = true;

        sections.forEach(function (section) {
            section.open = false;
        });

        aksiMassal = false;

    });


    /* =========================================
       BAGIAN 2 - IDENTITAS KLIEN
    ========================================= */

    const sumberKlien =
        document.getElementById('sumber_klien');

    const klienTerdaftar =
        document.getElementById('estimasiKlienTerdaftar');

    const calonKlien =
        document.getElementById('estimasiCalonKlien');

    if (sumberKlien && klienTerdaftar && calonKlien) {

        function tampilkanFormKlien() {

            const isCalon = sumberKlien.value === 'calon';

            klienTerdaftar.hidden = isCalon;
            calonKlien.hidden = !isCalon;

            klienTerdaftar
                .querySelectorAll('input, select, textarea')
                .forEach(function (field) {
                    field.disabled = isCalon;
                });

            calonKlien
                .querySelectorAll('input, select, textarea')
                .forEach(function (field) {
                    field.disabled = !isCalon;
                });

        }

        sumberKlien.addEventListener(
            'change',
            tampilkanFormKlien
        );

        tampilkanFormKlien();

    }

/* =========================================
   BAGIAN 4 - DATA OBJEK
========================================= */

const tombolTambahObjek =
    document.getElementById('estimasiTambahObjek');

const tombolBatalObjek =
    document.getElementById('estimasiBatalObjek');

const tombolSimpanObjek =
    document.getElementById('estimasiSimpanObjek');

const formObjek =
    document.getElementById('estimasiFormObjek');

const tabelObjek =
    document.getElementById('estimasiDaftarObjek');

const inputNJOP =
    document.getElementById('objek_njop');

const inputTransaksi =
    document.getElementById('objek_nilai_transaksi');

// PENGAMAN ELEMEN DATA OBJEK
if (
    !tombolTambahObjek ||
    !tombolBatalObjek ||
    !tombolSimpanObjek ||
    !formObjek ||
    !tabelObjek ||
    !inputNJOP ||
    !inputTransaksi
) return;

// DATA OBJEK SEMENTARA
const dataObjekEstimasi = [];

/* =========================================
   SINKRONISASI DATA OBJEK KE POIN 5
========================================= */

function kirimPerubahanDataObjek() {

    document.dispatchEvent(
        new CustomEvent('estimasi:objek-berubah', {
            detail: {
                objek: dataObjekEstimasi.map(function (item) {
                    return { ...item };
                })
            }
        })
    );

}
// null = tambah objek baru
// angka = edit objek pada indeks tersebut
let indexEditObjek = null;


/* =========================================
   FORMAT RUPIAH
========================================= */

function formatRupiahObjek(nilai) {

    const angka = String(nilai ?? '').replace(/\D/g, '');

    if (!angka) return '';

    return Number(angka).toLocaleString('id-ID');
}

function angkaRupiahObjek(nilai) {

    return Number(
        String(nilai ?? '').replace(/\D/g, '')
    ) || 0;
}

[inputNJOP, inputTransaksi].forEach(function (input) {

    if (!input) return;

    input.addEventListener('input', function () {
        input.value = formatRupiahObjek(input.value);
    });

});


/* =========================================
   AMBIL DAN ISI NILAI FORMULIR
========================================= */

function ambilNilaiObjek(id) {

    return document.getElementById(id)?.value.trim() || '';
}

function isiNilaiObjek(id, nilai) {

    const field = document.getElementById(id);

    if (field) {
        field.value = nilai ?? '';
    }
}

/* =========================================
   AMBIL DATA WILAYAH OBJEK
========================================= */

function ambilWilayahObjek(id) {

    const select = document.getElementById(id);

    if (!select || !select.value) {
        return {
            id: '',
            nama: ''
        };
    }

    return {
        id: select.value,
        nama: select.selectedOptions[0]?.textContent.trim() || ''
    };
}


/* =========================================
   FORMAT TAMPILAN LOKASI OBJEK
========================================= */

function buatTampilanLokasiObjek(objek) {

    return [
        objek.lokasi,
        objek.kelurahanNama
            ? 'Desa/Kel. ' + objek.kelurahanNama
            : '',
        objek.kecamatanNama
            ? 'Kec. ' + objek.kecamatanNama
            : '',
        objek.kabupatenNama || '',
        objek.provinsiNama || ''
    ].filter(Boolean);
}


/* =========================================
   RESET FORMULIR OBJEK
========================================= */

function resetFormObjek() {

    if (!formObjek) return;

    formObjek.querySelectorAll(
        'input, select, textarea'
    ).forEach(function (field) {

        if (field.type !== 'hidden') {
            field.value = '';
        }

    });

    indexEditObjek = null;

    if (tombolSimpanObjek) {
        tombolSimpanObjek.textContent = 'Tambah ke Daftar';
    }
}


/* =========================================
   TAMPILKAN / TUTUP FORMULIR
========================================= */

if (tombolTambahObjek && formObjek) {

    tombolTambahObjek.addEventListener('click', function () {

        resetFormObjek();

        formObjek.hidden = false;
        tombolTambahObjek.hidden = true;

    });

}

if (tombolBatalObjek && formObjek) {

    tombolBatalObjek.addEventListener('click', function () {

        resetFormObjek();

        formObjek.hidden = true;

        if (tombolTambahObjek) {
            tombolTambahObjek.hidden = false;
        }

    });

}


/* =========================================
   MEMBUAT SEL TABEL
========================================= */

function buatSelObjek(baris, nilai) {

    const sel = document.createElement('td');

    sel.textContent = nilai;

    baris.appendChild(sel);

    return sel;
}


/* =========================================
   EDIT DATA OBJEK
========================================= */

function editDataObjek(index) {

    const objek = dataObjekEstimasi[index];

    if (!objek || !formObjek) return;

    indexEditObjek = index;

    isiNilaiObjek('objek_alas_hak', objek.alasHak);
    isiNilaiObjek('objek_nomor', objek.nomor);

    isiNilaiObjek(
        'objek_nama_pemegang',
        objek.pemegangHak
    );

    isiNilaiObjek(
        'objek_luas_tanah',
        objek.luasTanah
    );

    isiNilaiObjek(
        'objek_luas_bangunan',
        objek.luasBangunan
    );

    isiNilaiObjek(
        'objek_njop',
        formatRupiahObjek(objek.njop)
    );

    isiNilaiObjek(
        'objek_nilai_transaksi',
        formatRupiahObjek(objek.nilaiTransaksi)
    );

    isiNilaiObjek('objek_lokasi', objek.lokasi);

document.dispatchEvent(
    new CustomEvent('estimasi:pulihkan-wilayah-objek', {
        detail: {
            objek: { ...objek }
        }
    })
);
    formObjek.hidden = false;

    if (tombolTambahObjek) {
        tombolTambahObjek.hidden = true;
    }

    if (tombolSimpanObjek) {
        tombolSimpanObjek.textContent = 'Simpan Perubahan';
    }

    formObjek.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}


/* =========================================
   TAMPILKAN DAFTAR OBJEK
========================================= */

function tampilkanDaftarObjek() {

    if (!tabelObjek) return;

    tabelObjek.replaceChildren();

    if (dataObjekEstimasi.length === 0) {

        const baris = document.createElement('tr');

        const sel = buatSelObjek(
            baris,
            'Belum ada objek ditambahkan.'
        );

        sel.colSpan = 6;
        sel.className = 'text-center';

       tabelObjek.appendChild(baris);

kirimPerubahanDataObjek();

return;
    }

    dataObjekEstimasi.forEach(function (objek, index) {

        const baris = document.createElement('tr');

        buatSelObjek(baris, index + 1);

        buatSelObjek(
            baris,
            objek.alasHak + ' No. ' + objek.nomor
        );

        buatSelObjek(baris, objek.pemegangHak);

        buatSelObjek(
            baris,
            objek.luasTanah + ' m²'
        );

        
// TAMPILKAN ALAMAT DAN WILAYAH LENGKAP
const selLokasi = document.createElement('td');

const daftarLokasi = buatTampilanLokasiObjek(objek);

daftarLokasi.forEach(function (teks, index) {

    const barisLokasi = document.createElement('div');

    barisLokasi.textContent = teks;

    if (index === 0) {
        barisLokasi.style.fontWeight = '600';
    }

    selLokasi.appendChild(barisLokasi);

});

baris.appendChild(selLokasi);


        const selAksi = document.createElement('td');

        selAksi.className = 'estimasi-objek-aksi';

        // TOMBOL EDIT
        const tombolEdit = document.createElement('button');

        tombolEdit.type = 'button';
        tombolEdit.textContent = 'Edit';
        tombolEdit.className = 'estimasi-btn-edit-objek';

        tombolEdit.addEventListener('click', function () {
            editDataObjek(index);
        });

        // TOMBOL HAPUS
        const tombolHapus = document.createElement('button');

        tombolHapus.type = 'button';
        tombolHapus.textContent = 'Hapus';
        tombolHapus.className = 'estimasi-btn-batal-objek';

        tombolHapus.addEventListener('click', function () {

            if (!confirm('Hapus data objek ini?')) return;

            dataObjekEstimasi.splice(index, 1);

            // Jika formulir sedang mengedit,
            // sesuaikan indeks setelah penghapusan.
            if (indexEditObjek !== null) {

                if (indexEditObjek === index) {

                    resetFormObjek();
                    formObjek.hidden = true;

                    if (tombolTambahObjek) {
                        tombolTambahObjek.hidden = false;
                    }

                } else if (index < indexEditObjek) {

                    indexEditObjek--;

                }
            }

            tampilkanDaftarObjek();

        });

        selAksi.appendChild(tombolEdit);
        selAksi.appendChild(tombolHapus);
        baris.appendChild(selAksi);
        tabelObjek.appendChild(baris);

    });

    // Kirim data terbaru setelah tambah, edit, atau hapus
    kirimPerubahanDataObjek();

}


/* =========================================
   SIMPAN DATA OBJEK
========================================= */

if (tombolSimpanObjek && tabelObjek && formObjek) {

    tombolSimpanObjek.addEventListener('click', function () {

        const objek = {

id: indexEditObjek === null
    ? 'objek-' + crypto.randomUUID()
    : dataObjekEstimasi[indexEditObjek].id,
            alasHak: ambilNilaiObjek('objek_alas_hak'),

            nomor: ambilNilaiObjek('objek_nomor'),

            pemegangHak:
                ambilNilaiObjek('objek_nama_pemegang'),

            luasTanah:
                ambilNilaiObjek('objek_luas_tanah'),

            luasBangunan:
                ambilNilaiObjek('objek_luas_bangunan'),

            njop: angkaRupiahObjek(
                ambilNilaiObjek('objek_njop')
            ),

            nilaiTransaksi: angkaRupiahObjek(
                ambilNilaiObjek('objek_nilai_transaksi')
            ),

            
lokasi: ambilNilaiObjek('objek_lokasi'),

provinsiId:
    ambilWilayahObjek('objek_provinsi').id,

provinsiNama:
    ambilWilayahObjek('objek_provinsi').nama,

kabupatenId:
    ambilWilayahObjek('objek_kabupaten').id,

kabupatenNama:
    ambilWilayahObjek('objek_kabupaten').nama,

kecamatanId:
    ambilWilayahObjek('objek_kecamatan').id,

kecamatanNama:
    ambilWilayahObjek('objek_kecamatan').nama,

kelurahanId:
    ambilWilayahObjek('objek_kelurahan').id,

kelurahanNama:
    ambilWilayahObjek('objek_kelurahan').nama

            

        };

        // VALIDASI
        if (!objek.alasHak || !objek.nomor) {

            alert(
                'Pilih alas hak dan isi nomor sertipikat terlebih dahulu.'
            );

            return;
        }
if (
    !objek.provinsiId ||
    !objek.kabupatenId ||
    !objek.kecamatanId ||
    !objek.kelurahanId
) {
    alert('Lengkapi pilihan wilayah objek terlebih dahulu.');
    return;
}
        // TAMBAH ATAU EDIT
        if (indexEditObjek === null) {

            dataObjekEstimasi.push(objek);

        } else {

            dataObjekEstimasi[indexEditObjek] = objek;

        }

        tampilkanDaftarObjek();

        resetFormObjek();

        formObjek.hidden = true;

        if (tombolTambahObjek) {
            tombolTambahObjek.hidden = false;
        }

    });

}


/* =========================================
   PEMULIHAN DATA OBJEK UNTUK MODE EDIT
========================================= */

document.addEventListener(
    'estimasi:muat-objek',
    function (event) {

        const daftarObjek = event.detail?.objek;

        if (!Array.isArray(daftarObjek)) {
            return;
        }

        // Jangan mengganti referensi array,
        // karena digunakan oleh fungsi lain.
        dataObjekEstimasi.length = 0;

        daftarObjek.forEach(function (objek) {
            dataObjekEstimasi.push({ ...objek });
        });

        indexEditObjek = null;

        resetFormObjek();

        if (formObjek) {
            formObjek.hidden = true;
        }

        if (tombolTambahObjek) {
            tombolTambahObjek.hidden = false;
        }

        // Menampilkan objek yang dimuat
        // sekaligus mengirim perubahan ke
        // modul rincian biaya dan pajak.
        tampilkanDaftarObjek();

    }
);


});
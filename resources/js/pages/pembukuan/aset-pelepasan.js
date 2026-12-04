import Swal from 'sweetalert2';

/* =========================================
   PELEPASAN ASET
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    let sedangKonfirmasi = false;
    let sedangMenyimpan = false;


    // PENGAMAN TEKS HTML

    function escapeHtml(value) {

        return String(value ?? '').replace(
            /[&<>"']/g,
            karakter => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            })[karakter]
        );

    }


    // EVENT TOMBOL PELEPASAN

    document.addEventListener('click', async function (event) {

        const tombol = event.target.closest(
            '.pembukuan-aset-btn-pelepasan'
        );

        if (
            !tombol ||
            tombol.disabled ||
            sedangKonfirmasi ||
            sedangMenyimpan
        ) {
            return;
        }


        const {
            id,
            kode,
            nama,
            kelompok,
            peruntukan,
            nilai,
            tanggalPerolehan,
            tahunPerolehan,
            versiData,
            url,
        } = tombol.dataset;


        // VALIDASI IDENTITAS ASET

        let urlPelepasan;

        try {

            urlPelepasan = new URL(
                url,
                window.location.origin
            );

            if (
                !/^\d+$/.test(id ?? '') ||
                !kode ||
                !nama ||
                !/^[a-f0-9]{64}$/.test(versiData ?? '') ||
                urlPelepasan.origin !== window.location.origin
            ) {
                throw new Error('Data tidak valid.');
            }

        } catch {

            await Swal.fire({
                icon: 'error',
                title: 'Data Aset Tidak Valid',
                text: 'Muat ulang halaman sebelum melanjutkan.',
            });

            return;

        }


        // TANGGAL HARI INI

        const sekarang = new Date();

        const hariIni = [
            sekarang.getFullYear(),
            String(sekarang.getMonth() + 1).padStart(2, '0'),
            String(sekarang.getDate()).padStart(2, '0'),
        ].join('-');

        const tanggalMinimum =
            tanggalPerolehan ||
            (tahunPerolehan
                ? `${tahunPerolehan}-01-01`
                : '1000-01-01');


        sedangKonfirmasi = true;

        let konfirmasi;

        try {

            konfirmasi = await Swal.fire({

                title: 'Pelepasan Aset',

width: 680,

customClass: {
    popup: 'pembukuan-aset-popup-pelepasan',
},

html: `

                    <div class="aset-pelepasan-identitas">

                        ${[
                            ['Kode Aset', kode],
                            ['Nama Aset', nama],
                            ['Kelompok Aset', kelompok],
                            ['Peruntukan', peruntukan],
                            ['Nilai Perolehan', 'Rp ' + nilai],
                        ].map(([label, isi]) => `
                            <div class="aset-pelepasan-identitas-row">
                                <span>${escapeHtml(label)}</span>
                                <strong>${escapeHtml(isi)}</strong>
                            </div>
                        `).join('')}

                    </div>


                    <div class="aset-pelepasan-form">

                        <div class="aset-pelepasan-field">

                            <label for="asetPelepasanTanggal">
                                Tanggal Pelepasan *
                            </label>

                            <input
    type="text"
    id="asetPelepasanTanggal"
    value="${escapeHtml(hariIni.split('-').reverse().join('-'))}"
    placeholder="dd-mm-yyyy"
    inputmode="numeric"
    maxlength="10"
    autocomplete="off"
>

<input
    type="hidden"
    id="asetPelepasanTanggalISO"
    value="${escapeHtml(hariIni)}"

                            >

                        </div>


                        <div class="aset-pelepasan-field">

                            <label for="asetPelepasanJenis">
                                Jenis Pelepasan *
                            </label>

                            <select id="asetPelepasanJenis">

                                <option value="">
                                    Pilih Jenis Pelepasan
                                </option>

                                <option value="jual">
                                    Penjualan
                                </option>

                                <option value="hibah">
                                    Hibah
                                </option>

                                <option value="rusak">
                                    Rusak / Tidak Layak Pakai
                                </option>

                                <option value="hilang">
                                    Hilang
                                </option>

                                <option value="lainnya">
                                    Lainnya
                                </option>

                            </select>

                        </div>


                        <div
                            class="aset-pelepasan-field"
                            id="asetPelepasanNilaiWrapper"
                            hidden
                        >

                            ${peruntukan === 'Aset Usaha' ? `<label for="asetPelepasanTujuan">Tujuan Penerimaan *</label>
                            <select id="asetPelepasanTujuan"><option value="">Pilih Kas / Bank Kantor</option><option value="kas">Kas Kantor</option><option value="bank">Bank Kantor</option></select>` : '<p>Hasil penjualan harta pribadi tidak masuk jurnal kantor.</p>'}

                            <label for="asetPelepasanNilai">
                                Nilai Penjualan (Rp) *
                            </label>

                            <input
                                type="text"
                                id="asetPelepasanNilai"
                                inputmode="decimal"
                                maxlength="26"
                                placeholder="0"
                                autocomplete="off"
                            >

                        </div>


                        <div
                            class="aset-pelepasan-field"
                            id="asetPelepasanPenerimaWrapper"
                            hidden
                        >

                            <label
                                for="asetPelepasanPenerima"
                                id="asetPelepasanLabelPenerima"
                            >
                                Nama Penerima
                            </label>

                            <input
                                type="text"
                                id="asetPelepasanPenerima"
                                maxlength="255"
                                placeholder="Masukkan nama"
                            >

                        </div>


                        <div class="aset-pelepasan-field">

                            <label for="asetPelepasanAlasan">
                                Alasan / Keterangan Pelepasan *
                            </label>

                            <textarea
                                id="asetPelepasanAlasan"
                                rows="3"
                                maxlength="5000"
                                placeholder="Masukkan alasan pelepasan aset..."
                            ></textarea>

                        </div>

                    </div>


                    <div class="aset-pelepasan-informasi">

                        Aset yang dilepas tidak lagi diperhitungkan
                        dalam total aset aktif.

                        <br><br>

                        Data dan riwayat kepemilikan tetap tersimpan.

                        <br><br>

                        Pelepasan tidak otomatis menghasilkan
                        transaksi kas atau jurnal pembukuan.

                    </div>

                `,

                showCancelButton: true,

                confirmButtonText: 'Ya, Lepaskan Aset',

                cancelButtonText: 'Batal',

                confirmButtonColor: '#166534',

                cancelButtonColor: '#64748b',

                reverseButtons: true,

                focusConfirm: false,

                allowOutsideClick: false,


                // FORMULIR DINAMIS

                didOpen: () => {

                    const popup = Swal.getPopup();
                    // FORMAT TANGGAL PELEPASAN

const inputTanggal = popup.querySelector(
    '#asetPelepasanTanggal'
);

const inputTanggalISO = popup.querySelector(
    '#asetPelepasanTanggalISO'
);


function perbaruiTanggalPelepasan() {

    const angka = inputTanggal.value
        .replace(/\D/g, '')
        .slice(0, 8);

    const bagian = [
        angka.slice(0, 2),
        angka.slice(2, 4),
        angka.slice(4, 8),
    ].filter(Boolean);

    inputTanggal.value = bagian.join('-');

    inputTanggalISO.value = '';

    inputTanggal.setCustomValidity('');


    // VALIDASI KELENGKAPAN TANGGAL

    if (angka.length !== 8) {

        inputTanggal.setCustomValidity(
            'Masukkan tanggal dengan format dd-mm-yyyy.'
        );

        return;

    }


    // VALIDASI TANGGAL KALENDER

    const hari = Number(angka.slice(0, 2));

    const bulan = Number(angka.slice(2, 4));

    const tahun = Number(angka.slice(4, 8));

    const pemeriksaan = new Date(0);

    pemeriksaan.setFullYear(
        tahun,
        bulan - 1,
        hari
    );

    const tanggalValid =
        tahun >= 1 &&
        pemeriksaan.getFullYear() === tahun &&
        pemeriksaan.getMonth() === bulan - 1 &&
        pemeriksaan.getDate() === hari;

    if (!tanggalValid) {

        inputTanggal.setCustomValidity(
            'Tanggal pelepasan tidak valid.'
        );

        return;

    }


    // KONVERSI KE FORMAT ISO

    const formatISO =
        angka.slice(4, 8) + '-' +
        angka.slice(2, 4) + '-' +
        angka.slice(0, 2);


    // VALIDASI BATAS TANGGAL

    if (formatISO < tanggalMinimum) {

        inputTanggal.setCustomValidity(
            'Tanggal pelepasan tidak boleh mendahului tanggal atau tahun perolehan aset.'
        );

        return;

    }

    if (formatISO > hariIni) {

        inputTanggal.setCustomValidity(
            'Tanggal pelepasan tidak boleh melebihi hari ini.'
        );

        return;

    }

    inputTanggalISO.value = formatISO;

}


inputTanggal.addEventListener(
    'input',
    perbaruiTanggalPelepasan
);

inputTanggal.addEventListener('blur', function () {

    perbaruiTanggalPelepasan();

    inputTanggal.reportValidity();

});

perbaruiTanggalPelepasan();

                    const jenis = popup.querySelector(
                        '#asetPelepasanJenis'
                    );

                    const nilaiWrapper = popup.querySelector(
                        '#asetPelepasanNilaiWrapper'
                    );

                    const penerimaWrapper = popup.querySelector(
                        '#asetPelepasanPenerimaWrapper'
                    );

                    const labelPenerima = popup.querySelector(
                        '#asetPelepasanLabelPenerima'
                    );

                    const inputNilai = popup.querySelector(
                        '#asetPelepasanNilai'
                    );

                    const inputPenerima = popup.querySelector(
                        '#asetPelepasanPenerima'
                    );


                    jenis.addEventListener('change', function () {

                        const penjualan = this.value === 'jual';

                        const hibah = this.value === 'hibah';

                        nilaiWrapper.hidden = !penjualan;

                        penerimaWrapper.hidden =
                            !(penjualan || hibah);

                        labelPenerima.textContent = penjualan
                            ? 'Nama Pembeli'
                            : 'Nama Penerima';

                        if (!penjualan) {
                            inputNilai.value = '';
                        }

                        inputPenerima.value = '';

                    });


                    // FORMAT NOMINAL RUPIAH

                    inputNilai.addEventListener('input', function () {

                        const mentah = this.value.replace(
                            /[^0-9,]/g,
                            ''
                        );

                        const bagian = mentah.split(',');

                        const bilangan = bagian[0]
                            .replace(/^0+(?=\d)/, '')
                            .slice(0, 18)
                            .replace(
                                /\B(?=(\d{3})+(?!\d))/g,
                                '.'
                            );

                        this.value = bilangan;

                        if (bagian.length > 1) {

                            this.value += ',' +
                                bagian[1].slice(0, 2);

                        }

                    });

                },


                // VALIDASI FORMULIR

                preConfirm: () => {

    const popup = Swal.getPopup();

    const inputTanggal = popup.querySelector(
        '#asetPelepasanTanggal'
    );

    inputTanggal.dispatchEvent(
        new Event('input')
    );

    const tanggal = popup.querySelector(
        '#asetPelepasanTanggalISO'
    ).value;

    if (!inputTanggal.checkValidity() || !tanggal) {

        Swal.showValidationMessage(
            inputTanggal.validationMessage ||
            'Tanggal pelepasan wajib diisi.'
        );

        return false;

    }

                    const jenis = popup.querySelector(
                        '#asetPelepasanJenis'
                    ).value;

                    const nilaiPenjualan = popup.querySelector(
                        '#asetPelepasanNilai'
                    ).value.trim();

                    const penerima = popup.querySelector(
                        '#asetPelepasanPenerima'
                    ).value.trim();

                    const alasan = popup.querySelector(
                        '#asetPelepasanAlasan'
                    ).value.trim();


                    if (
                        !tanggal ||
                        tanggal < tanggalMinimum ||
                        tanggal > hariIni
                    ) {

                        Swal.showValidationMessage(
                            'Tanggal pelepasan tidak valid.'
                        );

                        return false;

                    }


                    if (![
                        'jual',
                        'hibah',
                        'rusak',
                        'hilang',
                        'lainnya',
                    ].includes(jenis)) {

                        Swal.showValidationMessage(
                            'Jenis pelepasan wajib dipilih.'
                        );

                        return false;

                    }


                    if (jenis === 'jual') {

                        const nominal = nilaiPenjualan
                            .replace(/\./g, '')
                            .replace(',', '.');

                        if (
                            !/^\d{1,18}(\.\d{1,2})?$/.test(nominal) ||
                            !/[1-9]/.test(nominal)
                        ) {

                            Swal.showValidationMessage(
                                'Nilai penjualan wajib lebih besar dari nol.'
                            );

                            return false;

                        }

                    }


                    if (!alasan || alasan.length > 5000) {

                        Swal.showValidationMessage(
                            'Alasan pelepasan wajib diisi, maksimal 5000 karakter.'
                        );

                        return false;

                    }


                    const tujuan = popup.querySelector('#asetPelepasanTujuan')?.value || null;
                    if (jenis === 'jual' && peruntukan === 'Aset Usaha' && !tujuan) {
                        Swal.showValidationMessage('Pilih tujuan penerimaan Kas atau Bank kantor.');
                        return false;
                    }
                    return {
                        tujuan_penerimaan: jenis === 'jual' ? tujuan : null,

                        versi_data: versiData,

                        tanggal_pelepasan: tanggal,

                        jenis_pelepasan: jenis,

                        nilai_penjualan: jenis === 'jual'
                            ? nilaiPenjualan
                            : null,

                        nama_penerima:
                            ['jual', 'hibah'].includes(jenis)
                                ? penerima || null
                                : null,

                        alasan: alasan,

                    };

                },

            });

        } finally {

            sedangKonfirmasi = false;

        }


        if (!konfirmasi?.isConfirmed) {
            return;
        }


        // TOKEN CSRF

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.content;

        if (!csrfToken) {

            await Swal.fire({
                icon: 'error',
                title: 'Sesi Tidak Valid',
                text: 'Muat ulang halaman sebelum melanjutkan.',
            });

            return;

        }


        // PROSES PENYIMPANAN

        sedangMenyimpan = true;

        tombol.disabled = true;

        let perluMuatUlang = false;

        let tujuan = null;

        try {

            Swal.fire({

                title: 'Menyimpan Pelepasan Aset...',

                allowOutsideClick: false,

                allowEscapeKey: false,

                showConfirmButton: false,

                didOpen: () => Swal.showLoading(),

            });


            const response = await fetch(
                urlPelepasan.href,
                {

                    method: 'POST',

                    credentials: 'same-origin',

                    redirect: 'error',

                    headers: {

                        'Content-Type': 'application/json',

                        'Accept': 'application/json',

                        'X-CSRF-TOKEN': csrfToken,

                        'X-Requested-With': 'XMLHttpRequest',

                    },

                    body: JSON.stringify(konfirmasi.value),

                }
            );


            const hasil = await response.json()
                .catch(() => null);


            // VALIDASI BACKEND

            if (response.status === 422 && hasil) {

                const pesan = Object.values(
                    hasil.errors ?? {}
                ).flat().join('\n');

                await Swal.fire({

                    icon: 'warning',

                    title: 'Data Belum Valid',

                    text: pesan ||
                        hasil.message ||
                        'Periksa kembali data pelepasan.',

                });

                return;

            }


            // DATA BERUBAH ATAU TIDAK TERSEDIA

            if ([404, 409].includes(response.status)) {

                perluMuatUlang = true;

                await Swal.fire({

                    icon: 'warning',

                    title: 'Data Aset Telah Berubah',

                    text: hasil?.message ||
                        'Muat ulang halaman untuk mendapatkan data terbaru.',

                });

                return;

            }


            // SESI ATAU AKSES

            if ([401, 403, 419].includes(response.status)) {

                perluMuatUlang = true;

                await Swal.fire({

                    icon: 'warning',

                    title: 'Sesi atau Akses Tidak Valid',

                    text: 'Silakan muat ulang halaman.',

                });

                return;

            }


            // VERIFIKASI HASIL PENYIMPANAN

            if (
                !response.ok ||
                hasil?.success !== true ||
                String(hasil?.data?.id) !== String(id) ||
                hasil?.data?.kode_aset !== kode ||
                hasil?.data?.status !== 'dilepas'
            ) {

                throw new Error(
                    'Penyimpanan belum dapat diverifikasi.'
                );

            }


            perluMuatUlang = true;


            // VALIDASI URL DETAIL

            if (typeof hasil.redirect === 'string') {

                const redirect = new URL(
                    hasil.redirect,
                    window.location.origin
                );

                if (
                    redirect.origin === window.location.origin
                ) {

                    tujuan = redirect.href;

                }

            }


            await Swal.fire({

                icon: 'success',

                title: 'Pelepasan Aset Berhasil',

                text: hasil.message ||
                    'Informasi pelepasan aset berhasil disimpan.',

                confirmButtonColor: '#166534',

            });


        } catch (error) {

            perluMuatUlang = true;

            await Swal.fire({

                icon: 'warning',

                title: 'Penyimpanan Belum Terverifikasi',

                text: 'Muat ulang halaman untuk memeriksa status aset sebelum mencoba kembali.',

            });


        } finally {

            sedangMenyimpan = false;

            if (tujuan) {

                window.location.assign(tujuan);

            } else if (perluMuatUlang) {

                window.location.reload();

            } else {

                tombol.disabled = false;

            }

        }

    });

});
import Swal from 'sweetalert2';
/* =========================================
   HAPUS SERAH TERIMA
========================================= */

function initSerahTerimaHapus() {

    // =========================================
    // 01. ELEMEN DASHBOARD
    // =========================================

    const hasil =
        document.getElementById(
            'serahTerimaDashboardResults'
        );


    // Pastikan hanya berjalan di Dashboard Serah Terima

    if (!hasil) {

        return;

    }


    // =========================================
    // 02. VARIABEL PENGAMANAN
    // =========================================

    let sedangKonfirmasi = false;

    let sedangMenghapus = false;
    // =========================================
    // 02.A. PENGAMBILAN IDENTITAS SERAH TERIMA
    // =========================================

    function ambilDataSerahTerima(tombol) {

        return {

            id: String(
                tombol.dataset.id || ''
            ).trim(),

            nomor: String(
                tombol.dataset.nomor || ''
            ).trim(),

            namaKlien: String(
                tombol.dataset.namaKlien || ''
            ).trim(),

            jumlahDokumen: String(
                tombol.dataset.jumlahDokumen || ''
            ).trim(),

            versiData: String(
                tombol.dataset.versiData || ''
            ).trim().toLowerCase(),

            url: String(
                tombol.dataset.url || ''
            ).trim()

        };

    }
        // =========================================
    // 02.B. VALIDASI IDENTITAS SERAH TERIMA
    // =========================================

    function validasiDataSerahTerima(data) {

        if (!/^[1-9]\d*$/.test(data.id)) {

            return false;

        }

        if (
            !data.nomor ||
            !data.namaKlien
        ) {

            return false;

        }

        if (!/^\d+$/.test(data.jumlahDokumen)) {

            return false;

        }

        if (!/^[a-f0-9]{64}$/.test(data.versiData)) {

            return false;

        }

        if (!data.url) {

            return false;

        }

        try {

            const url = new URL(
                data.url,
                window.location.origin
            );

            if (
                url.origin !== window.location.origin ||
                url.username ||
                url.password
            ) {

                return false;

            }

        } catch (error) {

            return false;

        }

        return true;

    }

    // =========================================
    // 02.C. PENGUNCIAN TOMBOL HAPUS
    // =========================================

    function kunciTombolHapus(tombol) {

        tombol.disabled = true;

        tombol.textContent = 'Menghapus...';

        tombol.setAttribute(
            'aria-busy',
            'true'
        );

    }


    // =========================================
    // 02.D. PEMULIHAN TOMBOL HAPUS
    // =========================================

    function pulihkanTombolHapus(tombol) {

        tombol.disabled = false;

        tombol.textContent = 'Hapus';

        tombol.removeAttribute('aria-busy');

    }
        // =========================================
    // 02.E. PEMERIKSAAN STATUS PROSES
    // =========================================

    function prosesSedangBerjalan() {

        return (
            sedangKonfirmasi ||
            sedangMenghapus
        );

    }
        // =========================================
    // 02.F. PENGAMBILAN TOKEN CSRF
    // =========================================

    function ambilTokenCsrf() {

        const metaCsrf = document.querySelector(
            'meta[name="csrf-token"]'
        );

        return String(
            metaCsrf?.getAttribute('content') || ''
        ).trim();

    }
        // =========================================
    // 02.G. PENGIRIMAN REQUEST PENGHAPUSAN
    // =========================================

    async function kirimRequestPenghapusan(
        dataSerahTerima,
        alasan
    ) {

        const tokenCsrf = ambilTokenCsrf();


        // Pastikan token CSRF tersedia

        if (!tokenCsrf) {

            throw new Error(
                'Token keamanan CSRF tidak tersedia. '
                + 'Muat ulang halaman terlebih dahulu.'
            );

        }


        // =========================================
        // SIAPKAN DATA REQUEST
        // =========================================

        const dataRequest = {

            versi_data:
                dataSerahTerima.versiData,

            alasan:
                alasan.trim()

        };


        // =========================================
        // KIRIM REQUEST DELETE
        // =========================================

        const response = await fetch(
            dataSerahTerima.url,
            {

                method: 'DELETE',

                headers: {

                    'Accept':
                        'application/json',

                    'Content-Type':
                        'application/json',

                    'X-Requested-With':
                        'XMLHttpRequest',

                    'X-CSRF-TOKEN':
                        tokenCsrf

                },

                credentials: 'same-origin',

                redirect: 'error',

                body: JSON.stringify(
                    dataRequest
                )

            }
        );


        return response;

    }
        // =========================================
    // 02.H. PEMBACAAN RESPONSE BACKEND
    // =========================================

    async function bacaResponseBackend(response) {

        const contentType =
            response.headers.get('content-type') || '';

        if (!contentType.includes('application/json')) {

            return null;

        }

        try {

            return await response.json();

        } catch (error) {

            return null;

        }

    }
        // =========================================
    // 02.I. PENANGANAN RESPONSE BACKEND
    // =========================================

       async function tanganiResponseBackend(
        response,
        dataSerahTerima
    ) {

        const data =
            await bacaResponseBackend(response);


                // =========================================
        // 200 - VERIFIKASI RESPONSE KEBERHASILAN
        // =========================================

        if (response.status === 200) {

            if (
                !verifikasiKeberhasilanPenghapusan(
                    data,
                    dataSerahTerima
                )
            ) {

                return {

                    berhasil: false,

                    muatUlang: true,

                    judul:
                        'Penghapusan Belum Terverifikasi',

                    pesan:
                        'Sistem menerima response keberhasilan '
                        + 'yang tidak sesuai dengan identitas '
                        + 'Serah Terima yang dipilih. '
                        + 'Muat ulang dashboard untuk '
                        + 'memastikan status penghapusan.'

                };

            }


            return {

                berhasil: true,

                muatUlang: true,

                data: data

            };

        }


        // =========================================
        // 404 - DATA TIDAK DITEMUKAN
        // =========================================

        if (response.status === 404) {

            return {

                berhasil: false,

                muatUlang: true,

                judul: 'Serah Terima Tidak Ditemukan',

                pesan:
                    'Serah Terima tidak ditemukan atau '
                    + 'sudah dihapus. Muat ulang dashboard '
                    + 'untuk mendapatkan data terbaru.'

            };

        }


        // =========================================
        // 409 - VERSI DATA BERUBAH
        // =========================================

        if (response.status === 409) {

            return {

                berhasil: false,

                muatUlang: true,

                judul: 'Data Serah Terima Telah Berubah',

                pesan:
                    'Data Serah Terima telah mengalami '
                    + 'perubahan. Muat ulang dashboard '
                    + 'sebelum melakukan penghapusan.'

            };

        }


        // =========================================
        // 422 - VALIDASI REQUEST GAGAL
        // =========================================

        if (response.status === 422) {

            const errors = data?.errors || {};

            const versiTidakValid =
                Object.prototype.hasOwnProperty.call(
                    errors,
                    'versi_data'
                );

            const daftarPesan = Object.values(errors)

                .flat()

                .filter(function (pesan) {

                    return typeof pesan === 'string';

                });

            return {

                berhasil: false,

                muatUlang: versiTidakValid,

                judul: 'Validasi Penghapusan Gagal',

                pesan: daftarPesan.length > 0

                    ? daftarPesan.join('\n')

                    : 'Data penghapusan tidak valid.'

            };

        }


        // =========================================
        // 401 / 403 / 419 - SESI DAN KEAMANAN
        // =========================================

        if (
            response.status === 401 ||
            response.status === 403 ||
            response.status === 419
        ) {

            return {

                berhasil: false,

                muatUlang: true,

                judul: 'Sesi atau Akses Tidak Valid',

                pesan:
                    'Sesi atau akses pengguna tidak valid. '
                    + 'Muat ulang halaman sebelum '
                    + 'melanjutkan.'

            };

        }


        // =========================================
        // RESPONSE TIDAK TERDUGA
        // =========================================

        return {

            berhasil: false,

            muatUlang: true,

            judul: 'Penghapusan Belum Terverifikasi',

            pesan:
                'Sistem menerima response yang tidak '
                + 'sesuai. Muat ulang dashboard untuk '
                + 'memastikan status Serah Terima '
                + 'sebelum mencoba kembali.'

        };

    }
        // =========================================
    // 02.J. VERIFIKASI KEBERHASILAN PENGHAPUSAN
    // =========================================

    function verifikasiKeberhasilanPenghapusan(
        dataResponse,
        dataSerahTerima
    ) {

        // Pastikan struktur response tersedia

        if (
            !dataResponse ||
            typeof dataResponse !== 'object' ||
            dataResponse.success !== true ||
            !dataResponse.data ||
            typeof dataResponse.data !== 'object'
        ) {

            return false;

        }


        // =========================================
        // VERIFIKASI ID SERAH TERIMA
        // =========================================

        const idResponse = String(
            dataResponse.data.id ?? ''
        );

        if (idResponse !== dataSerahTerima.id) {

            return false;

        }


        // =========================================
        // VERIFIKASI NOMOR SERAH TERIMA
        // =========================================

        const nomorResponse = String(
            dataResponse.data.nomor_serah_terima ?? ''
        );

        if (nomorResponse !== dataSerahTerima.nomor) {

            return false;

        }


        return true;

    }
    // =========================================
    // 02.K. PEMBARUAN DASHBOARD
    // =========================================

    function muatUlangDashboard() {

        window.location.reload();

    }
    // =========================================
    // 02.L. PENGAMANAN TEKS DIALOG
    // =========================================

    function amankanTeksDialog(nilai) {

        return String(nilai ?? '')

            .replace(/&/g, '&amp;')

            .replace(/</g, '&lt;')

            .replace(/>/g, '&gt;')

            .replace(/"/g, '&quot;')

            .replace(/'/g, '&#39;');

    }
        // =========================================
    // 02.L.1. VALIDASI ALASAN PENGHAPUSAN
    // =========================================

    function validasiAlasanPenghapusan(nilai) {

        const alasan = String(
            nilai ?? ''
        ).trim();


        // =========================================
        // VALIDASI ALASAN WAJIB DIISI
        // =========================================

        if (!alasan) {

            return 'Alasan penghapusan Serah Terima wajib diisi.';

        }


        // =========================================
        // VALIDASI PANJANG ALASAN
        // =========================================

        if (alasan.length > 5000) {

            return 'Alasan penghapusan maksimal 5000 karakter.';

        }


        return null;

    }
           // =========================================
    // 02.M. DIALOG KONFIRMASI PENGHAPUSAN
    // =========================================

    async function tampilkanKonfirmasiPenghapusan(
        dataSerahTerima
    ) {

        // =========================================
        // AMANKAN IDENTITAS SERAH TERIMA
        // =========================================

        const nomor = amankanTeksDialog(
            dataSerahTerima.nomor
        );

        const namaKlien = amankanTeksDialog(
            dataSerahTerima.namaKlien
        );

        const jumlahDokumen = amankanTeksDialog(
            dataSerahTerima.jumlahDokumen
        );


        // =========================================
        // TAMPILKAN DIALOG KONFIRMASI
        // =========================================

        const hasilKonfirmasi = await Swal.fire({

            icon: 'warning',

            title: 'Hapus Serah Terima?',

            html: `

                <div class="st-hapus-konten">

                    <p class="st-hapus-pengantar">

                        Pastikan Serah Terima berikut
                        benar-benar akan dihapus.

                    </p>


                    <div class="st-hapus-identitas">

                        <div class="st-hapus-identitas-baris">

                            <strong>Nomor Serah Terima</strong>

                            <span>:</span>

                            <span>${nomor}</span>

                        </div>

                        <div class="st-hapus-identitas-baris">

                            <strong>Nama Klien</strong>

                            <span>:</span>

                            <span>${namaKlien}</span>

                        </div>

                        <div class="st-hapus-identitas-baris">

                            <strong>Jumlah Item Dokumen</strong>

                            <span>:</span>

                            <span>${jumlahDokumen} item</span>

                        </div>

                    </div>


                    <div class="st-hapus-peringatan">

                        <strong>Perhatian!</strong>

                        <ul>

                            <li>
                                Serah Terima beserta rincian
                                dokumennya akan dihapus
                                dari daftar aktif.
                            </li>

                            <li>
                                Nomor Serah Terima tidak
                                dapat digunakan kembali.
                            </li>

                            <li>
                                Riwayat penghapusan
                                tetap tersimpan.
                            </li>

                            <li>
                                Penghapusan mengoreksi catatan penyerahan,
                                bukan bukti dokumen fisik kembali ke kantor.
                                Jumlah pengembalian tercatat akan berkurang.
                            </li>

                            <li>
                                Penghapusan tidak dapat
                                dibatalkan melalui halaman ini.
                            </li>

                        </ul>

                    </div>

                </div>

            `,


            // =========================================
            // INPUT ALASAN PENGHAPUSAN
            // =========================================

            input: 'textarea',

            inputLabel: 'Alasan Penghapusan *',

            inputPlaceholder:
                'Masukkan alasan penghapusan Serah Terima...',

            inputAttributes: {

                maxlength: '5000',

                rows: '3',

                'aria-label': 'Alasan Penghapusan'

            },


            // =========================================
            // VALIDASI ALASAN PENGHAPUSAN
            // =========================================

            inputValidator: function (nilai) {

                return validasiAlasanPenghapusan(
                    nilai
                );

            },


            // =========================================
            // NORMALISASI ALASAN PENGHAPUSAN
            // =========================================

            preConfirm: function (nilai) {

                const pesanValidasi =
                    validasiAlasanPenghapusan(nilai);

                if (pesanValidasi) {

                    Swal.showValidationMessage(
                        pesanValidasi
                    );

                    return false;

                }

                return String(nilai ?? '').trim();

            },


            // =========================================
            // PENGATURAN TOMBOL KONFIRMASI
            // =========================================

            showCancelButton: true,

            confirmButtonText:
                'Ya, Hapus Serah Terima',

            cancelButtonText:
                'Batal',

            confirmButtonColor:
                '#dc2626',

            cancelButtonColor:
                '#6b7280',

            focusConfirm: false,

            focusCancel: true,

            allowOutsideClick: false,

            allowEscapeKey: true,


            // =========================================
            // PENGATURAN TAMPILAN POPUP
            // =========================================

            width: 680,

            padding: '16px',

            customClass: {

                popup: 'st-hapus-popup',

                icon: 'st-hapus-icon',

                title: 'st-hapus-title',

                htmlContainer: 'st-hapus-html',

                inputLabel: 'st-hapus-input-label',

                input: 'st-hapus-textarea',

                actions: 'st-hapus-actions',

                confirmButton: 'st-hapus-confirm',

                cancelButton: 'st-hapus-cancel',

                validationMessage: 'st-hapus-validasi'

            }

        });


        return hasilKonfirmasi;

    }
    // =========================================
    // 02.N. NOTIFIKASI HASIL PENGHAPUSAN
    // =========================================

    async function tampilkanNotifikasiPenghapusan(
        hasilPenghapusan,
        dataSerahTerima
    ) {

        // =========================================
        // NOTIFIKASI PENGHAPUSAN BERHASIL
        // =========================================

        if (hasilPenghapusan.berhasil) {

            await Swal.fire({

                icon: 'success',

                title: 'Penghapusan Berhasil',

                text:
                    'Serah Terima '
                    + dataSerahTerima.nomor
                    + ' berhasil dihapus. '
                    + 'Riwayat penghapusan telah disimpan.',

                confirmButtonText: 'OK',

                confirmButtonColor: '#16a34a',

                allowOutsideClick: false,

                allowEscapeKey: false

            });

            return;

        }


        // =========================================
        // NOTIFIKASI PENGHAPUSAN GAGAL
        // =========================================

        await Swal.fire({

            icon: 'warning',

            titleText: hasilPenghapusan.judul,

            text: hasilPenghapusan.pesan,

            confirmButtonText:
                hasilPenghapusan.muatUlang
                    ? 'Muat Ulang Dashboard'
                    : 'OK',

            confirmButtonColor: '#2563eb',

            allowOutsideClick: false,

            allowEscapeKey:
                !hasilPenghapusan.muatUlang

        });

    }
    
    // =========================================
    // 03. EVENT DELEGATION TOMBOL HAPUS
    // =========================================

        hasil.addEventListener('click', async function (event) {

        const tombolHapus = event.target.closest(
            '.serah-terima-btn-hapus'
        );

        if (
            !tombolHapus ||
            !hasil.contains(tombolHapus) ||
            tombolHapus.disabled
        ) {

            return;

        }

        event.preventDefault();


                        if (prosesSedangBerjalan()) {

            return;

        }


        // =========================================
        // AMBIL IDENTITAS SERAH TERIMA
        // =========================================

        const dataSerahTerima =
            ambilDataSerahTerima(tombolHapus);


        // =========================================
        // VALIDASI IDENTITAS SERAH TERIMA
        // =========================================

        if (!validasiDataSerahTerima(dataSerahTerima)) {

            console.error(
                'Identitas penghapusan Serah Terima tidak valid.'
            );

            return;


        }
                // =========================================
        // 03.A. STATUS AWAL PENGHAPUSAN
        // =========================================

        sedangKonfirmasi = true;

        let perluMuatUlang = false;


        try {

            // =========================================
            // 03.B. TAMPILKAN DIALOG KONFIRMASI
            // =========================================

            const hasilKonfirmasi =
                await tampilkanKonfirmasiPenghapusan(
                    dataSerahTerima
                );


            // =========================================
            // 03.C. PERIKSA HASIL KONFIRMASI
            // =========================================

            if (!hasilKonfirmasi.isConfirmed) {

                return;

            }


            // =========================================
            // 03.D. AMBIL ALASAN PENGHAPUSAN
            // =========================================

            const alasan = String(
                hasilKonfirmasi.value ?? ''
            ).trim();


            const pesanValidasi =
                validasiAlasanPenghapusan(alasan);


            if (pesanValidasi) {

                await Swal.fire({

                    icon: 'warning',

                    title: 'Alasan Tidak Valid',

                    text: pesanValidasi

                });

                return;

            }

            // =========================================
            // 03.D.1. PEMERIKSAAN TOKEN CSRF
            // =========================================

            if (!ambilTokenCsrf()) {

                perluMuatUlang = true;

                await Swal.fire({

                    icon: 'warning',

                    title: 'Token Keamanan Tidak Tersedia',

                    text:
                        'Token keamanan CSRF tidak tersedia. '
                        + 'Muat ulang dashboard sebelum '
                        + 'melakukan penghapusan.',

                    confirmButtonText:
                        'Muat Ulang Dashboard',

                    confirmButtonColor: '#2563eb',

                    allowOutsideClick: false,

                    allowEscapeKey: false

                });

                return;

            }
            // =========================================
            // 03.E. KUNCI PROSES PENGHAPUSAN
            // =========================================

            sedangMenghapus = true;

            sedangKonfirmasi = false;

            kunciTombolHapus(tombolHapus);


            // =========================================
            // 03.F. KIRIM REQUEST DELETE
            // =========================================

            perluMuatUlang = true;

            const response =
                await kirimRequestPenghapusan(
                    dataSerahTerima,
                    alasan
                );


            // =========================================
            // 03.G. TANGANI RESPONSE BACKEND
            // =========================================

            const hasilPenghapusan =
                await tanganiResponseBackend(
                    response,
                    dataSerahTerima
                );


            perluMuatUlang =
                hasilPenghapusan.muatUlang;


                       // =========================================
            // 03.H. HASIL PENGHAPUSAN
            // =========================================

            await tampilkanNotifikasiPenghapusan(
                hasilPenghapusan,
                dataSerahTerima
            );


                } catch (error) {

            console.error(
                'Terjadi kesalahan penghapusan Serah Terima:',
                error
            );

            await Swal.fire({

                icon: 'error',

                title: perluMuatUlang

                    ? 'Penghapusan Belum Terverifikasi'

                    : 'Proses Penghapusan Gagal',

                text: perluMuatUlang

                    ? 'Hasil penghapusan belum dapat dipastikan. '
                        + 'Muat ulang dashboard untuk memastikan '
                        + 'status Serah Terima sebelum '
                        + 'mencoba kembali.'

                    : 'Proses penghapusan tidak dapat dilanjutkan.',

                confirmButtonText: perluMuatUlang

                    ? 'Muat Ulang Dashboard'

                    : 'OK',

                confirmButtonColor: '#2563eb',

                allowOutsideClick: false,

                allowEscapeKey: !perluMuatUlang

            });


        
                } finally {

            // =========================================
            // 03.I. PEMBARUAN DAN PEMULIHAN STATUS
            // =========================================

            if (perluMuatUlang) {

                sedangKonfirmasi = false;

                sedangMenghapus = true;


                // Kunci seluruh tombol Hapus
                // sebelum dashboard dimuat ulang

                hasil.querySelectorAll(
                    '.serah-terima-btn-hapus'
                ).forEach(function (tombol) {

                    tombol.disabled = true;

                });


                muatUlangDashboard();

            } else {

                sedangKonfirmasi = false;

                sedangMenghapus = false;


                // Pulihkan tombol yang digunakan
                // apabila masih tersedia pada dashboard

                if (
                    tombolHapus.isConnected &&
                    tombolHapus.getAttribute('aria-busy') === 'true'
                ) {

                    pulihkanTombolHapus(tombolHapus);

                }

            }

        }

    });

}


/* =========================================
   INISIALISASI HAPUS SERAH TERIMA
========================================= */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initSerahTerimaHapus
    );

} else {

    initSerahTerimaHapus();

}
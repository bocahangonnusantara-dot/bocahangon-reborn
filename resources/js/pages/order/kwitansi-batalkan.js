import Swal from 'sweetalert2';

/* =========================================
   PEMBATALAN KWITANSI
========================================= */

function inisialisasiPembatalanKwitansi() {

    const daftarTombol = document.querySelectorAll(
        '.kwitansi-btn-batalkan'
    );

    if (!daftarTombol.length) {
        return;
    }

    let sedangMemproses = false;


    // =====================================
    // 01. FORMAT NOMINAL RUPIAH
    // =====================================

    function formatRupiah(nilai) {

        const bagian = String(nilai).split('.');

        const bilangan = bagian[0].replace(
            /\B(?=(\d{3})+(?!\d))/g,
            '.'
        );

        const desimal = bagian[1] || '00';

        return 'Rp' + bilangan +
            (Number(desimal) > 0
                ? ',' + desimal
                : '');
    }


    // =====================================
    // 02. PENGAMAN TEKS HTML
    // =====================================

    function amankanHtml(nilai) {

        const elemen = document.createElement('div');

        elemen.textContent = String(nilai ?? '');

        return elemen.innerHTML;
    }


    // =====================================
    // 03. STATUS TOMBOL
    // =====================================

    function kunciTombol(status) {

        daftarTombol.forEach(function (tombol) {

            tombol.disabled = status;

        });
    }


    // =====================================
    // 04. FORM KONFIRMASI PEMBATALAN
    // =====================================

    async function konfirmasiPembatalan(tombol) {

        const nomorKwitansi = amankanHtml(
            tombol.dataset.nomorKwitansi
        );

        const nomorInvoice = amankanHtml(
            tombol.dataset.nomorInvoice
        );

        const namaKlien = amankanHtml(
            tombol.dataset.namaKlien
        );

        const jumlahPembayaran = amankanHtml(
            formatRupiah(
                tombol.dataset.jumlahPembayaran
            )
        );

        return await Swal.fire({

            icon: 'warning',

            title: 'Batalkan Kwitansi?',

            width: 600,
            customClass: {
    popup: 'kwitansi-batal-popup'
},

            html: `
                <div class="kwitansi-batal-konfirmasi">

                    <p>
                        Pastikan Kwitansi yang akan
                        dibatalkan sudah benar.
                    </p>

                    <div class="kwitansi-batal-ringkasan">

                        <div>
                            <span>No. Kwitansi</span>
                            <strong>${nomorKwitansi}</strong>
                        </div>

                        <div>
                            <span>No. Invoice</span>
                            <strong>${nomorInvoice}</strong>
                        </div>

                        <div>
                            <span>Nama Klien</span>
                            <strong>${namaKlien}</strong>
                        </div>

                        <div>
                            <span>Jumlah Pembayaran</span>
                            <strong>${jumlahPembayaran}</strong>
                        </div>

                    </div>

                    <div class="kwitansi-batal-peringatan">
    Pembatalan akan mengoreksi pembayaran,
    sisa tagihan, dan status Invoice.
    Kwitansi tetap tersimpan dengan status
    Dibatalkan. Uang tidak otomatis
    dikembalikan kepada Klien.
</div>

                </div>
            `,

            input: 'textarea',

            inputLabel: 'Alasan Pembatalan (Wajib)',

            inputPlaceholder:
                'Masukkan alasan pembatalan Kwitansi...',

            inputAttributes: {
                maxlength: '10000',
                rows: '3',
                'aria-label': 'Alasan Pembatalan Kwitansi'
            },

            showCancelButton: true,

            confirmButtonText: 'Ya, Batalkan Kwitansi',

            cancelButtonText: 'Kembali',

            confirmButtonColor: '#dc2626',

            cancelButtonColor: '#64748b',

            reverseButtons: true,

            focusConfirm: false,

            allowOutsideClick: false,

            allowEscapeKey: true,

            inputValidator: function (nilai) {

                if (!nilai || !nilai.trim()) {

                    return 'Alasan pembatalan wajib diisi.';

                }

                if (nilai.trim().length > 10000) {

                    return 'Alasan pembatalan terlalu panjang.';

                }

            }

        });

    }


    // =====================================
    // 05. LOADING PEMBATALAN
    // =====================================

    function tampilkanLoading() {

        Swal.fire({

            title: 'Membatalkan Kwitansi...',

            text:
                'Mohon tunggu, sistem sedang memproses pembatalan.',

            allowOutsideClick: false,

            allowEscapeKey: false,

            showConfirmButton: false,

            didOpen: function () {

                Swal.showLoading();

            }

        });

    }


    // =====================================
    // 06. KIRIM PERMINTAAN KE BACKEND
    // =====================================

    async function kirimPembatalan(tombol, alasan) {

        const url = new URL(
            tombol.dataset.url,
            window.location.origin
        );

        if (url.origin !== window.location.origin) {

            throw new Error('Alamat pembatalan tidak valid.');

        }

        return await fetch(url.href, {

            method: 'PATCH',

            credentials: 'same-origin',

            headers: {

                'Accept': 'application/json',

                'Content-Type': 'application/json',

                'X-Requested-With': 'XMLHttpRequest',

                'X-CSRF-TOKEN': tombol.dataset.csrf

            },

            body: JSON.stringify({

                alasan_pembatalan: alasan.trim()

            })

        });

    }


    // =====================================
    // 07. TANGANI RESPONSE BACKEND
    // =====================================

    async function tanganiResponse(response) {

        let payload = null;

        try {

            payload = await response.json();

        } catch {

            payload = null;

        }


        // PEMBATALAN BERHASIL

        if (
            response.ok &&
            payload?.success === true &&
            payload?.data?.status_kwitansi === 'dibatalkan'
        ) {

            await Swal.fire({

                icon: 'success',

                title: 'Kwitansi Berhasil Dibatalkan',

                text:
                    'Pembayaran dan sisa tagihan Invoice telah diperbarui. Riwayat pembatalan telah disimpan.',

                confirmButtonText: 'OK',

                confirmButtonColor: '#303658',

                allowOutsideClick: false,

                allowEscapeKey: false

            });

            if (typeof payload.redirect === 'string') {

                const urlKembali = new URL(
                    payload.redirect,
                    window.location.origin
                );

                if (
                    urlKembali.origin ===
                    window.location.origin
                ) {

                    window.location.assign(
                        urlKembali.href
                    );

                    return true;

                }

            }

            window.location.reload();

            return true;

        }


        // VALIDASI GAGAL

        if (response.status === 422) {

            const pesan =
                payload?.errors?.alasan_pembatalan?.[0] ||
                'Data pembatalan Kwitansi tidak valid.';

            await Swal.fire({

                icon: 'warning',

                title: 'Validasi Gagal',

                text: pesan,

                confirmButtonColor: '#303658'

            });

            return false;

        }


        // SESI BERAKHIR

        if (
            response.status === 401 ||
            response.status === 419
        ) {

            await Swal.fire({

                icon: 'warning',

                title: 'Sesi Telah Berakhir',

                text:
                    'Muat ulang halaman atau masuk kembali sebelum melanjutkan.',

                confirmButtonColor: '#303658'

            });

            window.location.reload();

            return true;

        }


        // AKSES DITOLAK

        if (response.status === 403) {

            await Swal.fire({

                icon: 'error',

                title: 'Akses Ditolak',

                text:
                    'Permintaan pembatalan tidak diizinkan.',

                confirmButtonColor: '#303658'

            });

            return false;

        }


        // DATA TIDAK TERSEDIA ATAU BERUBAH

        if (
            response.status === 404 ||
            response.status === 409
        ) {

            await Swal.fire({

                icon: 'warning',

                title: 'Pembatalan Tidak Dapat Dilanjutkan',

                text:
                    payload?.message ||
                    'Data Kwitansi atau Invoice telah berubah.',

                confirmButtonColor: '#303658'

            });

            window.location.reload();

            return true;

        }


        // RESPONSE BELUM TERVERIFIKASI

        throw new Error(
            'Hasil pembatalan belum dapat diverifikasi.'
        );

    }


    // =====================================
    // 08. EVENT TOMBOL BATALKAN
    // =====================================

    daftarTombol.forEach(function (tombol) {

        tombol.addEventListener('click', async function () {

            if (sedangMemproses) {

                return;

            }

            sedangMemproses = true;

            kunciTombol(true);

            let halamanDimuatUlang = false;


            try {

                const hasilKonfirmasi =
                    await konfirmasiPembatalan(tombol);

                if (!hasilKonfirmasi.isConfirmed) {

                    return;

                }

                tampilkanLoading();

                const response = await kirimPembatalan(

                    tombol,

                    hasilKonfirmasi.value

                );

                halamanDimuatUlang =
                    await tanganiResponse(response);


            } catch (error) {

                console.error(
                    'Pembatalan Kwitansi:',
                    error
                );

                await Swal.fire({

                    icon: 'warning',

                    title: 'Pembatalan Belum Terverifikasi',

                    text:
                        'Sistem belum dapat memastikan hasil pembatalan. Halaman akan dimuat ulang untuk memeriksa status Kwitansi terbaru.',

                    confirmButtonText: 'Muat Ulang',

                    confirmButtonColor: '#303658',

                    allowOutsideClick: false,

                    allowEscapeKey: false

                });

                halamanDimuatUlang = true;

                window.location.reload();


            } finally {

                if (!halamanDimuatUlang) {

                    sedangMemproses = false;

                    kunciTombol(false);

                }

            }

        });

    });

}


// =========================================
// 09. INISIALISASI HALAMAN
// =========================================

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        inisialisasiPembatalanKwitansi,
        { once: true }
    );

} else {

    inisialisasiPembatalanKwitansi();

}
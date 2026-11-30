
import Swal from 'sweetalert2';

/* =========================================
   FORM AKUN PEMASUKAN PEMBUKUAN
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    /* =========================================
       NOTIFIKASI BERHASIL
    ========================================= */

    const notifikasiSukses = document.querySelector(
        '.pembukuan-pemasukan-notifikasi-sukses'
    );

    if (notifikasiSukses) {

        const pesan = notifikasiSukses.textContent.trim();

        if (pesan) {

            notifikasiSukses.hidden = true;

            Swal.fire({

                title: 'Berhasil',

                text: pesan,

                icon: 'success',

                confirmButtonText: 'OK',

                confirmButtonColor: '#465780',

                allowOutsideClick: false

            });

        }

    }

/* =========================================
   NOTIFIKASI VALIDASI BACKEND
========================================= */

const notifikasiError = document.getElementById(
    'pemasukanFormNotifikasiError'
);

if (notifikasiError) {

    const pesan = notifikasiError.textContent.trim();

    if (pesan) {

        Swal.fire({

            title: 'Data Belum Valid',

            text: pesan,

            icon: 'warning',

            confirmButtonText: 'OK',

            confirmButtonColor: '#465780'

        });

    }

}
    /* =========================================
       IDENTIFIKASI FORMULIR
    ========================================= */

    const form =
        document.getElementById('formEditAkunPemasukan') ||
        document.getElementById('formTambahAkunPemasukan');

    if (!form) {
        return;
    }

    const modeEdit = form.id === 'formEditAkunPemasukan';

    const tombolSimpan = form.querySelector(
        'button[type="submit"]'
    );

    if (!tombolSimpan) {
        return;
    }

    const alasan = form.querySelector('[name="alasan"]');

    let sedangKonfirmasi = false;

    let sedangMenyimpan = false;


    /* =========================================
       DATA AWAL FORMULIR
    ========================================= */

    function ambilDataAkun() {

        const data = new FormData(form);

        const kolom = [

            'kode_akun',

            'nama_akun',

            'parent_id',

            'saldo_normal',

            'is_posting',

            'keterangan'

        ];

        return JSON.stringify(

            kolom.map(function (nama) {

                return String(
                    data.get(nama) ?? ''
                ).trim();

            })

        );

    }

    const dataAwal = ambilDataAkun();


    /* =========================================
       VALIDASI DAN KONFIRMASI SUBMIT
    ========================================= */

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (
            sedangKonfirmasi ||
            sedangMenyimpan ||
            tombolSimpan.disabled
        ) {
            return;
        }

        sedangKonfirmasi = true;

        try {

            /* VALIDASI FORMULIR */

            if (!form.reportValidity()) {
                return;
            }


            /* VALIDASI PERUBAHAN DATA */

            if (
                modeEdit &&
                ambilDataAkun() === dataAwal
            ) {

                await Swal.fire({

                    title: 'Tidak Ada Perubahan',

                    text: 'Belum terdapat perubahan data akun pemasukan.',

                    icon: 'warning',

                    confirmButtonText: 'OK',

                    confirmButtonColor: '#465780'

                });

                return;

            }


            /* VALIDASI ALASAN PERUBAHAN */

            if (
                modeEdit &&
                (!alasan || !alasan.value.trim())
            ) {

                await Swal.fire({

                    title: 'Alasan Perubahan Wajib Diisi',

                    text: 'Masukkan alasan perubahan data akun pemasukan.',

                    icon: 'warning',

                    confirmButtonText: 'OK',

                    confirmButtonColor: '#465780'

                });

                alasan?.focus();

                return;

            }


            /* IDENTITAS AKUN */

            const kodeAkun = form.querySelector(
                '[name="kode_akun"]'
            )?.value.trim() || '';

            const namaAkun = form.querySelector(
                '[name="nama_akun"]'
            )?.value.trim() || '';


            /* KONFIRMASI SWEETALERT2 */

            const konfirmasi = await Swal.fire({

                title: modeEdit
                    ? 'Simpan Perubahan?'
                    : 'Simpan Akun Pemasukan?',

                text: modeEdit
                    ? `Perubahan akun ${kodeAkun} - ${namaAkun} akan dicatat dalam riwayat aktivitas.`
                    : `Akun ${kodeAkun} - ${namaAkun} akan didaftarkan sebagai akun pemasukan.`,

                icon: 'question',

                showCancelButton: true,

                confirmButtonText: modeEdit
                    ? 'Ya, Simpan Perubahan'
                    : 'Ya, Simpan',

                cancelButtonText: 'Batal',

                confirmButtonColor: '#465780',

                cancelButtonColor: '#64748b',

                reverseButtons: true,

                focusCancel: true,

                allowOutsideClick: false

            });

            if (!konfirmasi.isConfirmed) {
                return;
            }


            /* VALIDASI AKHIR */

            if (!form.reportValidity()) {
                return;
            }


            /* PROSES PENYIMPANAN */

            sedangMenyimpan = true;

            tombolSimpan.disabled = true;

            tombolSimpan.textContent = 'Menyimpan...';

            Swal.fire({

                title: 'Menyimpan Data',

                text: 'Mohon tunggu, data sedang diproses.',

                allowOutsideClick: false,

                allowEscapeKey: false,

                showConfirmButton: false,

                didOpen: function () {

                    Swal.showLoading();

                }

            });


            /* SUBMIT KE CONTROLLER LARAVEL */

            HTMLFormElement.prototype.submit.call(form);

        } catch (error) {

            sedangMenyimpan = false;

            tombolSimpan.disabled = false;

            tombolSimpan.textContent = modeEdit
                ? 'Simpan Perubahan'
                : 'Simpan';

            console.error(error);

            await Swal.fire({

                title: 'Penyimpanan Belum Terverifikasi',

                text: 'Periksa kembali data akun sebelum mencoba menyimpan ulang.',

                icon: 'warning',

                confirmButtonText: 'OK',

                confirmButtonColor: '#465780'

            });

        } finally {

            sedangKonfirmasi = false;

        }

    });

});


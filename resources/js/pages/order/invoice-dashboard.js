import Swal from 'sweetalert2';

/* =========================================
   LIVE SEARCH DASHBOARD INVOICE
========================================= */

function initInvoiceDashboard() {

    const form =
        document.getElementById('invoiceFilterForm');

    const inputCari =
        document.getElementById('invoiceSearchInput');

    const hasil =
        document.getElementById('invoiceDashboardResults');

    const tabs =
        document.getElementById('invoiceDashboardTabs');

    const status =
        document.getElementById('invoiceSearchStatus');

    const tombolTerapkan =
        document.getElementById('invoiceBtnTerapkan');

    const tombolReset =
        document.getElementById('invoiceBtnReset');


    // Hanya berjalan pada halaman Invoice

    if (!form) {
        return;
    }

    if (!inputCari || !hasil || !tabs || !status) {

        console.error(
            'Komponen Live Search Invoice belum lengkap.'
        );

        return;
    }


    const filterBulan =
        form.querySelector('[name="bulan"]');

    const filterTahun =
        form.querySelector('[name="tahun"]');


    if (!filterBulan || !filterTahun) {

        console.error(
            'Filter bulan atau tahun tidak ditemukan.'
        );

        return;
    }


    let debounceTimer = null;

    let requestController = null;

    let requestId = 0;


    /* =========================================
       01. MEMBUAT URL FILTER
    ========================================= */

    function buatUrlFilter() {

        const url = new URL(
            form.action,
            window.location.origin
        );

        const params = new URLSearchParams(
            new FormData(form)
        );

        params.delete('page');

        url.search = params.toString();

        return url;
    }


    /* =========================================
       02. MEMBATALKAN REQUEST SEBELUMNYA
    ========================================= */

    function batalkanRequest() {

        clearTimeout(debounceTimer);

        requestId++;

        if (requestController) {

            requestController.abort();

            requestController = null;
        }

        hasil.classList.remove('is-loading');

        hasil.removeAttribute('aria-busy');

        status.hidden = true;
    }


    /* =========================================
       03. MEMUAT DATA DASHBOARD
    ========================================= */

    async function muatDashboard(
        url = buatUrlFilter()
    ) {

        batalkanRequest();

        const idSaatIni = requestId;

        requestController = new AbortController();

        const controllerSaatIni = requestController;


        // Indikator loading

        hasil.classList.add('is-loading');

        hasil.setAttribute('aria-busy', 'true');

        status.textContent = 'Memuat data...';

        status.hidden = false;


        try {

            const response = await fetch(url, {

                method: 'GET',

                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },

                signal: controllerSaatIni.signal

            });


            if (!response.ok) {

                throw new Error(
                    'Gagal memuat data Invoice.'
                );
            }


            const html = await response.text();

            const parser = new DOMParser();

            const halamanBaru = parser.parseFromString(
                html,
                'text/html'
            );


            const hasilBaru =
                halamanBaru.getElementById(
                    'invoiceDashboardResults'
                );

            const tabsBaru =
                halamanBaru.getElementById(
                    'invoiceDashboardTabs'
                );


            // Abaikan hasil pencarian lama

            if (idSaatIni !== requestId) {
                return;
            }


            if (!hasilBaru || !tabsBaru) {

                throw new Error(
                    'Komponen dashboard tidak ditemukan.'
                );
            }


            // Perbarui tabel

            hasil.innerHTML = hasilBaru.innerHTML;


            // Perbarui jumlah data pada tab

            tabs.innerHTML = tabsBaru.innerHTML;


            // Perbarui URL tanpa refresh halaman

            window.history.replaceState(
                window.history.state,
                '',
                url.toString()
            );


            status.hidden = true;


            // Sembunyikan tombol Terapkan

            if (tombolTerapkan) {

                tombolTerapkan.hidden = true;
            }


        } catch (error) {

            if (
                error.name === 'AbortError' ||
                idSaatIni !== requestId
            ) {
                return;
            }


            console.error(
                'Live Search Invoice:',
                error
            );


            status.textContent =
                'Data gagal dimuat. Silakan coba kembali.';

            status.hidden = false;


            // Tombol cadangan apabila AJAX gagal

            if (tombolTerapkan) {

                tombolTerapkan.hidden = false;
            }


        } finally {

            if (idSaatIni === requestId) {

                hasil.classList.remove('is-loading');

                hasil.removeAttribute('aria-busy');

                requestController = null;
            }
        }
    }


    /* =========================================
       04. PENCARIAN OTOMATIS
    ========================================= */

    inputCari.addEventListener('input', function () {

        batalkanRequest();

        debounceTimer = setTimeout(function () {

            muatDashboard();

        }, 350);

    });


    /* =========================================
       05. FILTER BULAN OTOMATIS
    ========================================= */

    filterBulan.addEventListener('change', function () {

        muatDashboard();

    });


    /* =========================================
       06. FILTER TAHUN OTOMATIS
    ========================================= */

    filterTahun.addEventListener('change', function () {

        muatDashboard();

    });


    /* =========================================
       07. SUBMIT FORM / TOMBOL ENTER
    ========================================= */

    form.addEventListener('submit', function (event) {

        event.preventDefault();

        muatDashboard();

    });


    /* =========================================
       08. RESET FILTER
    ========================================= */

    if (tombolReset) {

        tombolReset.addEventListener(
            'click',
            function (event) {

                event.preventDefault();

                batalkanRequest();


                const tanggal = new Date();

                const bulanSekarang = String(
                    tanggal.getMonth() + 1
                ).padStart(2, '0');

                const tahunSekarang = String(
                    tanggal.getFullYear()
                );


                filterBulan.value = bulanSekarang;

                filterTahun.value = tahunSekarang;

                inputCari.value = '';


                muatDashboard();

            }
        );
    }


    /* =========================================
       09. PAGINATION TANPA REFRESH
    ========================================= */

    hasil.addEventListener('click', function (event) {

        const link = event.target.closest(
            '.invoice-pagination a[href]'
        );

        if (!link) {
            return;
        }

        if (
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }


        event.preventDefault();


        const url = buatUrlFilter();

        const urlPagination = new URL(link.href);

        const halaman =
            urlPagination.searchParams.get('page');


        if (halaman) {

            url.searchParams.set('page', halaman);
        }


        muatDashboard(url);

    });

/* =========================================
   HAPUS INVOICE
========================================= */

let prosesHapus = false;

hasil.addEventListener('click', async function (event) {

    const tombol = event.target.closest(
        '.invoice-btn-hapus[data-url]'
    );

    if (!tombol || tombol.disabled || prosesHapus) {
        return;
    }

    event.preventDefault();

    prosesHapus = true;

    tombol.disabled = true;

    try {

        const url = tombol.dataset.url;

        const nomor = tombol.dataset.nomor;

        const klien = tombol.dataset.klien;

        // 01. Konfirmasi penghapusan

        const konfirmasi = await Swal.fire({

            title: 'Hapus Invoice?',

            text:
                `Nomor Invoice: ${nomor}\n` +
                `Nama Klien: ${klien}\n\n` +
                'Invoice akan dipindahkan ke arsip ' +
                'dan dapat dipulihkan kembali.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonText: 'Ya, Hapus Invoice',

            cancelButtonText: 'Batal',

            confirmButtonColor: '#dc2626',

            cancelButtonColor: '#64748b',

            reverseButtons: true

        });

        if (!konfirmasi.isConfirmed) {
            return;
        }

        // 02. Ambil CSRF Token

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.content;

        if (!csrfToken) {

            throw new Error(
                'CSRF Token tidak ditemukan.'
            );

        }

        batalkanRequest();

        // 03. Tampilkan proses penghapusan

        Swal.fire({

            title: 'Memproses penghapusan...',

            text: 'Mohon tunggu sebentar.',

            allowOutsideClick: false,

            allowEscapeKey: false,

            showConfirmButton: false,

            didOpen: function () {

                Swal.showLoading();

            }

        });

        // 04. Kirim request DELETE

        const response = await fetch(url, {

            method: 'DELETE',

            headers: {

                'X-CSRF-TOKEN': csrfToken,

                'X-Requested-With': 'XMLHttpRequest',

                'Accept': 'application/json'

            }

        });

        const data = await response.json().catch(
            () => null
        );

        if (!response.ok || !data?.success) {

            throw new Error(

                data?.errors?.invoice?.[0] ||

                data?.message ||

                'Invoice gagal dihapus.'

            );

        }

        // 05. Notifikasi berhasil

        await Swal.fire({

            title: 'Invoice berhasil dihapus!',

            text:
                `Invoice ${nomor} telah ` +
                'dipindahkan ke arsip.',

            icon: 'success',

            confirmButtonText: 'OK',

            confirmButtonColor: '#323653'

        });

        // 06. Muat ulang dashboard
        // Agar statistik dan tabel ikut diperbarui

        window.location.assign(
            buatUrlFilter().toString()
        );

    } catch (error) {

        console.error(
            'Hapus Invoice:',
            error
        );

        await Swal.fire({

            title: 'Penghapusan tidak dapat dikonfirmasi',

            text:
                error.message +
                ' Periksa kembali daftar Invoice.',

            icon: 'error',

            confirmButtonText: 'OK'

        });

    } finally {

        prosesHapus = false;

        tombol.disabled = false;

    }

});
    /* =========================================
       10. SEMBUNYIKAN TOMBOL TERAPKAN
    ========================================= */

    if (tombolTerapkan) {

        tombolTerapkan.hidden = true;
    }


    console.info(
        'Live Search Invoice berhasil diinisialisasi.'
    );

}

/* =========================================
   PULIHKAN INVOICE DARI ARSIP
========================================= */

function initInvoiceRestore() {

    const daftarTombol = document.querySelectorAll(
        '.invoice-btn-restore[data-url]'
    );

    if (!daftarTombol.length) {
        return;
    }

    let prosesRestore = false;

    daftarTombol.forEach(function (tombol) {

        tombol.addEventListener('click', async function (event) {

            event.preventDefault();

            if (prosesRestore || tombol.disabled) {
                return;
            }

            prosesRestore = true;

            tombol.disabled = true;

            try {

                const url = tombol.dataset.url;

                const nomor = tombol.dataset.nomor;

                const klien = tombol.dataset.klien;


                // 01. Konfirmasi pemulihan

                const konfirmasi = await Swal.fire({

                    title: 'Pulihkan Invoice?',

                    text:
                        `Nomor Invoice: ${nomor}\n` +
                        `Nama Klien: ${klien}\n\n` +
                        'Invoice akan dikembalikan ' +
                        'ke daftar Invoice aktif.',

                    icon: 'question',

                    showCancelButton: true,

                    confirmButtonText: 'Ya, Pulihkan Invoice',

                    cancelButtonText: 'Batal',

                    confirmButtonColor: '#323653',

                    cancelButtonColor: '#64748b',

                    reverseButtons: true

                });

                if (!konfirmasi.isConfirmed) {
                    return;
                }


                // 02. Ambil CSRF Token

                const csrfToken = document.querySelector(
                    'meta[name="csrf-token"]'
                )?.content;

                if (!csrfToken) {

                    throw new Error(
                        'CSRF Token tidak ditemukan.'
                    );

                }


                // 03. Tampilkan proses pemulihan

                Swal.fire({

                    title: 'Memproses pemulihan...',

                    text: 'Mohon tunggu sebentar.',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    showConfirmButton: false,

                    didOpen: function () {

                        Swal.showLoading();

                    }

                });


                // 04. Kirim request PATCH

                const response = await fetch(url, {

                    method: 'PATCH',

                    headers: {

                        'X-CSRF-TOKEN': csrfToken,

                        'X-Requested-With': 'XMLHttpRequest',

                        'Accept': 'application/json'

                    }

                });

                const data = await response.json().catch(
                    () => null
                );

                if (!response.ok || !data?.success) {

                    throw new Error(

                        data?.errors?.invoice?.[0] ||

                        data?.message ||

                        'Invoice gagal dipulihkan.'

                    );

                }


                // 05. Notifikasi berhasil

                await Swal.fire({

                    title: 'Invoice berhasil dipulihkan!',

                    text:
                        `Invoice ${nomor} telah ` +
                        'dikembalikan ke daftar Invoice aktif.',

                    icon: 'success',

                    confirmButtonText: 'OK',

                    confirmButtonColor: '#323653'

                });


                // 06. Muat ulang halaman Arsip

                const urlArsip = new URL(
                    window.location.href
                );

                urlArsip.searchParams.delete('page');

                window.location.assign(
                    urlArsip.toString()
                );


            } catch (error) {

                console.error(
                    'Pulihkan Invoice:',
                    error
                );

                await Swal.fire({

                    title: 'Pemulihan tidak dapat dikonfirmasi',

                    text:
                        error.message +
                        ' Periksa kembali daftar Arsip Invoice.',

                    icon: 'error',

                    confirmButtonText: 'OK'

                });

            } finally {

                prosesRestore = false;

                tombol.disabled = false;

            }

        });

    });

    console.info(
        'Fitur Pulihkan Invoice berhasil diinisialisasi.'
    );

}
/* =========================================
   INISIALISASI DASHBOARD DAN ARSIP INVOICE
========================================= */

function initInvoicePages() {

    initInvoiceRestore();

    initInvoiceDashboard();

}

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initInvoicePages
    );

} else {

    initInvoicePages();

}
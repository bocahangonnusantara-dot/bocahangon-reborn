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
   INISIALISASI DASHBOARD INVOICE
========================================= */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initInvoiceDashboard
    );

} else {

    initInvoiceDashboard();
}
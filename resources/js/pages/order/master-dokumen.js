function initMasterDokumen() {

    /* =========================================
       01. IDENTIFIKASI ELEMEN
    ========================================= */

    const form = document.getElementById(
        'masterDokumenFilterForm'
    );

    if (!form) return;

    const inputCari = document.getElementById(
        'masterDokumenSearchInput'
    );

    const tombolCari = document.getElementById(
        'masterDokumenBtnCari'
    );

    const tombolReset = document.getElementById(
        'masterDokumenBtnReset'
    );

    const results = document.getElementById(
        'masterDokumenResults'
    );

    const listCount = document.getElementById(
        'masterDokumenListCount'
    );

    if (
        !inputCari ||
        !tombolCari ||
        !tombolReset ||
        !results ||
        !listCount
    ) {
        return;
    }


    /* =========================================
       02. STATUS PENCARIAN
    ========================================= */

    let debounceTimer = null;

    let requestController = null;

    let requestId = 0;

    const debounceDelay = 350;

    const baseUrl = new URL(
        form.action,
        window.location.origin
    );


    /* =========================================
       03. AKTIFKAN LIVE SEARCH
    ========================================= */

    tombolCari.classList.add('md-hidden');

    listCount.setAttribute('aria-live', 'polite');

    results.setAttribute('aria-busy', 'false');


    /* =========================================
       04. STATUS LOADING
    ========================================= */

    function aturLoading(status) {

        results.classList.toggle(
            'md-loading',
            status
        );

        results.setAttribute(
            'aria-busy',
            String(status)
        );

    }


    /* =========================================
       05. BATALKAN PERMINTAAN SEBELUMNYA
    ========================================= */

    function batalkanPermintaan() {

        clearTimeout(debounceTimer);

        requestId++;

        if (requestController) {

            requestController.abort();

            requestController = null;

        }

        aturLoading(false);

    }


    /* =========================================
       06. MEMBUAT URL PENCARIAN
    ========================================= */

    function buatUrlPencarian() {

        const url = new URL(baseUrl.href);

        const kataKunci = inputCari.value.trim();

        if (kataKunci !== '') {

            url.searchParams.set(
                'cari',
                kataKunci
            );

        }

        return url;

    }


    /* =========================================
       07. MUAT HASIL DARI SERVER
    ========================================= */

    async function muatHasil(url) {

        batalkanPermintaan();

        const targetUrl = new URL(
            url,
            window.location.origin
        );

        if (
            targetUrl.origin !== baseUrl.origin ||
            targetUrl.pathname !== baseUrl.pathname
        ) {
            return;
        }

        const idPermintaan = requestId;

        const controller = new AbortController();

        requestController = controller;

        aturLoading(true);

        try {

            const response = await fetch(
                targetUrl.href,
                {
                    method: 'GET',

                    headers: {
                        'Accept': 'text/html'
                    },

                    credentials: 'same-origin',

                    cache: 'no-store',

                    signal: controller.signal
                }
            );

            if (idPermintaan !== requestId) {
                return;
            }

            if (!response.ok) {

                throw new Error(
                    `HTTP ${response.status}`
                );

            }

            if (response.redirected) {

                window.location.assign(
                    targetUrl.href
                );

                return;

            }

            const html = await response.text();

            if (idPermintaan !== requestId) {
                return;
            }

            const parser = new DOMParser();

            const dokumen = parser.parseFromString(
                html,
                'text/html'
            );

            const hasilBaru = dokumen.getElementById(
                'masterDokumenResults'
            );

            const jumlahBaru = dokumen.getElementById(
                'masterDokumenListCount'
            );

            if (!hasilBaru || !jumlahBaru) {

                throw new Error(
                    'Struktur hasil Master Dokumen tidak ditemukan.'
                );

            }


            // PERBARUI TABEL DAN PAGINATION

            results.innerHTML = hasilBaru.innerHTML;


            // PERBARUI JUMLAH DOKUMEN

            listCount.textContent =
                jumlahBaru.textContent.trim();


            // PERBARUI URL TANPA RELOAD

            window.history.replaceState(
                window.history.state,
                '',
                targetUrl.href
            );

        } catch (error) {

            if (
                error.name === 'AbortError' ||
                idPermintaan !== requestId
            ) {
                return;
            }

            console.error(
                'Kesalahan Live Search Master Dokumen:',
                error
            );


            // FALLBACK PENCARIAN MANUAL

            tombolCari.classList.remove('md-hidden');

        } finally {

            if (idPermintaan === requestId) {

                requestController = null;

                aturLoading(false);

            }

        }

    }


    /* =========================================
       08. LIVE SEARCH DENGAN DEBOUNCE
    ========================================= */

    inputCari.addEventListener(
        'input',
        function () {

            batalkanPermintaan();

            aturLoading(true);

            debounceTimer = setTimeout(
                function () {

                    muatHasil(
                        buatUrlPencarian()
                    );

                },
                debounceDelay
            );

        }
    );


    /* =========================================
       09. SUBMIT PENCARIAN
    ========================================= */

    form.addEventListener(
        'submit',
        function (event) {

            // Jika AJAX gagal, gunakan GET biasa.

            if (
                !tombolCari.classList.contains(
                    'md-hidden'
                )
            ) {

                batalkanPermintaan();

                return;

            }

            event.preventDefault();

            muatHasil(
                buatUrlPencarian()
            );

        }
    );


    /* =========================================
       10. RESET PENCARIAN
    ========================================= */

    tombolReset.addEventListener(
        'click',
        function (event) {

            if (
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey
            ) {
                return;
            }

            event.preventDefault();

            inputCari.value = '';

            muatHasil(baseUrl.href);

        }
    );


    /* =========================================
       11. PAGINATION TANPA RELOAD
    ========================================= */

    results.addEventListener(
        'click',
        function (event) {

            const link = event.target.closest(
                'a.md-page-link'
            );

            if (!link) return;

            if (
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey
            ) {
                return;
            }

            event.preventDefault();

            if (
                results.classList.contains(
                    'md-loading'
                )
            ) {
                return;
            }

            muatHasil(link.href);

        }
    );


    /* =========================================
       12. NAVIGASI BROWSER
    ========================================= */

    window.addEventListener(
        'popstate',
        function () {

            const url = new URL(
                window.location.href
            );

            if (
                url.pathname !== baseUrl.pathname
            ) {
                return;
            }

            inputCari.value =
                url.searchParams.get('cari') || '';

            muatHasil(url.href);

        }
    );

}


/* =========================================
   13. INISIALISASI
========================================= */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initMasterDokumen
    );

} else {

    initMasterDokumen();

}
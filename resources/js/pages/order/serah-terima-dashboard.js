
/* =========================================
   DASHBOARD SERAH TERIMA
   LIVE SEARCH DAN FILTER OTOMATIS
========================================= */

function initSerahTerimaDashboard() {

    // =========================================
    // 01. ELEMEN DASHBOARD
    // =========================================

    const form =
        document.getElementById('serahTerimaFilterForm');

    const inputCari =
        document.getElementById('serahTerimaSearchInput');

    const filterBulan =
        document.getElementById('serahTerimaFilterBulan');

    const filterTahun =
        document.getElementById('serahTerimaFilterTahun');

    const hasil =
        document.getElementById('serahTerimaDashboardResults');

    const jumlahData =
        document.getElementById('serahTerimaListCount');

    const tombolTerapkan =
        document.getElementById('serahTerimaBtnTerapkan');

    const tombolReset =
        document.getElementById('serahTerimaBtnReset');


    // Pastikan hanya berjalan di Dashboard Serah Terima

    if (
        !form ||
        !inputCari ||
        !filterBulan ||
        !filterTahun ||
        !hasil ||
        !jumlahData ||
        !tombolTerapkan ||
        !tombolReset
    ) {
        return;
    }


    // =========================================
    // 02. VARIABEL REQUEST
    // =========================================

    let debounceTimer = null;

    let abortController = null;

    let requestId = 0;


    // =========================================
    // 03. SEMBUNYIKAN TOMBOL TERAPKAN
    // =========================================

    tombolTerapkan.classList.add('serah-terima-hidden');


    // =========================================
    // 04. MEMBUAT URL FILTER
    // =========================================

    function buatUrlFilter() {

        const url = new URL(
            form.action,
            window.location.origin
        );

        const formData = new FormData(form);

        formData.forEach(function (value, key) {

            url.searchParams.set(key, value);

        });

        url.searchParams.delete('page');

        return url;

    }


    // =========================================
    // 05. BATALKAN REQUEST SEBELUMNYA
    // =========================================

    function batalkanRequest() {

        clearTimeout(debounceTimer);

        debounceTimer = null;

        requestId++;

        if (abortController) {

            abortController.abort();

            abortController = null;

        }

        hasil.classList.remove('serah-terima-loading');

        hasil.removeAttribute('aria-busy');

    }


    // =========================================
    // 06. MEMUAT DATA DASHBOARD
    // =========================================

    async function muatDashboard(url) {

        batalkanRequest();

        const currentRequestId = requestId;

        abortController = new AbortController();

        hasil.classList.add('serah-terima-loading');

        hasil.setAttribute('aria-busy', 'true');

        tombolTerapkan.classList.add(
            'serah-terima-hidden'
        );


        try {

            const response = await fetch(url, {

                method: 'GET',

                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },

                credentials: 'same-origin',

                signal: abortController.signal

            });


            if (!response.ok) {

                throw new Error(
                    'Gagal memuat data Serah Terima.'
                );

            }


            const html = await response.text();

            const parser = new DOMParser();

            const documentBaru = parser.parseFromString(
                html,
                'text/html'
            );


            // =========================================
            // AMBIL HASIL DASHBOARD TERBARU
            // =========================================

            const hasilBaru =
                documentBaru.getElementById(
                    'serahTerimaDashboardResults'
                );

            const jumlahDataBaru =
                documentBaru.getElementById(
                    'serahTerimaListCount'
                );

            const bulanBaru =
                documentBaru.getElementById(
                    'serahTerimaFilterBulan'
                );

            const tahunBaru =
                documentBaru.getElementById(
                    'serahTerimaFilterTahun'
                );


            if (
                !hasilBaru ||
                !jumlahDataBaru ||
                !bulanBaru ||
                !tahunBaru
            ) {

                throw new Error(
                    'Struktur Dashboard Serah Terima tidak ditemukan.'
                );

            }


            // Abaikan response yang sudah tidak berlaku

            if (currentRequestId !== requestId) {

                return;

            }


            // =========================================
            // PERBARUI TABEL DAN JUMLAH DATA
            // =========================================

            hasil.innerHTML = hasilBaru.innerHTML;

            jumlahData.textContent =
                jumlahDataBaru.textContent.trim();


            // Sinkronisasi filter dengan backend

            filterBulan.innerHTML = bulanBaru.innerHTML;

            filterBulan.value = bulanBaru.value;

            filterTahun.innerHTML = tahunBaru.innerHTML;

            filterTahun.value = tahunBaru.value;


            // =========================================
            // PERBARUI ALAMAT BROWSER
            // =========================================

            window.history.replaceState(
                window.history.state,
                '',
                url.toString()
            );


        } catch (error) {

            if (
                error.name === 'AbortError' ||
                currentRequestId !== requestId
            ) {

                return;

            }

            console.error(
                'Dashboard Serah Terima:',
                error
            );


            // Tampilkan tombol manual jika AJAX gagal

            tombolTerapkan.classList.remove(
                'serah-terima-hidden'
            );


        } finally {

            if (currentRequestId === requestId) {

                hasil.classList.remove(
                    'serah-terima-loading'
                );

                hasil.removeAttribute('aria-busy');

                abortController = null;

            }

        }

    }


    // =========================================
    // 07. LIVE SEARCH
    // =========================================

    inputCari.addEventListener('input', function () {

        batalkanRequest();

        debounceTimer = setTimeout(function () {

            muatDashboard(buatUrlFilter());

        }, 350);

    });


    // =========================================
    // 08. FILTER BULAN OTOMATIS
    // =========================================

    filterBulan.addEventListener('change', function () {

        muatDashboard(buatUrlFilter());

    });


    // =========================================
    // 09. FILTER TAHUN OTOMATIS
    // =========================================

    filterTahun.addEventListener('change', function () {

        muatDashboard(buatUrlFilter());

    });


    // =========================================
    // 10. SUBMIT FORM
    // =========================================

    form.addEventListener('submit', function (event) {

        // Gunakan submit GET biasa jika AJAX gagal

        if (
            !tombolTerapkan.classList.contains(
                'serah-terima-hidden'
            )
        ) {

            batalkanRequest();

            return;

        }

        event.preventDefault();

        muatDashboard(buatUrlFilter());

    });


    // =========================================
    // 11. RESET FILTER
    // =========================================

    tombolReset.addEventListener('click', function () {

        // Controller menentukan filter default

        batalkanRequest();

    });


    // =========================================
    // 12. PAGINATION AJAX
    // =========================================

    hasil.addEventListener('click', function (event) {

        const link = event.target.closest(
            '.serah-terima-pagination a[href]'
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

        // Jika pencarian masih menunggu debounce,
        // prioritaskan pencarian terbaru.

        if (debounceTimer !== null || abortController) {

            muatDashboard(buatUrlFilter());

            return;

        }

        muatDashboard(
            new URL(link.href)
        );

    });

}


/* =========================================
   INISIALISASI DASHBOARD
========================================= */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initSerahTerimaDashboard
    );

} else {

    initSerahTerimaDashboard();

}

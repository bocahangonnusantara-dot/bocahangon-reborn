
/* =========================================
   DASHBOARD KWITANSI
   LIVE SEARCH DAN FILTER OTOMATIS
========================================= */

function initKwitansiDashboard() {

    // =========================================
    // 01. ELEMEN DASHBOARD
    // =========================================

    const form =
        document.getElementById('kwitansiFilterForm');

    const inputCari =
        document.getElementById('kwitansiSearchInput');

    const filterBulan =
        document.getElementById('kwitansiFilterBulan');

    const filterTahun =
        document.getElementById('kwitansiFilterTahun');
        const filterMetode =
    document.getElementById('kwitansiFilterMetode');

    const hasil =
        document.getElementById('kwitansiDashboardResults');

    const tabs =
        document.getElementById('kwitansiDashboardTabs');

    const tombolTerapkan =
        document.getElementById('kwitansiBtnTerapkan');

    const tombolReset =
        document.getElementById('kwitansiBtnReset');


    // Pastikan hanya berjalan di Dashboard Kwitansi

    if (
        !form ||
        !inputCari ||
        !filterBulan ||
        !filterTahun ||
        !hasil ||
        !tabs ||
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

    tombolTerapkan.classList.add('kwitansi-hidden');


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

        requestId++;

        if (abortController) {

            abortController.abort();

            abortController = null;

        }

        hasil.classList.remove('kwitansi-loading');

        hasil.removeAttribute('aria-busy');

    }


    // =========================================
    // 06. MEMUAT DATA DASHBOARD
    // =========================================

    async function muatDashboard(url) {

        batalkanRequest();

        const currentRequestId = requestId;

        abortController = new AbortController();

        hasil.classList.add('kwitansi-loading');

        hasil.setAttribute('aria-busy', 'true');

        tombolTerapkan.classList.add('kwitansi-hidden');


        try {

            const response = await fetch(url, {

                method: 'GET',

                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },

                signal: abortController.signal

            });


            if (!response.ok) {

                throw new Error(
                    'Gagal memuat data Kwitansi.'
                );

            }


            const html = await response.text();

            const parser = new DOMParser();

            const documentBaru = parser.parseFromString(
                html,
                'text/html'
            );


            const hasilBaru =
                documentBaru.getElementById(
                    'kwitansiDashboardResults'
                );

            const tabsBaru =
                documentBaru.getElementById(
                    'kwitansiDashboardTabs'
                );


            if (!hasilBaru || !tabsBaru) {

                throw new Error(
                    'Struktur Dashboard Kwitansi tidak ditemukan.'
                );

            }


            // Abaikan response yang sudah tidak berlaku

            if (currentRequestId !== requestId) {

                return;

            }


            // Perbarui tabel dan tab tanpa reload

            hasil.innerHTML = hasilBaru.innerHTML;

            tabs.innerHTML = tabsBaru.innerHTML;


            // Perbarui alamat browser

            window.history.replaceState(
                {},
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
                'Dashboard Kwitansi:',
                error
            );


            // Tampilkan kembali tombol manual
            // apabila AJAX mengalami gangguan

            tombolTerapkan.classList.remove(
                'kwitansi-hidden'
            );


        } finally {

            if (currentRequestId === requestId) {

                hasil.classList.remove(
                    'kwitansi-loading'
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
// 09A. FILTER METODE PEMBAYARAN OTOMATIS
// =========================================

if (filterMetode) {

    filterMetode.addEventListener('change', function () {

        muatDashboard(buatUrlFilter());

    });

}
    // =========================================
    // 10. SUBMIT FORM
    // =========================================

    form.addEventListener('submit', function (event) {

        // Jika tombol manual tampil karena AJAX gagal,
        // gunakan submit GET biasa sebagai cadangan.

        if (
            !tombolTerapkan.classList.contains(
                'kwitansi-hidden'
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

    // Gunakan URL reset yang sudah disediakan Blade.
    // Controller menentukan filter default sesuai mode.
    // Invoice ID tetap dipertahankan pada riwayat
    // pembayaran khusus Invoice.

    batalkanRequest();

});

    // =========================================
    // 12. PAGINATION AJAX
    // =========================================

    hasil.addEventListener('click', function (event) {

        const link = event.target.closest(
            '.kwitansi-pagination a[href]'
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

        muatDashboard(
            new URL(link.href)
        );

    });


    // =========================================
// 13. PERPINDAHAN TAB
// =========================================

tabs.addEventListener('click', function (event) {

    const link = event.target.closest('a[href]');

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

    const url = new URL(link.href);

    const tabAktif =
        form.querySelector('input[name="tab"]').value;

    const tabTujuan =
        url.searchParams.get('tab') || 'invoice';


    // =========================================
    // MASUK KE RIWAYAT PEMBAYARAN
    // =========================================

    if (tabTujuan === 'riwayat') {

        url.searchParams.set('bulan', 'semua');

        url.searchParams.set('tahun', 'semua');

        url.searchParams.set('metode', 'semua');

    }


    // =========================================
    // KELUAR DARI RIWAYAT PEMBAYARAN
    // =========================================

    else if (tabAktif === 'riwayat') {

        url.searchParams.delete('bulan');

        url.searchParams.delete('tahun');

        url.searchParams.delete('metode');

    }


    // =========================================
    // PERPINDAHAN INVOICE DAN KWITANSI
    // =========================================

    else {

        url.searchParams.set(
            'bulan',
            filterBulan.value
        );

        url.searchParams.set(
            'tahun',
            filterTahun.value
        );

        url.searchParams.delete('metode');

    }


    // =========================================
    // BERSIHKAN PARAMETER SEBELUM PINDAH TAB
    // =========================================

    url.searchParams.delete('invoice_id');

    url.searchParams.delete('cari');

    url.searchParams.delete('page');


    event.preventDefault();

    batalkanRequest();

    window.location.href = url.toString();

});

}


/* =========================================
   INISIALISASI DASHBOARD
========================================= */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initKwitansiDashboard
    );

} else {

    initKwitansiDashboard();

}


/* =========================================
   DASHBOARD PEMBUKUAN
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const dashboard =
        document.getElementById('pembukuanDashboard');

    if (!dashboard) {
        return;
    }

    const filterBulan =
        document.getElementById('pembukuanBulan');

    const filterTahun =
        document.getElementById('pembukuanTahun');

    const periodeLabel =
        document.getElementById('pembukuanPeriodeLabel');

    const tombolReset =
        document.getElementById('pembukuanResetPeriode');

    if (
        !filterBulan ||
        !filterTahun ||
        !periodeLabel ||
        !tombolReset
    ) {
        return;
    }


    /* =========================================
       PERIODE AWAL
    ========================================= */

    const bulanAwal = dashboard.dataset.bulanAktif;

    const tahunAwal = dashboard.dataset.tahunAktif;


    /* =========================================
       DAFTAR BULAN
    ========================================= */

    const daftarBulan = [
        '',
        'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];


    /* =========================================
       PERBARUI PERIODE
    ========================================= */

    function perbaruiPeriode() {

        const bulan = Number(filterBulan.value);

        const tahun = filterTahun.value;

        if (!daftarBulan[bulan] || !tahun) {
            return;
        }

        periodeLabel.textContent =
            `${daftarBulan[bulan]} ${tahun}`;

    }


    /* =========================================
       FILTER BULAN DAN TAHUN
    ========================================= */

    filterBulan.addEventListener(
        'change',
        perbaruiPeriode
    );

    filterTahun.addEventListener(
        'change',
        perbaruiPeriode
    );


    /* =========================================
       RESET PERIODE
    ========================================= */

    tombolReset.addEventListener('click', function () {

        filterBulan.value = bulanAwal;

        filterTahun.value = tahunAwal;

        perbaruiPeriode();

    });


    /* =========================================
       INISIALISASI DASHBOARD
    ========================================= */

    perbaruiPeriode();

});

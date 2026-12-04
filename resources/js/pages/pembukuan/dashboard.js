document.addEventListener('DOMContentLoaded', function () {
    const dashboard = document.getElementById('pembukuanDashboard');
    if (!dashboard) return;
    const bulan = document.getElementById('pembukuanBulan');
    const tahun = document.getElementById('pembukuanTahun');
    const reset = document.getElementById('pembukuanResetPeriode');
    if (!bulan || !tahun || !reset) return;
    function pilihPeriode() {
        const url = new URL(window.location.href);
        url.searchParams.set('bulan', bulan.value);
        url.searchParams.set('tahun', tahun.value);
        window.location.assign(url.href);
    }
    bulan.addEventListener('change', pilihPeriode);
    tahun.addEventListener('change', pilihPeriode);
    reset.addEventListener('click', function () {
        const url = new URL(window.location.href);
        url.searchParams.delete('bulan');
        url.searchParams.delete('tahun');
        window.location.assign(url.href);
    });
});

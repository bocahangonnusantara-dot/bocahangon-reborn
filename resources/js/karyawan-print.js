
document.addEventListener('DOMContentLoaded', function () {
    const tombolCetak = document.getElementById('print-profile-button');

    if (tombolCetak) {
        tombolCetak.addEventListener('click', function () {
            window.print();
        });
    }
});

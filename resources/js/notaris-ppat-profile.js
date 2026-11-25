
document.addEventListener('DOMContentLoaded', () => {
    const printButton = document.getElementById(
        'print-profile-button'
    );

    if (printButton) {
        printButton.addEventListener('click', () => {
            window.print();
        });
    }
});

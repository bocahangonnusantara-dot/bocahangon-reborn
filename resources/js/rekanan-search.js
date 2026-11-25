
document.addEventListener('DOMContentLoaded', () => {

    /* ==========================================
       01. PENCARIAN REKANAN NOTARIS & PPAT
    ========================================== */

    const search = document.getElementById('searchRekanan');
    const table = document.getElementById('tabelRekanan');

    if (search && table) {

        const rows = Array.from(
            table.querySelectorAll('tbody tr')
        ).filter(row => row.cells.length === 6);

        search.addEventListener('input', () => {

            const keyword = search.value
                .trim()
                .toLocaleLowerCase('id-ID');

            rows.forEach(row => {

                const nama = row.cells[1].textContent
                    .toLocaleLowerCase('id-ID');

                const wilayah = row.cells[2].textContent
                    .toLocaleLowerCase('id-ID');

                const cocok =
                    nama.includes(keyword) ||
                    wilayah.includes(keyword);

                row.style.display = cocok ? '' : 'none';

            });

        });

    }


    /* ==========================================
       02. PENCARIAN REKANAN BANK
           / LEMBAGA KEUANGAN
    ========================================== */

    const searchBank = document.getElementById(
        'searchRekananBank'
    );

    const tableBank = document.getElementById(
        'tabelRekananBank'
    );

    if (searchBank && tableBank) {

        const rowsBank = Array.from(
            tableBank.querySelectorAll(
                'tbody tr.rekanan-bank-row'
            )
        );

        searchBank.addEventListener('input', () => {

            const keyword = searchBank.value
                .trim()
                .toLocaleLowerCase('id-ID');

            rowsBank.forEach(row => {

                const jenis = row.cells[1].textContent
                    .toLocaleLowerCase('id-ID');

                const nama = row.cells[2].textContent
                    .toLocaleLowerCase('id-ID');

                const alamat = row.cells[3].textContent
                    .toLocaleLowerCase('id-ID');

                const wilayah = row.cells[4].textContent
                    .toLocaleLowerCase('id-ID');

                const cocok =
                    jenis.includes(keyword) ||
                    nama.includes(keyword) ||
                    alamat.includes(keyword) ||
                    wilayah.includes(keyword);

                row.style.display = cocok ? '' : 'none';

            });

        });

    }

});

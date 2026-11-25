
/* =========================================
   ESTIMASI BIAYA - POIN 6
   RINGKASAN ESTIMASI
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const el = id => document.getElementById(id);

    let daftarBiaya = [];
    let daftarPajak = [];

    function rupiah(nilai) {
        return 'Rp ' + Number(nilai || 0)
            .toLocaleString('id-ID', {
                maximumFractionDigits: 0
            });
    }

    function angka(nilai) {
        if (typeof nilai === 'number') {
            return Number.isFinite(nilai) ? nilai : 0;
        }

        const teks = String(nilai || '')
            .replace(/[^\d,-]/g, '')
            .replace(/\./g, '')
            .replace(',', '.');

        return Number(teks) || 0;
    }

    // Sesuaikan dengan ID pada Blade Poin 6.
    const tabel = el('estimasiRingkasanRincian');
    const subtotalLayanan = el('estimasiRingkasanLayanan');
    const subtotalPPH = el('estimasiRingkasanPPH');
    const subtotalBPHTB = el('estimasiRingkasanBPHTB');
    const totalEstimasi = el('estimasiRingkasanGrandTotal');

    if (!tabel || !subtotalLayanan ||
        !subtotalPPH || !subtotalBPHTB ||
        !totalEstimasi) {

        console.warn(
            'Elemen Ringkasan Estimasi belum lengkap.'
        );
        return;
    }

    function tampilkanRingkasan() {

        const tbody = tabel.tagName === 'TBODY'
            ? tabel
            : tabel.querySelector('tbody');

        if (!tbody) return;

        tbody.replaceChildren();

        let nomor = 1;
        let jumlahLayanan = 0;
        let jumlahPPH = 0;
        let jumlahBPHTB = 0;

        function tambahBaris(uraian, jenis, jumlah) {

            const tr = document.createElement('tr');

            const data = [
                nomor++,
                uraian,
                jenis,
                rupiah(jumlah)
            ];

            data.forEach((nilai, index) => {
                const td = document.createElement('td');
                td.textContent = nilai;

                if (index === 3) {
                    td.style.textAlign = 'right';
                }

                tr.appendChild(td);
            });

            tbody.appendChild(tr);
        }

        daftarBiaya.forEach(item => {
            const jumlah = angka(
                item.jumlah ?? item.biaya ?? 0
            );

            jumlahLayanan += jumlah;

            tambahBaris(
                item.uraian || 'Layanan',
                'Layanan',
                jumlah
            );
        });

        daftarPajak.forEach(item => {
            const jenis = String(item.jenis || '')
                .toLowerCase();

            const jumlah = angka(item.jumlah);

            if (jenis === 'pph') {
                jumlahPPH += jumlah;
            } else if (jenis === 'bphtb') {
                jumlahBPHTB += jumlah;
            } else {
                return;
            }

            tambahBaris(
                (jenis === 'pph' ? 'PPh' : 'BPHTB') +
                ' - ' + (item.namaObjek || 'Objek'),
                jenis.toUpperCase(),
                jumlah
            );
        });

        if (nomor === 1) {
            const tr = document.createElement('tr');
            const td = document.createElement('td');

            td.colSpan = 4;
            td.textContent = 'Belum ada rincian biaya.';
            td.style.textAlign = 'center';

            tr.appendChild(td);
            tbody.appendChild(tr);
        }

        subtotalLayanan.textContent = rupiah(jumlahLayanan);
        subtotalPPH.textContent = rupiah(jumlahPPH);
        subtotalBPHTB.textContent = rupiah(jumlahBPHTB);

        totalEstimasi.textContent = rupiah(
            jumlahLayanan + jumlahPPH + jumlahBPHTB
        );
    }

    document.addEventListener(
        'estimasi:biaya-berubah',
        function (event) {
            daftarBiaya = event.detail?.biaya || [];
            tampilkanRingkasan();
        }
    );

    document.addEventListener(
        'estimasi:pajak-berubah',
        function (event) {
            daftarPajak = event.detail?.pajak || [];
            tampilkanRingkasan();
        }
    );

    tampilkanRingkasan();

});

/* ESTIMASI BIAYA / BUAT ORDER - POIN 6 */
document.addEventListener('DOMContentLoaded', function () {
    const el = id => document.getElementById(id);
    const modeOrder = Boolean(el('formBuatOrder'));
    let daftarBiaya = [], daftarPajak = [], daftarObjek = [];
    function rupiah(nilai) {
        return (modeOrder ? '' : 'Rp ') + Number(nilai || 0).toLocaleString('id-ID', {maximumFractionDigits: 0});
    }
    function angka(nilai) {
        if (typeof nilai === 'number') return Number.isFinite(nilai) ? nilai : 0;
        return Number(String(nilai || '').replace(/[^\d,-]/g, '').replace(/\./g, '').replace(',', '.')) || 0;
    }
    const tabel = el('estimasiRingkasanRincian');
    const subtotalLayanan = el('estimasiRingkasanLayanan');
    const subtotalPPH = el('estimasiRingkasanPPH');
    const subtotalBPHTB = el('estimasiRingkasanBPHTB');
    const totalEstimasi = el('estimasiRingkasanGrandTotal');
    if (!tabel || !subtotalLayanan || !subtotalPPH || !subtotalBPHTB || !totalEstimasi) return;
    if (modeOrder) {
        const labelRingkasan = new Set([
            'Subtotal Semua Layanan', 'Subtotal PPh',
            'Subtotal BPHTB', 'Total Biaya Order'
        ]);
        const form = el('formBuatOrder');
        const walker = document.createTreeWalker(form, NodeFilter.SHOW_TEXT);
        while (walker.nextNode()) {
            const node = walker.currentNode;
            const label = node.nodeValue.trim();
            if (labelRingkasan.has(label)) {
                node.nodeValue = node.nodeValue.replace(label, label + ' (Rp)');
            }
        }
    }
    function huruf(index) {
        let hasil = '';
        for (let n = index + 1; n > 0; n = Math.floor((n - 1) / 26)) hasil = String.fromCharCode(65 + (n - 1) % 26) + hasil;
        return hasil;
    }
    function tampilkanRingkasan() {
        const tbody = tabel.tagName === 'TBODY' ? tabel : tabel.querySelector('tbody');
        if (!tbody) return;
        tbody.replaceChildren();
        let nomor = 1, jumlahLayanan = 0, jumlahPPH = 0, jumlahBPHTB = 0;
        const baris = [];
        function tambahBaris(uraian, jenis, jumlah) {
            const tr = document.createElement('tr');
            [nomor++, uraian, jenis, rupiah(jumlah)].forEach((nilai, index) => {
                const td = document.createElement('td');
                td.textContent = nilai;
                if (index === 3) td.style.textAlign = 'right';
                tr.appendChild(td);
            });
            tbody.appendChild(tr);
        }
        function tambahKelompok(judul, jumlah = null) {
            const tr = document.createElement('tr');
            const td = document.createElement('td');
            td.colSpan = jumlah === null ? 4 : 3;
            td.textContent = judul;
            td.style.setProperty('text-align', 'left', 'important');
            td.style.fontWeight = 'bold';
            tr.appendChild(td);
            if (jumlah !== null) {
                const nilai = document.createElement('td');
                nilai.textContent = rupiah(jumlah);
                nilai.style.textAlign = 'right';
                nilai.style.fontWeight = 'bold';
                tr.appendChild(nilai);
            }
            tr.style.fontWeight = 'bold';
            tr.style.backgroundColor = '#e9eef5';
            tbody.appendChild(tr);
        }
        daftarBiaya.forEach(item => {
            const jumlah = angka(item.jumlah ?? item.biaya ?? 0);
            jumlahLayanan += jumlah;
            baris.push({id: String(item.objekId ?? ''), uraian: item.uraian || 'Layanan', jenis: 'Layanan', jumlah});
        });
        daftarPajak.forEach(item => {
            const jenis = String(item.jenis || '').toLowerCase();
            const jumlah = angka(item.jumlah);
            if (jenis === 'pph') jumlahPPH += jumlah;
            else if (jenis === 'bphtb') jumlahBPHTB += jumlah;
            else return;
            const label = jenis === 'pph' ? 'PPh' : 'BPHTB';
            baris.push({id: String(item.objekId ?? ''), uraian: label + ' - ' + (item.namaObjek || 'Objek'), label, jenis: jenis.toUpperCase(), jumlah});
        });
        const kelompok = daftarObjek.map((objek, i) => ({id: String(objek.id), judul: huruf(i) + '. ' + objek.alasHak + ' No. ' + objek.nomor, huruf: huruf(i), rincian: []}));
        const umum = [], tidakDikenal = [];
        if (modeOrder && kelompok.length > 1) {
            const peta = new Map(kelompok.map(k => [k.id, k]));
            baris.forEach(item => {
                if (!item.id) umum.push(item);
                else if (peta.has(item.id)) peta.get(item.id).rincian.push(item);
                else tidakDikenal.push(item);
            });
            function tampilKelompok(judul, subtotal, rincian) {
                if (!rincian.length) return;
                tambahKelompok(judul);
                rincian.forEach(r => tambahBaris(r.label || r.uraian, r.jenis, r.jumlah));
                tambahKelompok(subtotal, rincian.reduce((sum, r) => sum + r.jumlah, 0));
            }
            kelompok.forEach(k => tampilKelompok(k.judul, 'Subtotal Objek ' + k.huruf, k.rincian));
            tampilKelompok('Pekerjaan Umum', 'Subtotal Pekerjaan Umum', umum);
            tampilKelompok('Objek Tidak Ditemukan - Periksa Rincian', 'Subtotal Rincian Belum Terhubung', tidakDikenal);
        } else {
            baris.forEach(r => tambahBaris(r.uraian, r.jenis, r.jumlah));
        }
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
        totalEstimasi.textContent = rupiah(jumlahLayanan + jumlahPPH + jumlahBPHTB);
    }
    document.addEventListener('estimasi:biaya-berubah', event => {
        daftarBiaya = event.detail?.biaya || [];
        tampilkanRingkasan();
    });
    document.addEventListener('estimasi:pajak-berubah', event => {
        daftarPajak = event.detail?.pajak || [];
        tampilkanRingkasan();
    });
    if (modeOrder) document.addEventListener('estimasi:objek-berubah', event => {
        daftarObjek = event.detail?.objek || [];
        tampilkanRingkasan();
    });
    tampilkanRingkasan();
});

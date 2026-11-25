
document.addEventListener('DOMContentLoaded', function () {

    const utama = document.getElementById('estimasi_layanan_utama');
    const kategoriContainer = document.getElementById('estimasiKategoriDinamis');
    const jenis = document.getElementById('estimasi_jenis_layanan');
    const tombol = document.getElementById('estimasiTambahLayanan');
    const tabel = document.getElementById('estimasiDaftarLayanan');

    const kategoriJson = document.getElementById('estimasiDataKategori');
    const layananJson = document.getElementById('estimasiDataLayanan');

    if (!utama || !kategoriContainer || !jenis ||
        !tombol || !tabel || !kategoriJson || !layananJson) return;

    const kategori = JSON.parse(kategoriJson.textContent);
    const layanan = JSON.parse(layananJson.textContent);

    const daftarTerpilih = [];

    let kategoriAktif = null;

    function buatOption(select, value, label) {
        const option = document.createElement('option');
        option.value = value;
        option.textContent = label;
        select.appendChild(option);
    }

    function anakKategori(parentId) {
        return kategori.filter(item =>
            String(item.parent_id) === String(parentId) &&
            item.aktif != 0
        );
    }

    function layananKategori(kategoriId) {
        return layanan.filter(item =>
            String(item.kategori_layanan_id) === String(kategoriId) &&
            item.aktif != 0
        );
    }

    function resetJenis() {
        jenis.innerHTML = '';
        buatOption(jenis, '', '-- Pilih Jenis Layanan --');
        jenis.disabled = true;
        tombol.disabled = true;
    }

    function tampilkanJenis(kategoriId) {
        resetJenis();

        const daftar = layananKategori(kategoriId);

        daftar.forEach(item => {
            buatOption(jenis, item.id, item.nama);
        });

        jenis.disabled = daftar.length === 0;
    }

    function tampilkanKategori(parentId, tingkat = 1) {
        const anak = anakKategori(parentId);

        if (anak.length === 0) {
            kategoriAktif = parentId;
            tampilkanJenis(parentId);
            return;
        }

        const group = document.createElement('div');
        group.className = 'estimasi-form-group';

        const label = document.createElement('label');
        label.textContent = tingkat === 1
            ? 'Kategori / Subkategori'
            : 'Subkategori Tingkat ' + tingkat;

        const select = document.createElement('select');

        const selectId = 'estimasi_kategori_tingkat_' + tingkat;
        select.id = selectId;
        label.htmlFor = selectId;

        buatOption(select, '', '-- Pilih Kategori --');

        anak.forEach(item => {
            buatOption(select, item.id, item.nama);
        });

        group.appendChild(label);
        group.appendChild(select);
        kategoriContainer.appendChild(group);

        select.addEventListener('change', function () {

            while (group.nextElementSibling) {
                group.nextElementSibling.remove();
            }

            resetJenis();
            kategoriAktif = null;

            if (!this.value) return;

            tampilkanKategori(this.value, tingkat + 1);
        });
    }

    utama.addEventListener('change', function () {

        kategoriContainer.innerHTML = '';
        kategoriAktif = null;
        resetJenis();

        if (!this.value) return;

        tampilkanKategori(this.value);
    });

    jenis.addEventListener('change', function () {
        tombol.disabled = !this.value;
    });

    tombol.addEventListener('click', function () {

        const layananId = jenis.value;
        const item = layanan.find(x =>
            String(x.id) === String(layananId)
        );

        if (!item || !kategoriAktif) return;

        if (daftarTerpilih.some(x => String(x.id) === String(item.id))) {
            alert('Layanan ini sudah ditambahkan.');
            return;
        }

        const utamaNama = utama.options[utama.selectedIndex].text;

        const jalur = [...kategoriContainer.querySelectorAll('select')]
            .map(select => select.options[select.selectedIndex]?.text)
            .filter(Boolean);

        daftarTerpilih.push({
            id: item.id,
            utama: utamaNama,
            uraian: [...jalur, item.nama].join(' / ')
        });

        renderTabel();
    });

    function renderTabel() {

        tabel.innerHTML = '';

        if (daftarTerpilih.length === 0) {
            const tr = document.createElement('tr');
            const td = document.createElement('td');
            td.colSpan = 4;
            td.className = 'text-center';
            td.textContent = 'Belum ada layanan dipilih.';
            tr.appendChild(td);
                        tabel.appendChild(tr);

            document.dispatchEvent(
                new CustomEvent('estimasi:layanan-berubah', {
                    detail: {
                        layanan: []
                    }
                })
            );

            return;
        }

        daftarTerpilih.forEach((item, index) => {

            const tr = document.createElement('tr');

            const nomor = document.createElement('td');
            nomor.textContent = index + 1;

            const utamaCell = document.createElement('td');
            utamaCell.textContent = item.utama;

            const uraian = document.createElement('td');
            uraian.textContent = item.uraian;

            const aksi = document.createElement('td');
            const hapus = document.createElement('button');

            hapus.type = 'button';
            hapus.textContent = 'Hapus';
            hapus.className = 'estimasi-hapus-layanan';

            hapus.addEventListener('click', function () {
                daftarTerpilih.splice(index, 1);
                renderTabel();
            });

            aksi.appendChild(hapus);

            [nomor, utamaCell, uraian, aksi].forEach(cell => {
                tr.appendChild(cell);
            });

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'layanan_ids[]';
            hidden.value = item.id;

                        uraian.appendChild(hidden);
            tabel.appendChild(tr);
        });

        document.dispatchEvent(
            new CustomEvent('estimasi:layanan-berubah', {
                detail: {
                    layanan: [...daftarTerpilih]
                }
            })
        );
    }

    /* =========================================
       PEMULIHAN LAYANAN UNTUK MODE EDIT
    ========================================= */

    document.addEventListener(
        'estimasi:muat-layanan',
        function (event) {

            const dataLayanan = event.detail?.layanan;

            if (!Array.isArray(dataLayanan)) {
                return;
            }

            // Kosongkan data sebelumnya tanpa
            // mengganti referensi array.
            daftarTerpilih.length = 0;

            dataLayanan.forEach(function (item) {

                if (!item || !item.id) {
                    return;
                }

                daftarTerpilih.push({
                    id: item.id,
                    utama: item.utama || '',
                    uraian: item.uraian || ''
                });

            });

            // Tampilkan layanan yang dipulihkan.
            // Event layanan-berubah juga dikirim
            // agar modul lain menerima data terbaru.
            renderTabel();

        }
    );

});


<div id="sertifikat-kegiatan" class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <div>
            <label for="kegiatan_nama" class="block mb-2 font-semibold">
                Nama Kegiatan
            </label>
            <input type="text" id="kegiatan_nama"
                class="w-full rounded-lg border p-3"
                placeholder="Masukkan nama kegiatan">
        </div>

        <div>
            <label for="kegiatan_tanggal" class="block mb-2 font-semibold">
                Tanggal Kegiatan
            </label>
            <input type="date" id="kegiatan_tanggal"
                class="w-full rounded-lg border p-3">
        </div>

        <div>
            <label for="kegiatan_penyelenggara" class="block mb-2 font-semibold">
                Penyelenggara
            </label>
            <input type="text" id="kegiatan_penyelenggara"
                class="w-full rounded-lg border p-3">
        </div>

        <div>
            <label for="kegiatan_lokasi" class="block mb-2 font-semibold">
                Lokasi Kegiatan
            </label>
            <input type="text" id="kegiatan_lokasi"
                placeholder="Contoh: Hotel, Gedung, Aula"
                class="w-full rounded-lg border p-3">
        </div>

        
<!-- PROVINSI LOKASI KEGIATAN -->
<div>
    <label for="kegiatan_province"
           class="block mb-2 font-semibold">
        Provinsi Lokasi Kegiatan
    </label>

    <select id="kegiatan_province"
            name="kegiatan_province_id"
            class="w-full rounded-lg border p-3">

        <option value="">Pilih Provinsi</option>
    </select>
</div>

<!-- KABUPATEN/KOTA LOKASI KEGIATAN -->
<div>
    <label for="kegiatan_regency"
           class="block mb-2 font-semibold">
        Kabupaten/Kota Lokasi Kegiatan
    </label>

    <select id="kegiatan_regency"
            name="kegiatan_regency_id"
            class="w-full rounded-lg border p-3"
            disabled>

        <option value="">Pilih Kabupaten/Kota</option>
    </select>
</div>


        <div>
            <label for="kegiatan_jenis" class="block mb-2 font-semibold">
                Jenis Kegiatan
            </label>
            <select id="kegiatan_jenis"
                class="w-full rounded-lg border p-3">
                <option value="">Pilih Jenis Kegiatan</option>
                <option value="seminar">Seminar / Webinar</option>
                <option value="pelatihan">Pelatihan</option>
                <option value="workshop">Workshop</option>
                <option value="sosialisasi">Sosialisasi</option>
                <option value="lainnya">Lainnya</option>
            </select>
        </div>

        <div>
            <label for="kegiatan_poin_notaris"
                class="block mb-2 font-semibold">
                Poin Notaris
            </label>
            <input type="number" id="kegiatan_poin_notaris"
                min="0" step="0.01" value="0"
                class="w-full rounded-lg border p-3">
        </div>

        <div>
            <label for="kegiatan_poin_ppat"
                class="block mb-2 font-semibold">
                Poin PPAT
            </label>
            <input type="number" id="kegiatan_poin_ppat"
                min="0" step="0.01" value="0"
                class="w-full rounded-lg border p-3">
        </div>

        <div class="md:col-span-2">
            <label for="kegiatan_file"
                class="block mb-2 font-semibold">
                Upload Sertifikat
            </label>
            <input type="file" id="kegiatan_file"
                accept=".pdf,.jpg,.jpeg,.png"
                class="w-full rounded-lg border p-3">
            <p class="mt-1 text-sm text-slate-500">
                Format: PDF, JPG, PNG.
            </p>
        </div>

    </div>

    <div class="flex flex-wrap gap-3">
        <button type="button" id="tambah-kegiatan"
            class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">
            + Tambah ke Tabel
        </button>

        <button type="button" id="batal-edit-kegiatan"
            class="hidden rounded-lg border px-5 py-3">
            Batal Edit
        </button>
    </div>

    <div class="overflow-x-auto rounded-lg border">
        <table class="w-full min-w-[1100px] border-collapse text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th rowspan="2" class="border p-3">No</th>
                    <th rowspan="2" class="border p-3">Nama Kegiatan</th>
                    <th rowspan="2" class="border p-3">Tanggal</th>
                    <th rowspan="2" class="border p-3">Penyelenggara</th>
                    <th rowspan="2" class="border p-3">Lokasi</th>
                    <th rowspan="2" class="border p-3">Kabupaten/Kota</th>
                    <th colspan="2" class="border p-3">Poin</th>
                    <th rowspan="2" class="border p-3">Aksi</th>
                </tr>
                <tr>
                    <th class="border p-3">Notaris</th>
                    <th class="border p-3">PPAT</th>
                </tr>
            </thead>

            <tbody id="tabel-poin-kegiatan"></tbody>
                <tfoot class="bg-slate-100 font-bold">
                <tr>
                    <td colspan="6"
                        class="border p-3 text-right">
                        Total Poin
                    </td>

        <td id="total-poin-notaris"
            class="border p-3 text-center">
            0
        </td>

        <td id="total-poin-ppat"
            class="border p-3 text-center">
            0
        </td>

        <td class="border p-3"></td>
    </tr>
</tfoot>

        </table>
    </div>

<!-- TOMBOL SIMPAN SERTIFIKAT KEGIATAN -->
<div class="mt-6 flex items-center justify-end gap-3 border-t pt-4">

    <span
        id="status-simpan-kegiatan"
        class="text-sm text-slate-500">
    </span>

    

</div>

</div>

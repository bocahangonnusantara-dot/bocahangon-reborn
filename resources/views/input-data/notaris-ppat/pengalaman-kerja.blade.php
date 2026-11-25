
<div id="pengalaman-kerja" class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <!-- JENIS PENGALAMAN -->
        <div>
            <label for="pengalaman_jenis"
                   class="block mb-2 font-semibold">
                Jenis Pengalaman Kerja
            </label>

            <select id="pengalaman_jenis"
                    class="w-full rounded-lg border p-3">
                <option value="">Pilih Jenis Pengalaman</option>
                <option value="Kantor Notaris">Kantor Notaris</option>
                <option value="Kantor PPAT">Kantor PPAT</option>
                <option value="Kantor Hukum/Advokat">Kantor Hukum/Advokat</option>
                <option value="Instansi Pemerintah">Instansi Pemerintah</option>
                <option value="Perbankan/Lembaga Keuangan">Perbankan/Lembaga Keuangan</option>
                <option value="Perusahaan Swasta">Perusahaan Swasta</option>
                <option value="Akademisi">Akademisi</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>

        <!-- NAMA INSTANSI -->
        <div>
            <label for="pengalaman_instansi"
                   class="block mb-2 font-semibold">
                Nama Kantor/Instansi/Perusahaan
            </label>

            <input type="text"
                   id="pengalaman_instansi"
                   placeholder="Masukkan nama instansi"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- JABATAN -->
        <div>
            <label for="pengalaman_jabatan"
                   class="block mb-2 font-semibold">
                Jabatan/Posisi
            </label>

            <input type="text"
                   id="pengalaman_jabatan"
                   placeholder="Masukkan jabatan"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- TANGGAL MULAI -->
        <div>
            <label for="pengalaman_mulai"
                   class="block mb-2 font-semibold">
                Tanggal Mulai
            </label>

            <input type="date"
                   id="pengalaman_mulai"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- TANGGAL SELESAI -->
        <div>
            <label for="pengalaman_selesai"
                   class="block mb-2 font-semibold">
                Tanggal Selesai
            </label>

            <input type="date"
                   id="pengalaman_selesai"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- MASIH BEKERJA -->
        <div class="flex items-center gap-3 md:pt-8">
            <input type="checkbox"
                   id="pengalaman_aktif"
                   class="h-5 w-5">

            <label for="pengalaman_aktif"
                   class="font-semibold">
                Masih Bekerja / Menjabat
            </label>
        </div>

        <!-- PROVINSI -->
        <div>
            <label for="pengalaman_province"
                   class="block mb-2 font-semibold">
                Provinsi
            </label>

            <select id="pengalaman_province"
                    class="w-full rounded-lg border p-3">
                <option value="">Pilih Provinsi</option>
            </select>
        </div>

        <!-- KABUPATEN/KOTA -->
        <div>
            <label for="pengalaman_regency"
                   class="block mb-2 font-semibold">
                Kabupaten/Kota
            </label>

            <select id="pengalaman_regency"
                    class="w-full rounded-lg border p-3"
                    disabled>
                <option value="">Pilih Kabupaten/Kota</option>
            </select>
        </div>

        <!-- URAIAN -->
        <div class="md:col-span-2">
            <label for="pengalaman_uraian"
                   class="block mb-2 font-semibold">
                Uraian Pekerjaan
            </label>

            <textarea id="pengalaman_uraian"
                      rows="3"
                      placeholder="Jelaskan tugas dan tanggung jawab"
                      class="w-full rounded-lg border p-3"></textarea>
        </div>

        <!-- UPLOAD -->
        <div class="md:col-span-2">
            <label for="pengalaman_file"
                   class="block mb-2 font-semibold">
                Upload Surat Pengalaman Kerja / SK
            </label>

            <input type="file"
                   id="pengalaman_file"
                   accept=".pdf,.jpg,.jpeg,.png"
                   class="w-full rounded-lg border p-3">

            <p class="mt-1 text-sm text-slate-500">
                Format: PDF, JPG, PNG.
            </p>
        </div>

    </div>

    <!-- TOMBOL -->
    <div class="flex flex-wrap gap-3">
        <button type="button"
                id="tambah-pengalaman"
                class="bg-indigo-600 text-white px-5 py-3 rounded-lg">
            + Tambah ke Tabel
        </button>

        <button type="button"
                id="batal-edit-pengalaman"
                class="hidden border px-5 py-3 rounded-lg">
            Batal Edit
        </button>
    </div>

    <!-- TABEL -->
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border p-3">No</th>
                    <th class="border p-3">Jenis Pengalaman</th>
                    <th class="border p-3">Kantor/Instansi</th>
                    <th class="border p-3">Jabatan</th>
                    <th class="border p-3">Tanggal Mulai</th>
                    <th class="border p-3">Tanggal Selesai</th>
                    <th class="border p-3">Kabupaten/Kota</th>
                    <th class="border p-3">Aksi</th>
                </tr>
            </thead>

            <tbody id="tabel-pengalaman-kerja"></tbody>
        </table>
    </div>

</div>

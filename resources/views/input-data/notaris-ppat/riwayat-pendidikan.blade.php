
<div id="riwayat-pendidikan" class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <div>
            <label class="block mb-2 font-semibold">
                Jenjang Pendidikan
            </label>
            <select id="pendidikan_jenjang"
                    class="w-full rounded-lg border p-3">
                <option value="">Pilih Jenjang</option>
                <option>SD</option>
                <option>SMP</option>
                <option>SMA/SMK</option>
                <option>Diploma</option>
                <option>S1</option>
                <option>S2</option>
                <option>S3</option>
                <option>Profesi</option>
            </select>
        </div>

        <div>
            <label class="block mb-2 font-semibold">
                Nama Sekolah/Perguruan Tinggi
            </label>
            <input type="text" id="pendidikan_institusi"
                   class="w-full rounded-lg border p-3">
        </div>

        <div>
            <label class="block mb-2 font-semibold">
                Fakultas
            </label>
            <input type="text" id="pendidikan_fakultas"
                   class="w-full rounded-lg border p-3">
        </div>

        <div>
            <label class="block mb-2 font-semibold">
                Program Studi/Jurusan
            </label>
            <input type="text" id="pendidikan_jurusan"
                   class="w-full rounded-lg border p-3">
        </div>

        <div>
            <label class="block mb-2 font-semibold">
                Gelar Akademik
            </label>
            <input type="text" id="pendidikan_gelar"
                   placeholder="Contoh: S.H., M.Kn."
                   class="w-full rounded-lg border p-3">
        </div>

        <div>
            <label class="block mb-2 font-semibold">
                Tahun Masuk
            </label>
            <input type="number" id="pendidikan_masuk"
                   min="1900" max="2100"
                   class="w-full rounded-lg border p-3">
        </div>

        <div>
            <label class="block mb-2 font-semibold">
                Tahun Lulus
            </label>
            <input type="number" id="pendidikan_lulus"
                   min="1900" max="2100"
                   class="w-full rounded-lg border p-3">
        </div>

        <div>
            <label class="block mb-2 font-semibold">
                Nomor Ijazah
            </label>
            <input type="text" id="pendidikan_nomor_ijazah"
                   class="w-full rounded-lg border p-3">
        </div>

        <div>
            <label class="block mb-2 font-semibold">
                Tanggal Ijazah
            </label>
            <input type="date" id="pendidikan_tanggal_ijazah"
                   class="w-full rounded-lg border p-3">
        </div>

        <div>
            <label class="block mb-2 font-semibold">
                Provinsi
            </label>
            <select id="pendidikan_province"
                    class="w-full rounded-lg border p-3">
                <option value="">Pilih Provinsi</option>
            </select>
        </div>

        <div>
            <label class="block mb-2 font-semibold">
                Kabupaten/Kota
            </label>
            <select id="pendidikan_regency"
                    class="w-full rounded-lg border p-3"
                    disabled>
                <option value="">Pilih Kabupaten/Kota</option>
            </select>
        </div>

        <div>
            <label class="block mb-2 font-semibold">
                Upload Ijazah
            </label>
            <input type="file" id="pendidikan_file"
                   accept=".pdf,.jpg,.jpeg,.png"
                   class="w-full rounded-lg border p-3">
            <p class="mt-1 text-sm text-slate-500">
                Format: PDF, JPG, PNG.
            </p>
        </div>

    </div>

    <div class="flex flex-wrap gap-3">
        <button type="button" id="tambah-pendidikan"
                class="bg-indigo-600 text-white px-5 py-3 rounded-lg">
            + Tambah ke Tabel
        </button>

        <button type="button" id="batal-edit-pendidikan"
                class="hidden border px-5 py-3 rounded-lg">
            Batal Edit
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border p-3">No</th>
                    <th class="border p-3">Jenjang</th>
                    <th class="border p-3">Sekolah/Perguruan Tinggi</th>
                    <th class="border p-3">Jurusan</th>
                    <th class="border p-3">Gelar</th>
                    <th class="border p-3">Tahun Masuk</th>
                    <th class="border p-3">Tahun Lulus</th>
                    <th class="border p-3">Kabupaten/Kota</th>
                    <th class="border p-3">Aksi</th>
                </tr>
            </thead>
            <tbody id="tabel-riwayat-pendidikan"></tbody>
        </table>
    </div>

</div>

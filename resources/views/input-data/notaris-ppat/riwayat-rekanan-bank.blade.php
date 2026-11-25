
<div id="riwayat-rekanan-bank" class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <!-- JENIS LEMBAGA -->
        <div>
            <label for="rekanan_jenis"
                   class="block mb-2 font-semibold">
                Jenis Lembaga
            </label>
            <select id="rekanan_jenis"
                    class="w-full rounded-lg border p-3">
                <option value="">Pilih Jenis Lembaga</option>
                <option value="Bank Pemerintah">Bank Pemerintah</option>
                <option value="Bank Swasta">Bank Swasta</option>
                <option value="Bank Pembangunan Daerah">Bank Pembangunan Daerah</option>
                <option value="Bank Syariah">Bank Syariah</option>
                <option value="BPR/BPRS">BPR/BPRS</option>
                <option value="Perusahaan Pembiayaan">Perusahaan Pembiayaan</option>
                <option value="Lembaga Keuangan Lainnya">Lembaga Keuangan Lainnya</option>
            </select>
        </div>

        <!-- NAMA BANK -->
        <div>
            <label for="rekanan_nama"
                   class="block mb-2 font-semibold">
                Nama Bank/Lembaga Keuangan
            </label>
            <input type="text"
                   id="rekanan_nama"
                   placeholder="Contoh: Bank Mandiri"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- CABANG -->
        <div>
            <label for="rekanan_cabang"
                   class="block mb-2 font-semibold">
                Nama Kantor Cabang/Unit
            </label>
            <input type="text"
                   id="rekanan_cabang"
                   placeholder="Contoh: KCP Bogor"
                   class="w-full rounded-lg border p-3">
        </div>

        
        <!-- NOMOR PKS -->
        <div>
            <label for="rekanan_nomor_pks"
                   class="block mb-2 font-semibold">
                Nomor PKS/Surat Penunjukan
            </label>
            <input type="text"
                   id="rekanan_nomor_pks"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- STATUS -->
        <div>
            <label for="rekanan_status"
                   class="block mb-2 font-semibold">
                Status Kerja Sama
            </label>
            <select id="rekanan_status"
                    class="w-full rounded-lg border p-3">
                <option value="">Pilih Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Berakhir">Berakhir</option>
                <option value="Ditangguhkan">Ditangguhkan</option>
            </select>
        </div>

        <!-- TANGGAL MULAI -->
        <div>
            <label for="rekanan_mulai"
                   class="block mb-2 font-semibold">
                Tanggal Mulai Kerja Sama
            </label>
            <input type="date"
                   id="rekanan_mulai"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- TANGGAL BERAKHIR -->
        <div>
            <label for="rekanan_akhir"
                   class="block mb-2 font-semibold">
                Tanggal Berakhir Kerja Sama
            </label>
            <input type="date"
                   id="rekanan_akhir"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- PROVINSI -->
        <div>
            <label for="rekanan_province"
                   class="block mb-2 font-semibold">
                Provinsi
            </label>
            <select id="rekanan_province"
                    class="w-full rounded-lg border p-3">
                <option value="">Pilih Provinsi</option>
            </select>
        </div>

        <!-- KABUPATEN/KOTA -->
        <div>
            <label for="rekanan_regency"
                   class="block mb-2 font-semibold">
                Kabupaten/Kota
            </label>
            <select id="rekanan_regency"
                    class="w-full rounded-lg border p-3"
                    disabled>
                <option value="">Pilih Kabupaten/Kota</option>
            </select>
        </div>

        <!-- PIC -->
        <div>
            <label for="rekanan_pic"
                   class="block mb-2 font-semibold">
                Nama PIC/Penanggung Jawab
            </label>
            <input type="text"
                   id="rekanan_pic"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- TELEPON PIC -->
        <div>
            <label for="rekanan_telepon"
                   class="block mb-2 font-semibold">
                Nomor Telepon PIC
            </label>
            <input type="tel"
                   id="rekanan_telepon"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- KETERANGAN -->
        <div class="md:col-span-2">
            <label for="rekanan_keterangan"
                   class="block mb-2 font-semibold">
                Keterangan
            </label>
            <textarea id="rekanan_keterangan"
                      rows="3"
                      class="w-full rounded-lg border p-3"></textarea>
        </div>

        <!-- UPLOAD -->
        <div class="md:col-span-2">
            <label for="rekanan_file"
                   class="block mb-2 font-semibold">
                Upload PKS/Surat Penunjukan
            </label>
            <input type="file"
                   id="rekanan_file"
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
                id="tambah-rekanan"
                class="bg-indigo-600 text-white px-5 py-3 rounded-lg">
            + Tambah ke Tabel
        </button>

        <button type="button"
                id="batal-edit-rekanan"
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
                    <th class="border p-3">Nama Bank/Lembaga</th>
                    <th class="border p-3">Cabang</th>
                    <th class="border p-3">Mulai</th>
                    <th class="border p-3">Berakhir</th>
                    <th class="border p-3">Kabupaten/Kota</th>
                    <th class="border p-3">Status</th>
                    <th class="border p-3">Aksi</th>
                </tr>
            </thead>
            <tbody id="tabel-riwayat-rekanan"></tbody>
        </table>
    </div>

</div>

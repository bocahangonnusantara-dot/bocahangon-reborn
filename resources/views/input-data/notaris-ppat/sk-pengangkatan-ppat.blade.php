
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <!-- STATUS PENGANGKATAN PPAT -->
    <div class="md:col-span-2">
        <label for="ppat_status_pengangkatan"
               class="block mb-2 font-semibold">
            Status Pengangkatan PPAT
        </label>

        <select id="ppat_status_pengangkatan"
                name="ppat_status_pengangkatan"
                class="w-full rounded-lg border p-3">

            <option value="belum">
                Belum Diangkat sebagai PPAT
            </option>

            <option value="sudah">
                Sudah Diangkat sebagai PPAT
            </option>
        </select>
    </div>

    <!-- FORMULIR PENGANGKATAN PPAT -->
    <div id="ppat_form_pengangkatan"
         class="hidden md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-5"
         hidden>

        <!-- SUB JUDUL -->
        <div class="md:col-span-2 border-t pt-5 mt-2">
            <h3 class="text-lg font-semibold text-slate-800">
                Data SK Pengangkatan PPAT
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Diisi berdasarkan Surat Keputusan
                Pengangkatan sebagai Pejabat Pembuat
                Akta Tanah (PPAT).
            </p>
        </div>

        <!-- NOMOR SK -->
        <div>
            <label for="ppat_nomor_sk"
                   class="block mb-2 font-semibold">
                Nomor SK Pengangkatan PPAT
            </label>

            <input type="text"
                   id="ppat_nomor_sk"
                   name="ppat_nomor_sk"
                   placeholder="Masukkan nomor SK PPAT"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- TANGGAL SK -->
        <div>
            <label for="ppat_tanggal_sk"
                   class="block mb-2 font-semibold">
                Tanggal SK Pengangkatan PPAT
            </label>

            <input type="date"
                   id="ppat_tanggal_sk"
                   name="ppat_tanggal_sk"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- INSTANSI PENERBIT -->
        <div class="md:col-span-2">
            <label for="ppat_penerbit_sk"
                   class="block mb-2 font-semibold">
                Pejabat/Instansi Penerbit SK
            </label>

            <input type="text"
                   id="ppat_penerbit_sk"
                   name="ppat_penerbit_sk"
                   placeholder="Masukkan pejabat/instansi penerbit"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- WILAYAH KERJA PPAT -->
        <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- PROVINSI -->
            <div>
                <label for="ppat_province"
                       class="block mb-2 font-semibold">
                    Provinsi Wilayah Kerja PPAT
                </label>

                <select id="ppat_province"
                        name="ppat_province_id"
                        class="wilayah-select w-full rounded-lg border p-3">

                    <option value="">
                        Pilih Provinsi
                    </option>
                </select>
            </div>

            <!-- KABUPATEN/KOTA -->
            <div>
                <label for="ppat_regency"
                       class="block mb-2 font-semibold">
                    Kabupaten/Kota Daerah Kerja PPAT
                </label>

                <select id="ppat_regency"
                        name="ppat_regency_id"
                        class="wilayah-select w-full rounded-lg border p-3"
                        disabled>

                    <option value="">
                        Pilih Kabupaten/Kota
                    </option>
                </select>
            </div>

        </div>

        <!-- TANGGAL MULAI JABATAN -->
        <div class="md:col-span-2">
            <label for="ppat_mulai_jabatan"
                   class="block mb-2 font-semibold">
                Tanggal Mulai Menjalankan Jabatan PPAT
            </label>

            <input type="date"
                   id="ppat_mulai_jabatan"
                   name="ppat_mulai_jabatan"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- UPLOAD SK -->
        <div class="md:col-span-2">
            <label for="ppat_file_sk"
                   class="block mb-2 font-semibold">
                Upload SK Pengangkatan PPAT
            </label>

            <input type="file"
                   id="ppat_file_sk"
                   name="ppat_file_sk"
                   accept=".pdf,.jpg,.jpeg,.png"
                   class="w-full rounded-lg border p-3">

            <p class="mt-1 text-sm text-slate-500">
                Format: PDF, JPG, PNG.
            </p>
        </div>

    </div>

</div>

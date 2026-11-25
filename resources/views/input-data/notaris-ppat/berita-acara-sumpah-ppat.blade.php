
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <!-- STATUS SUMPAH PPAT -->
    <div class="md:col-span-2">
        <label for="ppat_status_sumpah"
               class="block mb-2 font-semibold">
            Status Sumpah Jabatan PPAT
        </label>

        <select id="ppat_status_sumpah"
                name="ppat_status_sumpah"
                class="w-full rounded-lg border p-3">

            <option value="">
                Pilih Status Sumpah
            </option>
            <option value="belum">
                Belum Mengucapkan Sumpah
            </option>
            <option value="sudah">
                Sudah Mengucapkan Sumpah
            </option>
        </select>
    </div>

    <!-- FORMULIR BERITA ACARA -->
    <div id="ppat_form_sumpah"
         class="hidden md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-5"
         hidden>

        <!-- NOMOR BERITA ACARA -->
        <div>
            <label for="ppat_nomor_ba_sumpah"
                   class="block mb-2 font-semibold">
                Nomor Berita Acara Sumpah PPAT
            </label>

            <input type="text"
                   id="ppat_nomor_ba_sumpah"
                   name="ppat_nomor_ba_sumpah"
                   placeholder="Masukkan nomor berita acara"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- TANGGAL SUMPAH -->
        <div>
            <label for="ppat_tanggal_sumpah"
                   class="block mb-2 font-semibold">
                Tanggal Pengambilan Sumpah
            </label>

            <input type="date"
                   id="ppat_tanggal_sumpah"
                   name="ppat_tanggal_sumpah"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- PEJABAT PENGAMBIL SUMPAH -->
        <div>
            <label for="ppat_pejabat_sumpah"
                   class="block mb-2 font-semibold">
                Pejabat Pengambil Sumpah
            </label>

            <input type="text"
                   id="ppat_pejabat_sumpah"
                   name="ppat_pejabat_sumpah"
                   placeholder="Masukkan nama/jabatan pejabat"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- TEMPAT SUMPAH -->
        <div>
            <label for="ppat_tempat_sumpah"
                   class="block mb-2 font-semibold">
                Tempat Pengambilan Sumpah
            </label>

            <input type="text"
                   id="ppat_tempat_sumpah"
                   name="ppat_tempat_sumpah"
                   placeholder="Masukkan tempat pengambilan sumpah"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- UPLOAD BERITA ACARA -->
        <div class="md:col-span-2">
            <label for="ppat_file_ba_sumpah"
                   class="block mb-2 font-semibold">
                Upload Berita Acara Sumpah PPAT
            </label>

            <input type="file"
                   id="ppat_file_ba_sumpah"
                   name="ppat_file_ba_sumpah"
                   accept=".pdf,.jpg,.jpeg,.png"
                   class="w-full rounded-lg border p-3">

            <p class="mt-1 text-sm text-slate-500">
                Format: PDF, JPG, PNG.
            </p>
        </div>

    </div>
</div>

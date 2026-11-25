
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <!-- NOMOR BERITA ACARA SUMPAH -->
    <div>
        <label for="notaris_nomor_ba_sumpah"
               class="block mb-2 font-semibold">
            Nomor Berita Acara Sumpah Jabatan
        </label>

        <input type="text"
               id="notaris_nomor_ba_sumpah"
               name="notaris_nomor_ba_sumpah"
               placeholder="Masukkan nomor berita acara"
               class="w-full rounded-lg border p-3">
    </div>

    <!-- TANGGAL PENGAMBILAN SUMPAH -->
    <div>
        <label for="notaris_tanggal_sumpah"
               class="block mb-2 font-semibold">
            Tanggal Pengambilan Sumpah Jabatan
        </label>

        <input type="date"
               id="notaris_tanggal_sumpah"
               name="notaris_tanggal_sumpah"
               class="w-full rounded-lg border p-3">
    </div>

    <!-- PEJABAT PENGAMBIL SUMPAH -->
    <div>
        <label for="notaris_pejabat_sumpah"
               class="block mb-2 font-semibold">
            Pejabat yang Mengambil Sumpah
        </label>

        <input type="text"
               id="notaris_pejabat_sumpah"
               name="notaris_pejabat_sumpah"
               placeholder="Masukkan nama atau jabatan pejabat"
               class="w-full rounded-lg border p-3">
    </div>

    <!-- TEMPAT PENGAMBILAN SUMPAH -->
    <div>
        <label for="notaris_tempat_sumpah"
               class="block mb-2 font-semibold">
            Tempat Pengambilan Sumpah
        </label>

        <input type="text"
               id="notaris_tempat_sumpah"
               name="notaris_tempat_sumpah"
               placeholder="Masukkan tempat pengambilan sumpah"
               class="w-full rounded-lg border p-3">
    </div>

    <!-- UPLOAD BERITA ACARA SUMPAH -->
    <div class="md:col-span-2">
        <label for="notaris_file_ba_sumpah"
               class="block mb-2 font-semibold">
            Upload Berita Acara Sumpah Jabatan
        </label>

        <input type="file"
               id="notaris_file_ba_sumpah"
               name="notaris_file_ba_sumpah"
               accept=".pdf,.jpg,.jpeg,.png"
               class="w-full rounded-lg border p-3">

        <p class="mt-1 text-sm text-slate-500">
            Format: PDF, JPG, PNG.
        </p>
    </div>

</div>

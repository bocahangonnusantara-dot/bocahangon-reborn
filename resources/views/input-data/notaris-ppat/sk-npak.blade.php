
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <!-- PILIHAN KEPEMILIKAN SK NPAK -->
    <div class="md:col-span-2">
        <label for="notaris_memiliki_npak"
               class="block mb-2 font-semibold">
            Kepemilikan SK Notaris Pembuat Akta Koperasi
        </label>

        <select id="notaris_memiliki_npak"
                name="notaris_memiliki_npak"
                class="w-full rounded-lg border p-3">

            <option value="tidak">
                Tidak Memiliki SK NPAK
            </option>

            <option value="ada">
                Memiliki SK NPAK
            </option>
        </select>
    </div>

    <!-- FORMULIR SK NPAK -->
    <div id="notaris_form_npak"
         class="hidden md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-5"
         hidden>

        <!-- SUB JUDUL -->
        <div class="md:col-span-2 border-t pt-5 mt-2">
            <h3 class="text-lg font-semibold text-slate-800">
                Data SK Notaris Pembuat Akta Koperasi
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Diisi berdasarkan Surat Keputusan
                pengangkatan sebagai Notaris Pembuat
                Akta Koperasi (NPAK).
            </p>
        </div>

        <!-- NOMOR SK -->
        <div>
            <label for="notaris_npak_nomor_sk"
                   class="block mb-2 font-semibold">
                Nomor SK NPAK
            </label>

            <input type="text"
                   id="notaris_npak_nomor_sk"
                   name="notaris_npak_nomor_sk"
                   placeholder="Masukkan nomor SK NPAK"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- TANGGAL SK -->
        <div>
            <label for="notaris_npak_tanggal_sk"
                   class="block mb-2 font-semibold">
                Tanggal SK NPAK
            </label>

            <input type="date"
                   id="notaris_npak_tanggal_sk"
                   name="notaris_npak_tanggal_sk"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- INSTANSI PENERBIT -->
        <div class="md:col-span-2">
            <label for="notaris_npak_penerbit_sk"
                   class="block mb-2 font-semibold">
                Pejabat/Instansi Penerbit SK NPAK
            </label>

            <input type="text"
                   id="notaris_npak_penerbit_sk"
                   name="notaris_npak_penerbit_sk"
                   placeholder="Masukkan pejabat/instansi penerbit"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- STATUS -->
        <div class="md:col-span-2">
            <label for="notaris_npak_status"
                   class="block mb-2 font-semibold">
                Status SK NPAK
            </label>

            <select id="notaris_npak_status"
                    name="notaris_npak_status"
                    class="w-full rounded-lg border p-3">

                <option value="">Pilih Status</option>
                <option value="aktif">Aktif</option>
                <option value="tidak_aktif">Tidak Aktif</option>
            </select>
        </div>

        <!-- UPLOAD SK -->
        <div class="md:col-span-2">
            <label for="notaris_npak_file_sk"
                   class="block mb-2 font-semibold">
                Upload SK Notaris Pembuat Akta Koperasi
            </label>

            <input type="file"
                   id="notaris_npak_file_sk"
                   name="notaris_npak_file_sk"
                   accept=".pdf,.jpg,.jpeg,.png"
                   class="w-full rounded-lg border p-3">

            <p class="mt-1 text-sm text-slate-500">
                Format: PDF, JPG, PNG.
            </p>
        </div>

    </div>

</div>

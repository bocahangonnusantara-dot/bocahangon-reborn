<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <!-- NOMOR SK -->
    <div>
        <label for="notaris_nomor_sk"
               class="block mb-2 font-semibold">
            Nomor SK Pengangkatan Notaris
        </label>

        <input
            type="text"
            id="notaris_nomor_sk"
            name="notaris_nomor_sk"
            value="{{ old('notaris_nomor_sk', $profile?->notaris_nomor_sk) }}"
            placeholder="Masukkan nomor SK"
            class="w-full rounded-lg border p-3">
    </div>

    <!-- TANGGAL SK -->
    <div>
        <label for="notaris_tanggal_sk"
               class="block mb-2 font-semibold">
            Tanggal SK Pengangkatan
        </label>

        <input
            type="date"
            id="notaris_tanggal_sk"
            name="notaris_tanggal_sk"
            value="{{ old('notaris_tanggal_sk', $profile?->notaris_tanggal_sk?->format('Y-m-d')) }}"
            class="w-full rounded-lg border p-3">
    </div>

    <!-- INSTANSI PENERBIT -->
    <div>
        <label for="notaris_penerbit_sk"
               class="block mb-2 font-semibold">
            Pejabat/Instansi Penerbit SK
        </label>

        <input
            type="text"
            id="notaris_penerbit_sk"
            name="notaris_penerbit_sk"
            value="{{ old('notaris_penerbit_sk', $profile?->notaris_penerbit_sk) }}"
            placeholder="Masukkan pejabat/instansi penerbit"
            class="w-full rounded-lg border p-3">
    </div>

    <!-- WILAYAH JABATAN NOTARIS -->
    <div
        class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-5"
        data-wilayah-group>

        <!-- PROVINSI -->
        <div>
            <label for="notaris_province"
                   class="block mb-2 font-semibold">
                Provinsi Wilayah Jabatan
            </label>

            <select
                id="notaris_province"
                name="notaris_province_id"
                data-wilayah="province"
                data-selected="{{ old('notaris_province_id', $profile?->notaris_province_id) }}"
                class="wilayah-select w-full rounded-lg border p-3">

                <option value="">Pilih Provinsi</option>
            </select>
        </div>

        <!-- KABUPATEN/KOTA -->
        <div>
            <label for="notaris_regency"
                   class="block mb-2 font-semibold">
                Kabupaten/Kota Kedudukan Notaris
            </label>

            <select
                id="notaris_regency"
                name="notaris_regency_id"
                data-wilayah="regency"
                data-selected="{{ old('notaris_regency_id', $profile?->notaris_regency_id) }}"
                class="wilayah-select w-full rounded-lg border p-3"
                disabled>

                <option value="">Pilih Kabupaten/Kota</option>
            </select>
        </div>

    </div>

    <!-- UPLOAD SK -->
    <div class="md:col-span-2">

        <label for="notaris_file_sk"
               class="block mb-2 font-semibold">
            Upload SK Pengangkatan Notaris
        </label>

        <input
            type="file"
            id="notaris_file_sk"
            name="notaris_file_sk"
            accept=".pdf,.jpg,.jpeg,.png"
            class="w-full rounded-lg border p-3">

        <p class="mt-1 text-sm text-slate-500">
            Format: PDF, JPG, JPEG, PNG.
            Maksimal 5 MB.
        </p>

        @if ($profile?->notaris_file_sk)
            <div class="mt-3 rounded-lg border
                        border-slate-200 bg-slate-50 p-3">

                <p class="text-sm font-semibold text-slate-700">
                    Dokumen SK sudah tersimpan.
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    Pilih file baru apabila ingin mengganti
                    dokumen SK yang sudah tersimpan.
                </p>

            </div>
        @endif

    </div>

</div>

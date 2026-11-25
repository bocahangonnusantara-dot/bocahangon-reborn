<div data-wilayah-group
     data-province="{{ old('rumah_province_id', $profile?->rumah_province_id) }}"
     data-regency="{{ old('rumah_regency_id', $profile?->rumah_regency_id) }}"
     data-district="{{ old('rumah_district_id', $profile?->rumah_district_id) }}"
     data-village="{{ old('rumah_village_id', $profile?->rumah_village_id) }}"
     class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <!-- PROVINSI -->
    <div>
        <label for="rumah_province"
               class="block mb-2 font-semibold">
            Provinsi
        </label>

        <select id="rumah_province"
                name="rumah_province_id"
                data-wilayah="province"
                data-selected="{{ old('rumah_province_id', $profile?->rumah_province_id) }}"
                class="wilayah-select w-full rounded-lg border p-3">
            <option value="">Pilih Provinsi</option>
        </select>
    </div>

    <!-- KOTA / KABUPATEN -->
    <div>
        <label for="rumah_regency"
               class="block mb-2 font-semibold">
            Kota/Kabupaten
        </label>

        <select id="rumah_regency"
                name="rumah_regency_id"
                data-wilayah="regency"
                data-selected="{{ old('rumah_regency_id', $profile?->rumah_regency_id) }}"
                class="wilayah-select w-full rounded-lg border p-3"
                disabled>
            <option value="">Pilih Kota/Kabupaten</option>
        </select>
    </div>

    <!-- KECAMATAN -->
    <div>
        <label for="rumah_district"
               class="block mb-2 font-semibold">
            Kecamatan
        </label>

        <select id="rumah_district"
                name="rumah_district_id"
                data-wilayah="district"
                data-selected="{{ old('rumah_district_id', $profile?->rumah_district_id) }}"
                class="wilayah-select w-full rounded-lg border p-3"
                disabled>
            <option value="">Pilih Kecamatan</option>
        </select>
    </div>

    <!-- DESA / KELURAHAN -->
    <div>
        <label for="rumah_village"
               class="block mb-2 font-semibold">
            Desa/Kelurahan
        </label>

        <select id="rumah_village"
                name="rumah_village_id"
                data-wilayah="village"
                data-selected="{{ old('rumah_village_id', $profile?->rumah_village_id) }}"
                class="wilayah-select w-full rounded-lg border p-3"
                disabled>
            <option value="">Pilih Desa/Kelurahan</option>
        </select>
    </div>

    <!-- JALAN / ALAMAT LENGKAP -->
    <div class="md:col-span-2">
        <label for="alamat_rumah"
               class="block mb-2 font-semibold">
            Jalan / Alamat Lengkap
        </label>

        <textarea id="alamat_rumah"
                  name="alamat_rumah"
                  rows="2"
                  class="w-full rounded-lg border p-3"
                  placeholder="Masukkan nama jalan, nomor rumah, dan alamat lengkap">{{ old('alamat_rumah', $profile?->alamat_rumah) }}</textarea>
    </div>

    <!-- RT -->
    <div>
        <label for="rumah_rt"
               class="block mb-2 font-semibold">
            RT
        </label>

        <input id="rumah_rt"
               type="text"
               name="rumah_rt"
               value="{{ old('rumah_rt', $profile?->rumah_rt) }}"
               maxlength="3"
               inputmode="numeric"
               class="w-full rounded-lg border p-3">
    </div>

    <!-- RW -->
    <div>
        <label for="rumah_rw"
               class="block mb-2 font-semibold">
            RW
        </label>

        <input id="rumah_rw"
               type="text"
               name="rumah_rw"
               value="{{ old('rumah_rw', $profile?->rumah_rw) }}"
               maxlength="3"
               inputmode="numeric"
               class="w-full rounded-lg border p-3">
    </div>

    <!-- KODE POS -->
    <div>
        <label for="rumah_kode_pos"
               class="block mb-2 font-semibold">
            Kode Pos
        </label>

        <input id="rumah_kode_pos"
               type="text"
               name="rumah_kode_pos"
               value="{{ old('rumah_kode_pos', $profile?->rumah_kode_pos) }}"
               maxlength="5"
               inputmode="numeric"
               class="w-full rounded-lg border p-3">
    </div>

</div>

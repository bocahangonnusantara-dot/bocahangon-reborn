<div data-wilayah-group
     data-province="{{ old('kantor_province_id', $profile?->kantor_province_id) }}"
     data-regency="{{ old('kantor_regency_id', $profile?->kantor_regency_id) }}"
     data-district="{{ old('kantor_district_id', $profile?->kantor_district_id) }}"
     data-village="{{ old('kantor_village_id', $profile?->kantor_village_id) }}"
     class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <!-- PROVINSI -->
    <div>
        <label for="kantor_province"
               class="block mb-2 font-semibold">
            Provinsi
        </label>

        <select id="kantor_province"
                name="kantor_province_id"
                data-wilayah="province"
                data-selected="{{ old('kantor_province_id', $profile?->kantor_province_id) }}"
                class="wilayah-select w-full rounded-lg border p-3">
            <option value="">Pilih Provinsi</option>
        </select>
    </div>

    <!-- KOTA / KABUPATEN -->
    <div>
        <label for="kantor_regency"
               class="block mb-2 font-semibold">
            Kota/Kabupaten
        </label>

        <select id="kantor_regency"
                name="kantor_regency_id"
                data-wilayah="regency"
                data-selected="{{ old('kantor_regency_id', $profile?->kantor_regency_id) }}"
                class="wilayah-select w-full rounded-lg border p-3"
                disabled>
            <option value="">Pilih Kota/Kabupaten</option>
        </select>
    </div>

    <!-- KECAMATAN -->
    <div>
        <label for="kantor_district"
               class="block mb-2 font-semibold">
            Kecamatan
        </label>

        <select id="kantor_district"
                name="kantor_district_id"
                data-wilayah="district"
                data-selected="{{ old('kantor_district_id', $profile?->kantor_district_id) }}"
                class="wilayah-select w-full rounded-lg border p-3"
                disabled>
            <option value="">Pilih Kecamatan</option>
        </select>
    </div>

    <!-- DESA / KELURAHAN -->
    <div>
        <label for="kantor_village"
               class="block mb-2 font-semibold">
            Desa/Kelurahan
        </label>

        <select id="kantor_village"
                name="kantor_village_id"
                data-wilayah="village"
                data-selected="{{ old('kantor_village_id', $profile?->kantor_village_id) }}"
                class="wilayah-select w-full rounded-lg border p-3"
                disabled>
            <option value="">Pilih Desa/Kelurahan</option>
        </select>
    </div>

    <!-- ALAMAT LENGKAP -->
    <div class="md:col-span-2">
        <label for="alamat_kantor"
               class="block mb-2 font-semibold">
            Jalan / Alamat Lengkap
        </label>

        <textarea id="alamat_kantor"
                  name="alamat_kantor"
                  rows="2"
                  placeholder="Masukkan nama jalan, nomor kantor, dan alamat lengkap"
                  class="w-full rounded-lg border p-3">{{ old('alamat_kantor', $profile?->alamat_kantor) }}</textarea>
    </div>

    <!-- RT -->
    <div>
        <label for="kantor_rt"
               class="block mb-2 font-semibold">
            RT
        </label>

        <input type="text"
               id="kantor_rt"
               name="kantor_rt"
               value="{{ old('kantor_rt', $profile?->kantor_rt) }}"
               maxlength="3"
               inputmode="numeric"
               pattern="[0-9]{1,3}"
               class="w-full rounded-lg border p-3">
    </div>

    <!-- RW -->
    <div>
        <label for="kantor_rw"
               class="block mb-2 font-semibold">
            RW
        </label>

        <input type="text"
               id="kantor_rw"
               name="kantor_rw"
               value="{{ old('kantor_rw', $profile?->kantor_rw) }}"
               maxlength="3"
               inputmode="numeric"
               pattern="[0-9]{1,3}"
               class="w-full rounded-lg border p-3">
    </div>

    <!-- KODE POS -->
    <div>
        <label for="kantor_kode_pos"
               class="block mb-2 font-semibold">
            Kode Pos
        </label>

        <input type="text"
               id="kantor_kode_pos"
               name="kantor_kode_pos"
               value="{{ old('kantor_kode_pos', $profile?->kantor_kode_pos) }}"
               maxlength="5"
               inputmode="numeric"
               pattern="[0-9]{5}"
               placeholder="5 digit kode pos"
               class="w-full rounded-lg border p-3">
    </div>

    <!-- TELEPON KANTOR -->
    <div>
        <label for="telepon_kantor"
               class="block mb-2 font-semibold">
            Nomor Telepon Kantor
        </label>

        <input type="tel"
               id="telepon_kantor"
               name="telepon_kantor"
               value="{{ old('telepon_kantor', $profile?->telepon_kantor) }}"
               placeholder="Masukkan nomor telepon kantor"
               class="w-full rounded-lg border p-3">
    </div>

    <!-- EMAIL KANTOR -->
    <div>
        <label for="email_kantor"
               class="block mb-2 font-semibold">
            Email Kantor
        </label>

        <input type="email"
               id="email_kantor"
               name="email_kantor"
               value="{{ old('email_kantor', $profile?->email_kantor) }}"
               placeholder="Masukkan alamat email kantor"
               class="w-full rounded-lg border p-3">
    </div>

</div>

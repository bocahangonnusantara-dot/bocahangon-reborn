
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <!-- TANGGAL MULAI JABATAN -->
    <div>
        <label for="notaris_mulai_jabatan"
               class="block mb-2 font-semibold">
            Tanggal Mulai Menjalankan Jabatan
        </label>

        <input type="date"
               id="notaris_mulai_jabatan"
               name="notaris_mulai_jabatan"
               value="{{ old('notaris_mulai_jabatan', $profile?->notaris_mulai_jabatan?->format('Y-m-d')) }}"
               class="w-full rounded-lg border p-3">
    </div>

    <!-- TANGGAL BERAKHIR JABATAN -->
    <div>
        <label for="notaris_akhir_jabatan"
               class="block mb-2 font-semibold">
            Tanggal Berakhir Masa Jabatan
        </label>

        <input type="date"
               id="notaris_akhir_jabatan"
               name="notaris_akhir_jabatan"
               value="{{ old('notaris_akhir_jabatan', $profile?->notaris_akhir_jabatan?->format('Y-m-d')) }}"
               class="w-full rounded-lg border p-3">
    </div>

    <!-- STATUS JABATAN -->
    <div class="md:col-span-2">
        <label for="notaris_status_jabatan"
               class="block mb-2 font-semibold">
            Status Jabatan Notaris
        </label>

        @php
            $statusJabatan = old(
                'notaris_status_jabatan',
                $profile?->notaris_status_jabatan
            );
        @endphp

        <select id="notaris_status_jabatan"
                name="notaris_status_jabatan"
                class="w-full rounded-lg border p-3">

            <option value="">
                Pilih Status Jabatan
            </option>

            <option value="aktif"
                @selected($statusJabatan === 'aktif')>
                Aktif
            </option>

            <option value="cuti"
                @selected($statusJabatan === 'cuti')>
                Cuti
            </option>

            <option value="diberhentikan_sementara"
                @selected($statusJabatan === 'diberhentikan_sementara')>
                Diberhentikan Sementara
            </option>

            <option value="berhenti"
                @selected($statusJabatan === 'berhenti')>
                Berhenti / Purna Jabatan
            </option>

        </select>
    </div>

    <!-- PILIHAN PERPANJANGAN -->
    <div class="md:col-span-2">
        <label for="notaris_ada_perpanjangan"
               class="block mb-2 font-semibold">
            Perpanjangan Masa Jabatan
        </label>

        @php
            $adaPerpanjangan = old(
                'notaris_ada_perpanjangan',
                $profile?->notaris_ada_perpanjangan ?? 'tidak'
            );
        @endphp

        <select id="notaris_ada_perpanjangan"
                name="notaris_ada_perpanjangan"
                class="w-full rounded-lg border p-3">

            <option value="tidak"
                @selected($adaPerpanjangan === 'tidak')>
                Tidak Ada Perpanjangan
            </option>

            <option value="ada"
                @selected($adaPerpanjangan === 'ada')>
                Ada Perpanjangan Masa Jabatan
            </option>

        </select>
    </div>

    <!-- FORMULIR PERPANJANGAN -->
    <div id="notaris_form_perpanjangan"
         class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-5 {{ $adaPerpanjangan === 'ada' ? '' : 'hidden' }}"
         @if($adaPerpanjangan !== 'ada') hidden @endif>

        <!-- SUB JUDUL -->
        <div class="md:col-span-2 border-t pt-5 mt-2">
            <h3 class="text-lg font-semibold text-slate-800">
                Data Perpanjangan Masa Jabatan Notaris
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Diisi apabila Notaris memperoleh perpanjangan
                masa jabatan berdasarkan keputusan pejabat
                yang berwenang.
            </p>
        </div>

        <!-- NOMOR SK PERPANJANGAN -->
        <div>
            <label for="notaris_nomor_sk_perpanjangan"
                   class="block mb-2 font-semibold">
                Nomor SK Perpanjangan
            </label>

            <input type="text"
                   id="notaris_nomor_sk_perpanjangan"
                   name="notaris_nomor_sk_perpanjangan"
                   value="{{ old('notaris_nomor_sk_perpanjangan', $profile?->notaris_nomor_sk_perpanjangan) }}"
                   placeholder="Masukkan nomor SK perpanjangan"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- TANGGAL SK PERPANJANGAN -->
        <div>
            <label for="notaris_tanggal_sk_perpanjangan"
                   class="block mb-2 font-semibold">
                Tanggal SK Perpanjangan
            </label>

            <input type="date"
                   id="notaris_tanggal_sk_perpanjangan"
                   name="notaris_tanggal_sk_perpanjangan"
                   value="{{ old('notaris_tanggal_sk_perpanjangan', $profile?->notaris_tanggal_sk_perpanjangan?->format('Y-m-d')) }}"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- PENERBIT SK -->
        <div>
            <label for="notaris_penerbit_sk_perpanjangan"
                   class="block mb-2 font-semibold">
                Pejabat/Instansi Penerbit SK Perpanjangan
            </label>

            <input type="text"
                   id="notaris_penerbit_sk_perpanjangan"
                   name="notaris_penerbit_sk_perpanjangan"
                   value="{{ old('notaris_penerbit_sk_perpanjangan', $profile?->notaris_penerbit_sk_perpanjangan) }}"
                   placeholder="Masukkan pejabat/instansi penerbit"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- AKHIR PERPANJANGAN -->
        <div>
            <label for="notaris_akhir_perpanjangan"
                   class="block mb-2 font-semibold">
                Tanggal Berakhir Perpanjangan
            </label>

            <input type="date"
                   id="notaris_akhir_perpanjangan"
                   name="notaris_akhir_perpanjangan"
                   value="{{ old('notaris_akhir_perpanjangan', $profile?->notaris_akhir_perpanjangan?->format('Y-m-d')) }}"
                   class="w-full rounded-lg border p-3">
        </div>

        <!-- UPLOAD SK PERPANJANGAN -->
        <div class="md:col-span-2">
            <label for="notaris_file_sk_perpanjangan"
                   class="block mb-2 font-semibold">
                Upload SK Perpanjangan Masa Jabatan
            </label>

            <input type="file"
                   id="notaris_file_sk_perpanjangan"
                   name="notaris_file_sk_perpanjangan"
                   accept=".pdf,.jpg,.jpeg,.png"
                   class="w-full rounded-lg border p-3">

            <p class="mt-1 text-sm text-slate-500">
                Format: PDF, JPG, JPEG, PNG.
                Maksimal 5 MB.
            </p>

            @if($profile?->notaris_file_sk_perpanjangan)
                <p class="mt-2 text-sm text-green-600">
                    ✓ Dokumen SK Perpanjangan sudah tersimpan.
                </p>
            @endif
        </div>

    </div>
    <!-- AKHIR FORMULIR PERPANJANGAN -->

</div>

@php
    $isEdit = isset($employee) && $employee->exists;

    $judulHalaman = $isEdit
        ? 'Edit Karyawan'
        : 'Tambah Karyawan';
@endphp
@php
    $inputClass = 'mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100';
    $labelClass = 'block text-sm font-semibold text-slate-700';
    $sectionClass = 'overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm';
@endphp

<div class="mx-auto w-full max-w-6xl space-y-6 pb-10">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('input-data.karyawan') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 hover:text-indigo-800">&larr; Kembali ke Data Karyawan</a>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ $judulHalaman }}</h1>
            <p class="mt-1 text-sm text-slate-500">Lengkapi identitas, alamat, informasi pekerjaan, dan dokumen karyawan.</p>
        </div>
        <span class="rounded-full border border-indigo-100 bg-indigo-50 px-4 py-2 text-xs font-semibold text-indigo-700">Input Data / Karyawan</span>
    </div>

    <form id="form-karyawan" method="POST" action="{{ $isEdit ? route('input-data.karyawan.update', $employee) : route('input-data.karyawan.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-700" role="alert">
                <p class="font-bold">Periksa kembali data berikut:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <section class="{{ $sectionClass }}">
            <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/70 px-6 py-5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-100 font-bold text-indigo-700">01</span>
                <div><h2 class="font-bold text-slate-900">Identitas Pribadi</h2><p class="text-xs text-slate-500">Data dasar dan identitas kependudukan</p></div>
            </div>
            <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
                <div><label for="nama" class="{{ $labelClass }}">Nama Lengkap <span class="text-red-500">*</span></label><input id="nama" name="nama" type="text" value="{{ old('nama', $employee->nama ?? '') }}" required autocomplete="name" class="{{ $inputClass }}" placeholder="Nama sesuai identitas"></div>
                <div><label for="tempat_lahir" class="{{ $labelClass }}">Tempat Lahir</label><input id="tempat_lahir" name="tempat_lahir" type="text" value="{{ old('tempat_lahir', $employee->tempat_lahir ?? '') }}" class="{{ $inputClass }}" placeholder="Kota/kabupaten kelahiran"></div>
                <div><label for="tanggal_lahir" class="{{ $labelClass }}">Tanggal Lahir</label><input id="tanggal_lahir" name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', $isEdit ? $employee->tanggal_lahir?->format('Y-m-d') : '') }}" class="{{ $inputClass }}"></div>
                <div><label for="kewarganegaraan" class="{{ $labelClass }}">Kewarganegaraan</label><select id="kewarganegaraan" name="kewarganegaraan" class="{{ $inputClass }}"><option value="WNI" @selected(old('kewarganegaraan', $employee->kewarganegaraan ?? 'WNI') === 'WNI')>Warga Negara Indonesia</option><option value="WNA" @selected(old('kewarganegaraan', $employee->kewarganegaraan ?? 'WNI') === 'WNA')>Warga Negara Asing</option></select></div>
                <div><label for="pekerjaan" class="{{ $labelClass }}">Pekerjaan</label><input id="pekerjaan" name="pekerjaan" type="text" value="{{ old('pekerjaan', $employee->pekerjaan ?? '') }}" class="{{ $inputClass }}" placeholder="Pekerjaan sesuai identitas"></div>
                <div><label for="nik" class="{{ $labelClass }}">NIK / Nomor KTP</label><input id="nik" name="nik" type="text" value="{{ old('nik', $employee->nik ?? '') }}" maxlength="16" minlength="16" inputmode="numeric" pattern="[0-9]{16}" title="NIK harus 16 digit angka" class="{{ $inputClass }}" placeholder="16 digit NIK"></div>
                <div><label for="npwp" class="{{ $labelClass }}">NPWP</label><input id="npwp" name="npwp" type="text" value="{{ old('npwp', $employee->npwp ?? '') }}" maxlength="16" minlength="15" inputmode="numeric" pattern="[0-9]{15,16}" title="NPWP harus 15 atau 16 digit angka" class="{{ $inputClass }}" placeholder="15 atau 16 digit NPWP"></div>
            </div>
        </section>

        <section class="{{ $sectionClass }}">
            <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/70 px-6 py-5"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-100 font-bold text-indigo-700">02</span><div><h2 class="font-bold text-slate-900">Alamat Tempat Tinggal</h2><p class="text-xs text-slate-500">Pilih wilayah secara berurutan dari provinsi sampai desa/kelurahan</p></div></div>
            <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
                <div><label for="province_id" class="{{ $labelClass }}">Provinsi</label><select id="province_id" name="province_id" data-old-value="{{ old('province_id', $employee->province_id ?? '') }}" class="{{ $inputClass }}"><option value="">Pilih Provinsi</option></select></div>
                <div><label for="regency_id" class="{{ $labelClass }}">Kabupaten/Kota</label><select id="regency_id" name="regency_id" data-old-value="{{ old('regency_id', $employee->regency_id ?? '') }}" class="{{ $inputClass }}" disabled><option value="">Pilih Kabupaten/Kota</option></select></div>
                <div><label for="district_id" class="{{ $labelClass }}">Kecamatan</label><select id="district_id" name="district_id" data-old-value="{{ old('district_id', $employee->district_id ?? '') }}" class="{{ $inputClass }}" disabled><option value="">Pilih Kecamatan</option></select></div>
                <div><label for="village_id" class="{{ $labelClass }}">Desa/Kelurahan</label><select id="village_id" name="village_id" data-old-value="{{ old('village_id', $employee->village_id ?? '') }}" class="{{ $inputClass }}" disabled><option value="">Pilih Desa/Kelurahan</option></select></div>
                <div class="md:col-span-2"><label for="jalan" class="{{ $labelClass }}">Jalan / Alamat Lengkap</label><textarea id="jalan" name="jalan" rows="3" class="{{ $inputClass }}" placeholder="Nama jalan, nomor rumah, kompleks/perumahan">{{ old('jalan', $employee->jalan ?? '') }}</textarea></div>
                <div><label for="rt" class="{{ $labelClass }}">RT</label><input id="rt" name="rt" type="text" maxlength="3" value="{{ old('rt', $employee->rt ?? '') }}" class="{{ $inputClass }}" placeholder="Contoh: 001"></div>
                <div><label for="rw" class="{{ $labelClass }}">RW</label><input id="rw" name="rw" type="text" maxlength="3" value="{{ old('rw', $employee->rw ?? '') }}" class="{{ $inputClass }}" placeholder="Contoh: 002"></div>
                <div><label for="kode_pos" class="{{ $labelClass }}">Kode Pos</label><input id="kode_pos" name="kode_pos" type="text" maxlength="5" inputmode="numeric" pattern="[0-9]{5}" value="{{ old('kode_pos', $employee->kode_pos ?? '') }}" class="{{ $inputClass }}" placeholder="5 digit kode pos"></div>
            </div>
        </section>

        <section class="{{ $sectionClass }}">
            <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/70 px-6 py-5"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-100 font-bold text-indigo-700">03</span><div><h2 class="font-bold text-slate-900">Informasi Kontak</h2><p class="text-xs text-slate-500">Kontak yang dapat dihubungi</p></div></div>
            <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
                <div><label for="no_hp" class="{{ $labelClass }}">Nomor HP</label><input id="no_hp" name="no_hp" type="tel" value="{{ old('no_hp', $employee->no_hp ?? '') }}" autocomplete="tel" class="{{ $inputClass }}" placeholder="08xxxxxxxxxx"></div>
                <div><label for="email" class="{{ $labelClass }}">Email</label><input id="email" name="email" type="email" value="{{ old('email', $employee->email ?? '') }}" autocomplete="email" class="{{ $inputClass }}" placeholder="nama@contoh.com"></div>
            </div>
        </section>

        <section class="{{ $sectionClass }}">
            <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/70 px-6 py-5"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-100 font-bold text-indigo-700">04</span><div><h2 class="font-bold text-slate-900">Data Kepegawaian</h2><p class="text-xs text-slate-500">Jabatan, status, dan masa kerja</p></div></div>
            <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
                <div><label for="jabatan" class="{{ $labelClass }}">Jabatan</label><input id="jabatan" name="jabatan" type="text" value="{{ old('jabatan', $employee->jabatan ?? '') }}" class="{{ $inputClass }}" placeholder="Contoh: Staf Administrasi"></div>
                <div><label for="status" class="{{ $labelClass }}">Status Karyawan</label><select id="status" name="status" class="{{ $inputClass }}"><option value="Aktif" @selected(old('status', $employee->status ?? 'Aktif') === 'Aktif')>Aktif</option><option value="Tidak Aktif" @selected(old('status', $employee->status ?? 'Aktif') === 'Tidak Aktif')>Tidak Aktif</option></select></div>
                <div><label for="tanggal_masuk" class="{{ $labelClass }}">Tanggal Masuk</label><input id="tanggal_masuk" name="tanggal_masuk" type="date" value="{{ old('tanggal_masuk', $isEdit ? $employee->tanggal_masuk?->format('Y-m-d') : '') }}" class="{{ $inputClass }}"></div>
                <div><label for="tanggal_keluar" class="{{ $labelClass }}">Tanggal Keluar</label><input id="tanggal_keluar" name="tanggal_keluar" type="date" value="{{ old('tanggal_keluar', $isEdit ? $employee->tanggal_keluar?->format('Y-m-d') : '') }}" class="{{ $inputClass }}"></div>
                <div class="md:col-span-2"><label for="keterangan" class="{{ $labelClass }}">Keterangan</label><textarea id="keterangan" name="keterangan" rows="3" class="{{ $inputClass }}" placeholder="Catatan tambahan terkait karyawan">{{ old('keterangan', $employee->keterangan ?? '') }}</textarea></div>
            </div>
        </section>

        <section class="{{ $sectionClass }}">
            <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/70 px-6 py-5"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-100 font-bold text-indigo-700">05</span><div><h2 class="font-bold text-slate-900">Dokumen Karyawan</h2><p class="text-xs text-slate-500">Lampirkan berkas pendukung jika tersedia</p></div></div>
            <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
                @foreach (['foto' => 'Foto Karyawan', 'file_cv' => 'Curriculum Vitae (CV)', 'file_ktp' => 'Kartu Tanda Penduduk (KTP)', 'file_npwp' => 'Dokumen NPWP'] as $field => $judul)
                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4"><label for="{{ $field }}" class="{{ $labelClass }}">{{ $judul }}</label><p class="mt-1 text-xs text-slate-500">{{ $field === 'foto' ? 'JPG atau PNG' : 'PDF, JPG, atau PNG' }}</p><input id="{{ $field }}" name="{{ $field }}" type="file" accept="{{ $field === 'foto' ? '.jpg,.jpeg,.png' : '.pdf,.jpg,.jpeg,.png' }}" class="mt-3 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-100 file:px-4 file:py-2 file:font-semibold file:text-indigo-700 hover:file:bg-indigo-200">@if ($isEdit)
                            <p class="mt-2 text-xs text-slate-500">{{ $employee->{$field} ? 'Dokumen sebelumnya sudah tersimpan. Unggah file baru hanya jika ingin mengganti.' : 'Belum ada dokumen tersimpan.' }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs text-slate-500">Pastikan data sudah benar sebelum disimpan.</p>
            <div class="flex gap-3"><a href="{{ route('input-data.karyawan') }}" class="rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a><button type="submit" class="rounded-xl bg-indigo-600 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-300">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Karyawan' }}</button></div>
        </div>
    </form>
</div>


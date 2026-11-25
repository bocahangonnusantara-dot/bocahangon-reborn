<div class="form-identitas">
    <div class="form-grid">

        <!-- NAMA LENGKAP -->
        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input
                type="text"
                id="nama_lengkap"
                name="nama_lengkap"
                value="{{ old('nama_lengkap', $profile?->nama_lengkap) }}"
                placeholder="Masukkan nama lengkap"
                maxlength="255"
                required>
        </div>

        <!-- GELAR DEPAN -->
        <div class="form-group">
            <label for="gelar_depan">Gelar Depan</label>
            <input
                type="text"
                id="gelar_depan"
                name="gelar_depan"
                value="{{ old('gelar_depan', $profile?->gelar_depan) }}"
                placeholder="Contoh: Dr., Drs., H."
                maxlength="255">
        </div>

        <!-- GELAR BELAKANG -->
        <div class="form-group">
            <label for="gelar_belakang">Gelar Belakang</label>
            <input
                type="text"
                id="gelar_belakang"
                name="gelar_belakang"
                value="{{ old('gelar_belakang', $profile?->gelar_belakang) }}"
                placeholder="Contoh: S.H., M.Kn."
                maxlength="255">
        </div>

        <!-- TEMPAT LAHIR -->
        <div class="form-group">
            <label for="tempat_lahir">Tempat Lahir</label>
            <input
                type="text"
                id="tempat_lahir"
                name="tempat_lahir"
                value="{{ old('tempat_lahir', $profile?->tempat_lahir) }}"
                placeholder="Masukkan tempat lahir"
                maxlength="255">
        </div>

        <!-- TANGGAL LAHIR -->
        <div class="form-group">
            <label for="tanggal_lahir">Tanggal Lahir</label>
            <input
                type="date"
                id="tanggal_lahir"
                name="tanggal_lahir"
                value="{{ old('tanggal_lahir', $profile?->tanggal_lahir ? \Illuminate\Support\Carbon::parse($profile->tanggal_lahir)->format('Y-m-d') : '') }}"
        </div>

        <!-- NIK -->
        <div class="form-group">
            <label for="nik">NIK / KTP</label>
            <input
                type="text"
                id="nik"
                name="nik"
                value="{{ old('nik', $profile?->nik) }}"
                inputmode="numeric"
                maxlength="16"
                pattern="[0-9]{16}"
                title="NIK harus terdiri dari 16 digit"
                placeholder="16 digit NIK">
        </div>

        <!-- NPWP -->
        <div class="form-group">
            <label for="npwp">NPWP</label>
            <input
                type="text"
                id="npwp"
                name="npwp"
                value="{{ old('npwp', $profile?->npwp) }}"
                inputmode="numeric"
                maxlength="16"
                pattern="[0-9]{15,16}"
                title="NPWP harus terdiri dari 15 atau 16 digit"
                placeholder="15 atau 16 digit NPWP">
        </div>

        <!-- NOMOR TELEPON -->
        <div class="form-group">
            <label for="nomor_telepon">Nomor Telepon</label>
            <input
                type="tel"
                id="nomor_telepon"
                name="nomor_telepon"
                value="{{ old('nomor_telepon', $profile?->nomor_telepon) }}"
                placeholder="Contoh: 081234567890">
        </div>

        <!-- EMAIL -->
        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $profile?->email) }}"
                placeholder="Masukkan alamat email">
        </div>

        <!-- UPLOAD KTP -->
        <div class="form-group form-full">
            <label for="ktp_file">Upload KTP</label>
            <input
                type="file"
                id="ktp_file"
                name="ktp_file"
                accept=".pdf,.jpg,.jpeg,.png">

            <small>
                Format: PDF, JPG, JPEG, PNG.
                Maksimal 5 MB.
            </small>
        </div>

    </div>
</div>

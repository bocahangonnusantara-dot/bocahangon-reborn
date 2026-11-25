<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\NotaryPpatCertificate;


class NotaryPpatProfile extends Model
{
    protected $table = 'notary_ppat_profiles';

    /*
    |--------------------------------------------------------------------------
    | FILLABLE DATA NOTARIS & PPAT
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'user_id',

        // 1. Identitas Pribadi
        'nama_lengkap',
        'gelar_depan',
        'gelar_belakang',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'npwp',
        'nomor_telepon',
        'email',

        // 2. Alamat Rumah
        'rumah_province_id',
        'rumah_regency_id',
        'rumah_district_id',
        'rumah_village_id',
        'alamat_rumah',
        'rumah_rt',
        'rumah_rw',
        'rumah_kode_pos',

        // 3. Alamat Kantor
        'kantor_province_id',
        'kantor_regency_id',
        'kantor_district_id',
        'kantor_village_id',
        'alamat_kantor',
        'kantor_rt',
        'kantor_rw',
        'kantor_kode_pos',
        'telepon_kantor',
        'email_kantor',

        // 4. SK Pengangkatan Notaris
        'notaris_nomor_sk',
        'notaris_tanggal_sk',
        'notaris_penerbit_sk',
        'notaris_province_id',
        'notaris_regency_id',
        'notaris_file_sk',

        // 5. Berita Acara Sumpah Notaris
        'notaris_nomor_ba_sumpah',
        'notaris_tanggal_sumpah',
        'notaris_pejabat_sumpah',
        'notaris_tempat_sumpah',
        'notaris_file_ba_sumpah',

        // 6. Masa Jabatan dan Perpanjangan SK Notaris
        'notaris_mulai_jabatan',
        'notaris_akhir_jabatan',
        'notaris_status_jabatan',
        'notaris_ada_perpanjangan',
        'notaris_nomor_sk_perpanjangan',
        'notaris_tanggal_sk_perpanjangan',
        'notaris_penerbit_sk_perpanjangan',
        'notaris_akhir_perpanjangan',
        'notaris_file_sk_perpanjangan',

        // 7. SK Notaris Pembuat Akta Koperasi (NPAK)
        'notaris_memiliki_npak',
        'notaris_npak_nomor_sk',
        'notaris_npak_tanggal_sk',
        'notaris_npak_penerbit_sk',
        'notaris_npak_status',
        'notaris_npak_file_sk',

        // 8. SK Pengangkatan PPAT
        'ppat_status_pengangkatan',
        'ppat_nomor_sk',
        'ppat_tanggal_sk',
        'ppat_penerbit_sk',
        'ppat_province_id',
        'ppat_regency_id',
        'ppat_mulai_jabatan',
        'ppat_file_sk',

        // 9. Berita Acara Sumpah PPAT
        'ppat_status_sumpah',
        'ppat_nomor_ba_sumpah',
        'ppat_tanggal_sumpah',
        'ppat_pejabat_sumpah',
        'ppat_tempat_sumpah',
        'ppat_file_ba_sumpah',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTING DATA
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            // 1. Identitas Pribadi
            'tanggal_lahir' => 'date',

            // 4. SK Pengangkatan Notaris
            'notaris_tanggal_sk' => 'date',

            // 5. Berita Acara Sumpah Notaris
            'notaris_tanggal_sumpah' => 'date',

            // 6. Masa Jabatan dan Perpanjangan SK Notaris
            'notaris_mulai_jabatan' => 'date',
            'notaris_akhir_jabatan' => 'date',
            'notaris_tanggal_sk_perpanjangan' => 'date',
            'notaris_akhir_perpanjangan' => 'date',

            // 7. SK NPAK
            'notaris_npak_tanggal_sk' => 'date',

            // 8. SK Pengangkatan PPAT
            'ppat_tanggal_sk' => 'date',
            'ppat_mulai_jabatan' => 'date',

            // 9. Berita Acara Sumpah PPAT
            'ppat_tanggal_sumpah' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI USER
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function certificates(): HasMany
{
    return $this->hasMany(
        NotaryPpatCertificate::class,
        'notary_ppat_profile_id'
    );
}
public function educations(): HasMany
{
    return $this->hasMany(
        NotaryPpatEducation::class,
        'notary_ppat_profile_id'
    );
}
public function workExperiences(): HasMany
{
    return $this->hasMany(
        NotaryPpatWorkExperience::class,
        'notary_ppat_profile_id'
    );
}
public function bankPartners(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(
        \App\Models\NotaryPpatBankPartner::class,
        'notary_ppat_profile_id'
    );
}
}

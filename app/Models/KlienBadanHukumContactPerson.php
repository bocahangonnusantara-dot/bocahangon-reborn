<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KlienBadanHukumContactPerson extends Model
{
    protected $table = 'klien_badan_hukum_contact_persons';

    protected $fillable = [
        'klien_badan_hukum_id',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'warga_negara',
        'pekerjaan',
        'province_id',
        'regency_id',
        'district_id',
        'village_id',
        'jalan',
        'rt',
        'rw',
        'kode_pos',
        'nik',
        'npwp',
        'email',
        'no_hp',
        'passport_nomor',
        'passport_negara',
        'passport_berlaku',
        'kitas_nomor',
        'kitas_negara',
        'kitas_berlaku',
        'dokumen_path',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'passport_berlaku' => 'date',
        'kitas_berlaku' => 'date',
    ];

    public function badanHukum(): BelongsTo
    {
        return $this->belongsTo(
            KlienBadanHukum::class,
            'klien_badan_hukum_id'
        );
    }
}

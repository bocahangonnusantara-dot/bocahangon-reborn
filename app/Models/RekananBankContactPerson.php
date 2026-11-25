<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekananBankContactPerson extends Model
{
    protected $table = 'rekanan_bank_contact_persons';

    protected $fillable = [
        'rekanan_bank_id',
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

    // Relasi ke Rekanan Bank/Lembaga Keuangan
    public function rekananBank(): BelongsTo
    {
        return $this->belongsTo(
            RekananBank::class,
            'rekanan_bank_id'
        );
    }
}

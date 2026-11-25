<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotaryPpatBankPartner extends Model
{
    protected $table = 'notary_ppat_bank_partners';

    protected $fillable = [
        'notary_ppat_profile_id',
        'jenis',
        'nama',
        'cabang',
        'nomor_pks',
        'status',
        'tanggal_mulai',
        'tanggal_akhir',
        'province_id',
        'regency_id',
        'pic',
        'telepon',
        'keterangan',
        'file_pks',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_akhir' => 'date',
            'province_id' => 'integer',
            'regency_id' => 'integer',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(
            NotaryPpatProfile::class,
            'notary_ppat_profile_id'
        );
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotaryPpatCertificate extends Model
{
    protected $table = 'notary_ppat_certificates';

    protected $fillable = [
        'notary_ppat_profile_id',
        'nama_kegiatan',
        'tanggal_kegiatan',
        'penyelenggara',
        'lokasi',
        'province_id',
        'regency_id',
        'jenis_kegiatan',
        'poin_notaris',
        'poin_ppat',
        'file_sertifikat',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'poin_notaris' => 'decimal:2',
            'poin_ppat' => 'decimal:2',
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

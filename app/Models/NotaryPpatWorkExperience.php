<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotaryPpatWorkExperience extends Model
{
    protected $table = 'notary_ppat_work_experiences';

    protected $fillable = [
        'notary_ppat_profile_id',
        'jenis',
        'instansi',
        'jabatan',
        'tanggal_mulai',
        'tanggal_selesai',
        'masih_bekerja',
        'province_id',
        'regency_id',
        'uraian',
        'file_pengalaman',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'masih_bekerja' => 'boolean',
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

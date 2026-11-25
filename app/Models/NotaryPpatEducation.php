<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotaryPpatEducation extends Model
{
    protected $table = 'notary_ppat_educations';

    protected $fillable = [
        'notary_ppat_profile_id',
        'jenjang',
        'institusi',
        'fakultas',
        'jurusan',
        'gelar',
        'tahun_masuk',
        'tahun_lulus',
        'nomor_ijazah',
        'tanggal_ijazah',
        'province_id',
        'regency_id',
        'file_ijazah',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_ijazah' => 'date',
            'tahun_masuk' => 'integer',
            'tahun_lulus' => 'integer',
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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    use SoftDeletes;

    protected $table = 'employees';

    protected $fillable = [
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'kewarganegaraan',
        'pekerjaan',
        'nik',
        'npwp',
        'province_id',
        'regency_id',
        'district_id',
        'village_id',
        'jalan',
        'rt',
        'rw',
        'kode_pos',
        'no_hp',
        'email',
        'jabatan',
        'tanggal_masuk',
        'tanggal_keluar',
        'status',
        'keterangan',
        'foto',
        'file_cv',
        'file_ktp',
        'file_npwp',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_masuk' => 'date',
            'tanggal_keluar' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI WILAYAH INDONESIA
    |--------------------------------------------------------------------------
    */

    public function province(): BelongsTo
    {
        return $this->belongsTo(
            Province::class,
            'province_id'
        );
    }

    public function regency(): BelongsTo
    {
        return $this->belongsTo(
            Regency::class,
            'regency_id'
        );
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(
            District::class,
            'district_id'
        );
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(
            Village::class,
            'village_id'
        );
    }
}

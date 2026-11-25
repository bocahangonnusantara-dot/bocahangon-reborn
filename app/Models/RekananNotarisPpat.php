<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekananNotarisPpat extends Model
{
    protected $table = 'rekanan_notaris_ppats';

    protected $fillable = [
        'nama',

        // Wilayah kerja
        'wilayah_province_id',
        'wilayah_regency_id',

        // SK Notaris
        'sk_notaris_nomor',
        'sk_notaris_tanggal',

        // SK PPAT
        'sk_ppat_nomor',
        'sk_ppat_tanggal',

        // Alamat
        'province_id',
        'regency_id',
        'district_id',
        'village_id',
        'jalan',
        'rt',
        'rw',
        'kode_pos',

        // Kontak
        'no_telp',
        'email',
    ];

    protected $casts = [
        'sk_notaris_tanggal' => 'date',
        'sk_ppat_tanggal' => 'date',
    ];

    // Relasi wilayah kerja
    public function wilayahProvince()
    {
        return $this->belongsTo(
            Province::class,
            'wilayah_province_id'
        );
    }

    public function wilayahRegency()
    {
        return $this->belongsTo(
            Regency::class,
            'wilayah_regency_id'
        );
    }

    // Relasi alamat rekanan
    public function province()
    {
        return $this->belongsTo(
            Province::class,
            'province_id'
        );
    }

    public function regency()
    {
        return $this->belongsTo(
            Regency::class,
            'regency_id'
        );
    }

    public function district()
    {
        return $this->belongsTo(
            District::class,
            'district_id'
        );
    }

    public function village()
    {
        return $this->belongsTo(
            Village::class,
            'village_id'
        );
    }
}

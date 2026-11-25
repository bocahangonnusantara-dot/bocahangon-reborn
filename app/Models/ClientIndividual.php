<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientIndividual extends Model
{
    protected $table = 'client_individuals';

    protected $fillable = [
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
        'dokumen_path',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function regency()
    {
        return $this->belongsTo(Regency::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function village()
    {
        return $this->belongsTo(Village::class);
    }


}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NomorUrutTandaTerima extends Model
{
    protected $table = 'nomor_urut_tanda_terima';

    protected $fillable = [
        'tahun',
        'bulan',
        'nomor_terakhir',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'bulan' => 'integer',
        'nomor_terakhir' => 'integer',
    ];
}
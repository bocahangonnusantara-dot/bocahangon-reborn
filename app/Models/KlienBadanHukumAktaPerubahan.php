<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KlienBadanHukumAktaPerubahan extends Model
{
    protected $table = 'klien_badan_hukum_akta_perubahans';

    protected $fillable = [
        'klien_badan_hukum_id',
        'nomor_akta',
        'tanggal_akta',
        'nama_notaris',
        'province_id',
        'regency_id',
        'akta_file_path',
        'sk_nomor',
        'sk_tanggal',
        'sk_file_path',
        'sp_nomor',
        'sp_tanggal',
        'sp_file_path',
    ];

    public function klienBadanHukum(): BelongsTo
    {
        return $this->belongsTo(
            KlienBadanHukum::class,
            'klien_badan_hukum_id'
        );
    }
}

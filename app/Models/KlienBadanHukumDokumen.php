<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KlienBadanHukumDokumen extends Model
{
    protected $table = 'klien_badan_hukum_dokumens';

    protected $fillable = [
        'klien_badan_hukum_id',
        'jenis_dokumen',
        'nomor',
        'tanggal',
        'nama_notaris',
        'wilayah_kerja',
        'file_path',
    ];

    // Relasi ke data induk Klien Badan Hukum
    public function klienBadanHukum(): BelongsTo
    {
        return $this->belongsTo(
            KlienBadanHukum::class,
            'klien_badan_hukum_id'
        );
    }
}

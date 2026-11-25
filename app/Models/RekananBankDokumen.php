<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekananBankDokumen extends Model
{
    protected $table = 'rekanan_bank_dokumens';

    protected $fillable = [
        'rekanan_bank_id',
        'jenis_dokumen',
        'nomor',
        'tanggal',
        'nama_notaris',
        'wilayah_kerja',
        'file_path',
    ];

    // Relasi ke data induk Rekanan Bank/Lembaga Keuangan
    public function rekananBank(): BelongsTo
    {
        return $this->belongsTo(
            RekananBank::class,
            'rekanan_bank_id'
        );
    }
}

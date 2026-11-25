<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekananBankAktaPerubahan extends Model
{
    protected $table = 'rekanan_bank_akta_perubahans';

    protected $fillable = [
        'rekanan_bank_id',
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

    // Relasi ke Rekanan Bank/Lembaga Keuangan
    public function rekananBank(): BelongsTo
    {
        return $this->belongsTo(
            RekananBank::class,
            'rekanan_bank_id'
        );
    }
}

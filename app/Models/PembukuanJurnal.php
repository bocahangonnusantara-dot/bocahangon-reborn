<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembukuanJurnal extends Model
{
    protected $table = 'pembukuan_jurnal';

    protected $fillable = [
        'transaksi_id',
        'akun_id',
        'urutan',
        'debit',
        'kredit',
        'keterangan',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'debit' => 'decimal:2',
        'kredit' => 'decimal:2',
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(
            PembukuanTransaksi::class,
            'transaksi_id'
        );
    }

    public function akun(): BelongsTo
    {
        return $this->belongsTo(
            PembukuanAkun::class,
            'akun_id'
        );
    }
}
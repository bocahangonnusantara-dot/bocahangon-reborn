<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderPekerjaanPajak extends Model
{
    protected $table = 'order_pekerjaan_pajak';

    protected $fillable = [

        // RELASI DENGAN ORDER PEKERJAAN

        'order_pekerjaan_id',


        // HUBUNGAN DENGAN OBJEK

        'objek_uuid',


        // JENIS PAJAK

        'jenis_pajak',
        'jenis_layanan_pajak',


        // DASAR PERHITUNGAN PAJAK

        'dasar_pengenaan',
        'tarif',
        'npoptkp',
        'nilai_kena_pajak',


        // RIWAYAT PEROLEHAN HAK

        'pernah_memperoleh_hak',


        // PARAMETER APHB

        'jumlah_ahli_waris',
        'jumlah_penerima_hak',
        'sisa_ahli_waris',


        // HASIL PERHITUNGAN PAJAK

        'jumlah',

    ];

    protected $casts = [
        'order_pekerjaan_id' => 'integer',
        'dasar_pengenaan' => 'decimal:2',
        'tarif' => 'decimal:4',
        'npoptkp' => 'decimal:2',
        'nilai_kena_pajak' => 'decimal:2',
        'jumlah_ahli_waris' => 'integer',
        'jumlah_penerima_hak' => 'integer',
        'sisa_ahli_waris' => 'integer',
        'jumlah' => 'decimal:2',
    ];


    // RELASI DENGAN ORDER PEKERJAAN

    public function orderPekerjaan(): BelongsTo
    {
        return $this->belongsTo(
            OrderPekerjaan::class,
            'order_pekerjaan_id'
        );
    }
}
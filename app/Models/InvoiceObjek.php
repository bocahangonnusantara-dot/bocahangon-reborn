<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceObjek extends Model
{
    protected $table = 'invoice_objek';


    /* =========================================
       KOLOM YANG DAPAT DIISI
    ========================================= */

    protected $fillable = [

        // Relasi Invoice
        'invoice_id',

        // Identitas Objek
        'objek_uuid',

        // Data Objek
        'alas_hak',
        'nomor',
        'pemegang_hak',

        'luas_tanah',
        'luas_bangunan',

        'njop',
        'nilai_transaksi',

        // Lokasi Objek
        'lokasi',

        'provinsi_id',
        'provinsi_nama',

        'kabupaten_id',
        'kabupaten_nama',

        'kecamatan_id',
        'kecamatan_nama',

        'kelurahan_id',
        'kelurahan_nama',

        // Urutan Objek
        'urutan',

    ];


    /* =========================================
       FORMAT DATA
    ========================================= */

    protected $casts = [

        'luas_tanah' => 'decimal:2',
        'luas_bangunan' => 'decimal:2',

        'njop' => 'decimal:2',
        'nilai_transaksi' => 'decimal:2',

        'urutan' => 'integer',

    ];


    /* =========================================
       RELASI DENGAN INVOICE
    ========================================= */

    public function invoice()
    {
        return $this->belongsTo(
            Invoice::class,
            'invoice_id'
        );
    }
}

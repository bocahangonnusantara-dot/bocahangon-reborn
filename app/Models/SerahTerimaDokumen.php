<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SerahTerimaDokumen extends Model
{
    use SoftDeletes;

    protected $table = 'serah_terima_dokumen';

    protected $fillable = [
        'serah_terima_id',
        'tanda_terima_dokumen_id',
        'master_dokumen_id',
        'sumber_dokumen',
        'nama_dokumen',
        'nomor_dokumen',
        'atas_nama',
        'jenis_dokumen',
        'jumlah',
        'satuan',
        'keterangan',
        'urutan',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'urutan' => 'integer',
        'deleted_at' => 'datetime',
    ];


    /*
    |--------------------------------------------------------------------------
    | 01. RELASI SERAH TERIMA
    |--------------------------------------------------------------------------
    */

    public function serahTerima(): BelongsTo
    {
        return $this->belongsTo(
            SerahTerima::class,
            'serah_terima_id'
        )->withTrashed();
    }


    /*
    |--------------------------------------------------------------------------
    | 02. RELASI MASTER DOKUMEN
    |--------------------------------------------------------------------------
    */

    public function masterDokumen(): BelongsTo
    {
        return $this->belongsTo(
            MasterDokumen::class,
            'master_dokumen_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 03. RELASI DOKUMEN TANDA TERIMA
    |--------------------------------------------------------------------------
    */

    public function tandaTerimaDokumen(): BelongsTo
    {
        return $this->belongsTo(
            TandaTerimaDokumen::class,
            'tanda_terima_dokumen_id'
        )->withTrashed();
    }
}
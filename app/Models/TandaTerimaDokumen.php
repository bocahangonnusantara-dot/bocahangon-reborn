<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TandaTerimaDokumen extends Model
{
    use SoftDeletes;

    protected $table = 'tanda_terima_dokumen';

    protected $fillable = [
    'tanda_terima_id',
    'master_dokumen_id',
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


    // RELASI DENGAN TANDA TERIMA

    public function tandaTerima(): BelongsTo
    {
        return $this->belongsTo(
            TandaTerima::class,
            'tanda_terima_id'
        )->withTrashed();
    }
    // RELASI DENGAN MASTER DOKUMEN

public function masterDokumen(): BelongsTo
{
    return $this->belongsTo(
        MasterDokumen::class,
        'master_dokumen_id'
    );
}
/*
|--------------------------------------------------------------------------
| RELASI DOKUMEN SERAH TERIMA
|--------------------------------------------------------------------------
*/

public function serahTerimaDokumen(): HasMany
{
    return $this->hasMany(
        SerahTerimaDokumen::class,
        'tanda_terima_dokumen_id'
    );
}
}
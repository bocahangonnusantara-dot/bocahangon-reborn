<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
final class PekerjaanProgresRiwayat extends Model {
    protected $table = 'pekerjaan_progres_riwayat';
    protected $guarded = ['*'];
    public $timestamps = false;
    protected $casts = ['data_sebelum'=>'array','data_sesudah'=>'array','version'=>'integer','created_at'=>'datetime'];
    public function progres() { return $this->belongsTo(PekerjaanProgres::class,'pekerjaan_progres_id'); }
}
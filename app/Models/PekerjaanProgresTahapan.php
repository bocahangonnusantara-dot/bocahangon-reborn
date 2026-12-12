<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
final class PekerjaanProgresTahapan extends Model {
    protected $table = 'pekerjaan_progres_tahapan';
    protected $guarded = ['*'];
    protected $casts = ['bobot'=>'integer','urutan'=>'integer','selesai_at'=>'datetime'];
    public function progres() { return $this->belongsTo(PekerjaanProgres::class,'pekerjaan_progres_id'); }
}
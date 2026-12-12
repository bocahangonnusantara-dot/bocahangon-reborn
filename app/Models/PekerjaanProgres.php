<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
final class PekerjaanProgres extends Model {
    protected $table = 'pekerjaan_progres';
    protected $guarded = ['*'];
    protected $casts = ['persentase'=>'integer','version'=>'integer','tanggal_mulai'=>'datetime','target_selesai'=>'date','tanggal_selesai'=>'datetime'];
    public function orderPekerjaan() { return $this->belongsTo(OrderPekerjaan::class,'order_pekerjaan_id'); }
    public function layananPekerjaan() { return $this->belongsTo(OrderPekerjaanLayanan::class,'order_pekerjaan_layanan_id'); }
    public function tahapan() { return $this->hasMany(PekerjaanProgresTahapan::class,'pekerjaan_progres_id')->orderBy('urutan'); }
    public function riwayat() { return $this->hasMany(PekerjaanProgresRiwayat::class,'pekerjaan_progres_id')->orderBy('version'); }
}
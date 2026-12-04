<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Peraturan extends Model {
 use \Illuminate\Database\Eloquent\SoftDeletes;
 protected $table='peraturan';
 protected $fillable=['jenis_peraturan','nomor','tahun','judul','instansi_penerbit','tanggal_penetapan','tanggal_pengundangan','tanggal_berlaku','url_sumber','kata_kunci','catatan_internal'];
 public function kategori(){ return $this->belongsToMany(PeraturanKategori::class,'peraturan_kategori_relasi','peraturan_id','kategori_id'); }
}

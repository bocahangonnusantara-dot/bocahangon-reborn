<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PeraturanKategori extends Model {
 protected $table = 'peraturan_kategori';
 protected $fillable = ['nama','deskripsi','urutan','aktif'];
 protected $casts = ['aktif'=>'boolean','urutan'=>'integer'];
 public function peraturan(){ return $this->belongsToMany(Peraturan::class,'peraturan_kategori_relasi','kategori_id','peraturan_id'); }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PembukuanSptTahunan extends Model {
 protected $table = 'pembukuan_spt_tahunan';
 protected $fillable = ['user_id','tahun_pajak','metode'];
 protected $casts = ['arsip_final'=>'array','snapshot'=>'array','bruto'=>'decimal:2','pph_terutang'=>'decimal:2','kredit_pajak'=>'decimal:2','selisih_pajak'=>'decimal:2'];
}

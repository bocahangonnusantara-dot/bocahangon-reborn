<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PembukuanSlipGaji extends Model {
 protected $table='pembukuan_slip_gaji';
 protected $guarded=['id'];
 protected $casts=['alokasi_kasbon'=>'array','snapshot_pembayaran'=>'array'];
 public function getNomorSlipAttribute(): string {
 $romawi=[1=>'I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
 return sprintf('%05d/SG/%s/%04d',$this->id,$romawi[(int)$this->bulan],$this->tahun);
 }
 public function employee(){return $this->belongsTo(Employee::class)->withTrashed();}
}

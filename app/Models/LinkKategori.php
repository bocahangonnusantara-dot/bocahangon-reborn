<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LinkKategori extends Model { protected $table='link_kategori'; protected $guarded=['id','user_id']; protected $casts=['aktif'=>'boolean']; }

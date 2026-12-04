<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LinkWebsite extends Model { protected $table='link_website'; protected $guarded=['id','user_id']; protected $casts=['aktif'=>'boolean']; }

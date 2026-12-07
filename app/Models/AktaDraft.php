<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
final class AktaDraft extends Model {
 protected $table = 'akta_drafts';
 protected $guarded = ['*'];
 protected $casts = ['data_formulir'=>'array'];
}
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
final class AktaDocument extends Model {
 protected $table = 'akta_documents';
 protected $guarded = ['*'];
 public function draft() { return $this->belongsTo(AktaDraft::class,'akta_draft_id'); }
}

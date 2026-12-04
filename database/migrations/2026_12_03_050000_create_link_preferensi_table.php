<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('link_preferensi',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained('users')->cascadeOnDelete();$t->foreignId('link_id')->constrained('link_website')->cascadeOnDelete();$t->boolean('hidden')->default(false);$t->boolean('favorite')->default(false);$t->json('override_data')->nullable();$t->timestamps();$t->unique(['user_id','link_id']);});}
 public function down():void {Schema::dropIfExists('link_preferensi');}
};

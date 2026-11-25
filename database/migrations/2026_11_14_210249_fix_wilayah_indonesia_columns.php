<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('regencies', function (Blueprint $table) {
            $table->unsignedBigInteger('province_id')->nullable();
            $table->string('name')->nullable();
            $table->index('province_id');
        });

        Schema::table('districts', function (Blueprint $table) {
            $table->unsignedBigInteger('regency_id')->nullable();
            $table->string('name')->nullable();
            $table->index('regency_id');
        });

        Schema::table('villages', function (Blueprint $table) {
            $table->unsignedBigInteger('district_id')->nullable();
            $table->string('name')->nullable();
            $table->index('district_id');
        });
    }

    public function down(): void
    {
        Schema::table('villages', function (Blueprint $table) {
            $table->dropIndex(['district_id']);
            $table->dropColumn(['district_id', 'name']);
        });

        Schema::table('districts', function (Blueprint $table) {
            $table->dropIndex(['regency_id']);
            $table->dropColumn(['regency_id', 'name']);
        });

        Schema::table('regencies', function (Blueprint $table) {
            $table->dropIndex(['province_id']);
            $table->dropColumn(['province_id', 'name']);
        });
    }
};

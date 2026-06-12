<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('kategori')->after('user_id');
            $table->string('judul')->after('kategori');
            $table->text('deskripsi')->after('judul');
            $table->string('skill_tags')->after('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'judul', 'deskripsi', 'skill_tags']);
        });
    }
};
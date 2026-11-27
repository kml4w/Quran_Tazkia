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
        Schema::create('tafsirs', function (Blueprint $table) {
            $table->id();
            $table->integer('surah_id');
            $table->integer('ayah_number');
            $table->string('tafsir_key');
            $table->string('language', 10)->default('id');
            $table->string('author_name')->nullable();
            $table->longText('text');
            $table->timestamps();

            $table->unique(['surah_id', 'ayah_number', 'tafsir_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tafsirs');
    }
};

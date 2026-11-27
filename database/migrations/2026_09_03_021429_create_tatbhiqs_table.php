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
        Schema::create('tatbhiqs', function (Blueprint $table) {
            $table->id();
            $table->integer('surah_id');
            $table->integer('ayah_number');
            $table->string('tatbhiq_key');
            $table->string('author_name')->nullable();
            $table->string('title')->nullable();
            $table->json('points');
            $table->timestamps();

            $table->unique(['surah_id', 'ayah_number', 'tatbhiq_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tatbhiqs');
    }
};

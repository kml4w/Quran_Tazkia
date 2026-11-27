<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hafalans', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->integer('surah_id');
            $table->integer('ayah_number');
            $table->timestamps();

            // A user can only memorize a specific ayah once
            $table->unique(['user_id', 'surah_id', 'ayah_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hafalans');
    }
};

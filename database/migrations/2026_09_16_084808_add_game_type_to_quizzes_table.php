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
        Schema::table('quizzes', function (Blueprint $table) {
            $table->string('game_type')->default('tajwid')->after('icon'); // tajwid | mufradat | tebak_ayat
            $table->string('tajwid_topic')->nullable()->after('game_type');  // e.g. "Izhar Halqi"
            $table->integer('surah_id')->nullable()->after('tajwid_topic');  // 1-114
            $table->string('surah_name')->nullable()->after('surah_id');     // "Al-Fatihah"
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn(['game_type', 'tajwid_topic', 'surah_id', 'surah_name']);
        });
    }
};

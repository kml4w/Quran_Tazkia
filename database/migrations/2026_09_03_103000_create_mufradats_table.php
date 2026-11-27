<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mufradats', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('surah_id');
            $table->unsignedSmallInteger('ayah_number');
            $table->string('kata_arab');
            $table->string('transliterasi')->nullable();
            $table->string('arti_indonesia');
            $table->unsignedSmallInteger('level')->default(1);
            $table->timestamps();
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->unsignedSmallInteger('level_required')->default(1)->after('category');
            $table->string('type')->default('materi')->after('level_required'); // 'materi' or 'mufradat_api'
            $table->string('icon')->nullable()->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn(['level_required', 'type', 'icon']);
        });
        Schema::dropIfExists('mufradats');
    }
};

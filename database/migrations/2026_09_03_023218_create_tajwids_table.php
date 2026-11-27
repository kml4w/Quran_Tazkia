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
        Schema::create('tajwids', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('category_color')->default('blue');
            $table->integer('order_num')->default(1);
            $table->string('rule_number')->nullable();
            $table->string('rule_name');
            $table->text('description');
            $table->string('huruf_title')->nullable();
            $table->text('huruf_arabic')->nullable();
            $table->string('contoh_title')->nullable();
            $table->text('contoh_arabic')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tajwids');
    }
};

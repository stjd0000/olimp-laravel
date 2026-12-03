<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Таблица богов Древней Греции.
     * Все поля названы в snake_case в нижнем регистре.
     */
    public function up(): void
    {
        Schema::create('gods', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('epithet');
            $table->text('description');
            $table->text('details');
            $table->string('symbols')->nullable();
            $table->date('festival_date');
            $table->string('image')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gods');
    }
};

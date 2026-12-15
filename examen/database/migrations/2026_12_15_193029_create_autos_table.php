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
        Schema::create('autos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('marca', 50);
            $table->string('modelo', 100);
            $table->integer('anio');
            $table->decimal('precio', 10, 2);
            $table->string('trasmision')->comment('manual o automatico');
            $table->enum('estado', ['disponible', 'vendido'])->default('disponible');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autos');
    }
};


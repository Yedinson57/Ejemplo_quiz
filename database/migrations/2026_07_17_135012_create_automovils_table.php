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
        Schema::create('automovils', function (Blueprint $table) {
            $table->id();
            $table->String('marca');
            $table->String('modelo');
            $table->String('cilindraje');

            $table->unsignedBigInteger('concesionario_id')->nullable();

            $table->foreign('concesionario_id')
                ->references('id')
                ->on('concesionarios')
                ->onDelete('set null')
                ->onUpdate('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('automovils');
    }
};

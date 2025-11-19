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
        Schema::create('comidas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nome', 150); 
            $table->integer('tempo_preparo_minutos')->nullable(); 
            $table->text('ingredientes'); 
            $table->boolean('eh_vegetariana')->default(false);
            $table->decimal('custo_estimado', 8, 2)->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comidas');
    }
};

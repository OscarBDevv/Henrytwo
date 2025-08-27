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
        Schema::create('lotes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('producto_id');
            $table->foreign('producto_id')->references('id')->on('productos')->onDelete('cascade');
            $table->string('session_id');

            $table->unsignedBigInteger('empresa_id');

            $table->string('codigo_lote');
            $table->date('fecha_vencimiento')->nullable();
            $table->integer('unidades_por_caja')->default(1);
            $table->integer('cantidad_cajas')->default(0);
            $table->integer('cantidad_unidades')->default(0);
            $table->boolean('estado')->default(false);
            

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};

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
        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_tenant')->nullable();
            $table->string('tipo_servicio', 30);
            $table->string('nombre_servicio', 30);
            $table->string('descripcion_servicio',30);
            $table->json('imagen_servicio');
            $table->float('precio');
            $table->float('descuento');
            $table->softDeletes();
            $table->timestamps();


            $table->foreign('id_tenant')->references('id')->on('tenants')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicios');
    }
};

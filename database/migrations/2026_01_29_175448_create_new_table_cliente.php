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
        Schema::create('Clientes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_tenant')->nullable();
            $table->string('nombre_cliente',30);
            $table->string('apellido_cliente',30);
            $table->string('mail_cliente',30);
            $table->string('telefono_cliente',30);
            $table->string('direccion_cliente',30);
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
        Schema::dropIfExists('Clientes');
    }
};

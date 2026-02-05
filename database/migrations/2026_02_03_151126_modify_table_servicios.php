<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
    Schema::table('servicios', function (Blueprint $table) {
            $table->json('imagen_servicio')->nullable()->change();
            $table->float('descuento')->nullable()->change();
        });
    }

    public function down(): void
    {
        //
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // ID autoincremental, clave primaria
            $table->string('name'); // Nombre del producto (cadena de texto)
            $table->text('description')->nullable(); // Descripción, puede ser nula
            $table->decimal('price', 8, 2); // Precio, con 8 dígitos en total y 2 decimales
            $table->timestamps(); // Campos `created_at` y `updated_at` (automáticos)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

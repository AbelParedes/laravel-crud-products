<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('extinguishers', function (Blueprint $table) {
            $table->id();
            $table->string('serial_number')->unique(); // Número de serie único
            $table->string('type'); // Ej: PQS, CO2, Agua, etc.
            $table->string('capacity'); // Ej: 6 Kg, 9 Kg, 5 L
            $table->string('location')->nullable(); // Ej: Oficina 101, Almacén
            $table->date('last_inspection_date')->nullable(); // Fecha de última inspección
            $table->date('next_inspection_date')->nullable(); // Fecha de próxima inspección
            $table->date('manufacture_date')->nullable(); // Fecha de fabricación
            $table->string('status')->default('Operativo'); // Ej: Operativo, Recarga, Fuera de servicio
            $table->text('notes')->nullable(); // Observaciones
            $table->timestamps(); // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('extinguishers');
    }
};

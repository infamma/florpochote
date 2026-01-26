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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            
            // Datos del cliente
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();

            // Detalles generales de la reserva
            $table->string('service_type');
            $table->date('reservation_date')->nullable();
            $table->string('estimated_arrival_time')->nullable();
            $table->integer('number_of_people')->nullable();
            
            // Columna JSON para detalles específicos del servicio
            $table->json('details')->nullable();

            // Estado y comentarios
            $table->string('status')->default('pending');
            $table->text('customer_comments')->nullable();

            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};

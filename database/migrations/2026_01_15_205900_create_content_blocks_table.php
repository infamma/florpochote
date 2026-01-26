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
        Schema::create('content_blocks', function (Blueprint $table) {
            $table->id();
            
            // 1. Clave foránea para la página a la que pertenece el bloque
            $table->foreignId('page_id')->constrained()->onDelete('cascade');

            // 2. El tipo de bloque (heading, text, image, etc.)
            $table->string('type');

            // 3. El contenido del bloque, almacenado como JSON para flexibilidad
            $table->json('content');

            // 4. Un número para determinar el orden de los bloques en la página
            $table->unsignedInteger('order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_blocks');
    }
};

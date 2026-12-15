<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reserves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('espai_id')->constrained('espais')->restrictOnDelete();
            $table->string('codi', 8)->unique();            // per al QR i per buscar-la ràpid
            $table->dateTime('inici');
            $table->dateTime('fi');
            $table->string('motiu', 200);
            $table->string('estat', 20)->default('confirmada'); // App\Enums\EstatReserva
            $table->timestamps();

            // La consulta de solapament filtra per aquestes tres columnes (apunts, secció 8.2)
            $table->index(['espai_id', 'inici', 'fi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reserves');
    }
};
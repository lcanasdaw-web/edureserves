Schema::create('material_reserva', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained('materials')->cascadeOnDelete();
            $table->foreignId('reserva_id')->constrained('reserves')->cascadeOnDelete();
            $table->unsignedSmallInteger('quantitat')->default(1);
            $table->timestamps();

            $table->unique(['material_id', 'reserva_id']);
        });
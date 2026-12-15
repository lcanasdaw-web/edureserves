Schema::create('espais', function (Blueprint $table) {
            $table->id();
            $table->string('codi', 10)->unique();          // B-2.04
            $table->string('nom', 80);                      // Aula 2.04
            $table->string('tipus', 20);                    // App\Enums\TipusEspai
            $table->unsignedSmallInteger('capacitat');
            $table->boolean('nomes_professorat')->default(false);
            $table->boolean('actiu')->default(true);
            $table->timestamps();
        });
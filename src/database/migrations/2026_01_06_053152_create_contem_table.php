<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contem', function (Blueprint $table) {
            $table->integer('idProva');
            $table->integer('idQuestao');
            $table->decimal('pontuacao', 8, 2)->nullable();

            $table->primary(['idProva', 'idQuestao']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contem');
    }
};

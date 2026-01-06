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
        Schema::create('ALTERNATIVA', function (Blueprint $table) {
            $table->integer('idAlternativa', true);
            $table->text('descricao')->nullable();
            $table->integer('idQuestao')->index('idquestao');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ALTERNATIVA');
    }
};

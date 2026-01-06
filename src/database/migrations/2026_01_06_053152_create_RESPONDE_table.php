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
        Schema::create('RESPONDE', function (Blueprint $table) {
            $table->bigInteger('cpf');
            $table->integer('idQuestao')->index('responde_questao_fk');
            $table->integer('resposta')->nullable();
            $table->date('dataHoraResposta')->nullable();

            $table->primary(['cpf', 'idQuestao']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('RESPONDE');
    }
};

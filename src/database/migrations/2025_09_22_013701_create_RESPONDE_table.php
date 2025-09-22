<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RESPONDE', function (Blueprint $table) {
            $table->bigInteger('cpf');
            $table->integer('idQuestao')->index('RESPONDE_QUESTAO_FK');
            $table->integer('resposta')->nullable();
            $table->date('dataHoraResposta')->nullable();

            $table->primary(['cpf', 'idQuestao']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RESPONDE');
    }
};

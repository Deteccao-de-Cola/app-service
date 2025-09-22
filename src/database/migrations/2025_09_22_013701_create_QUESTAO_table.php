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
        Schema::create('QUESTAO', function (Blueprint $table) {
            $table->integer('idQuestao', true);
            $table->string('nome')->nullable();
            $table->text('descricao')->nullable();
            $table->integer('opcaoCorreta')->nullable();
            $table->integer('idProva')->nullable()->index('idProva');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('QUESTAO');
    }
};

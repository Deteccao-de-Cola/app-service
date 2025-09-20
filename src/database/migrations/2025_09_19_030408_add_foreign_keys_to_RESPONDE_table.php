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
        Schema::table('RESPONDE', function (Blueprint $table) {
            $table->foreign(['idQuestao'], 'RESPONDE_QUESTAO_FK')->references(['idQuestao'])->on('QUESTAO')->onUpdate('NO ACTION')->onDelete('CASCADE');
            $table->foreign(['cpf'], 'RESPONDE_users_FK')->references(['cpf'])->on('users')->onUpdate('NO ACTION')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('RESPONDE', function (Blueprint $table) {
            $table->dropForeign('RESPONDE_QUESTAO_FK');
            $table->dropForeign('RESPONDE_users_FK');
        });
    }
};

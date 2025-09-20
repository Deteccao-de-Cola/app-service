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
        Schema::table('ALTERNATIVA', function (Blueprint $table) {
            $table->foreign(['idQuestao'], 'ALTERNATIVA_ibfk_1')->references(['idQuestao'])->on('QUESTAO')->onUpdate('NO ACTION')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ALTERNATIVA', function (Blueprint $table) {
            $table->dropForeign('ALTERNATIVA_ibfk_1');
        });
    }
};

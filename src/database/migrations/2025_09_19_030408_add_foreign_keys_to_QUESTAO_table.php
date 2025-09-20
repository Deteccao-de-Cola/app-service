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
        Schema::table('QUESTAO', function (Blueprint $table) {
            $table->foreign(['idProva'], 'QUESTAO_ibfk_1')->references(['idProva'])->on('PROVA')->onUpdate('NO ACTION')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('QUESTAO', function (Blueprint $table) {
            $table->dropForeign('QUESTAO_ibfk_1');
        });
    }
};

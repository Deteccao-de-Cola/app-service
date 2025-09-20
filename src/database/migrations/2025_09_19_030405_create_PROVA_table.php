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
        Schema::create('PROVA', function (Blueprint $table) {
            $table->integer('idProva', true);
            $table->string('titulo', 100);
            $table->integer('tempoMaximo')->nullable();
            $table->date('dataHoraAplicacao')->nullable();
            $table->dateTime('dataHoraInicio')->nullable();
            $table->dateTime('dataHoraFim')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('PROVA');
    }
};

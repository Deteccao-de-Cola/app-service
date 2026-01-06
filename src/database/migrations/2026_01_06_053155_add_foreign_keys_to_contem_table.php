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
        Schema::table('contem', function (Blueprint $table) {
            $table->foreign(['idProva'], 'contem_ibfk_1')->references(['idProva'])->on('PROVA')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['idQuestao'], 'contem_ibfk_2')->references(['idQuestao'])->on('QUESTAO')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contem', function (Blueprint $table) {
            $table->dropForeign('contem_ibfk_1');
            $table->dropForeign('contem_ibfk_2');
        });
    }
};

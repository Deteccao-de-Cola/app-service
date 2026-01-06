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
        Schema::table('ALTERNATIVA', function (Blueprint $table) {
            $table->foreign(['idQuestao'], 'ALTERNATIVA_ibfk_1')->references(['idQuestao'])->on('QUESTAO')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ALTERNATIVA', function (Blueprint $table) {
            $table->dropForeign('ALTERNATIVA_ibfk_1');
        });
    }
};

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
        Schema::table('RESPONDE', function (Blueprint $table) {
            $table->foreign(['idQuestao'], 'RESPONDE_QUESTAO_FK')->references(['idQuestao'])->on('QUESTAO')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['cpf'], 'RESPONDE_users_FK')->references(['cpf'])->on('users')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('RESPONDE', function (Blueprint $table) {
            $table->dropForeign('RESPONDE_QUESTAO_FK');
            $table->dropForeign('RESPONDE_users_FK');
        });
    }
};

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
        Schema::create('QUESTAO', function (Blueprint $table) {
            $table->integer('idQuestao', true);
            $table->string('nome')->nullable();
            $table->text('descricao')->nullable();
            $table->integer('opcaoCorreta')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('QUESTAO');
    }
};

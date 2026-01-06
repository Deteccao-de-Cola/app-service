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
        Schema::create('respostas_lake', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('source_id')->index('lake_source_respostas_fk');
            $table->integer('contest_id')->nullable()->default(0);
            $table->dateTime('respondida_em');
            $table->integer('item_id')->index('idx_item_id');
            $table->string('resposta_usuario')->nullable();
            $table->integer('user_id')->index('idx_user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respostas_lake');
    }
};

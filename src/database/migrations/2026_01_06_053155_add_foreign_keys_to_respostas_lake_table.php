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
        Schema::table('respostas_lake', function (Blueprint $table) {
            $table->foreign(['source_id'], 'lake_source_respostas_fk')->references(['id'])->on('lake_source')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('respostas_lake', function (Blueprint $table) {
            $table->dropForeign('lake_source_respostas_fk');
        });
    }
};

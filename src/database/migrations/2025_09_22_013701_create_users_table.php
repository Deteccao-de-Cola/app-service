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
        Schema::create('users', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->string('apelido', 60)->nullable();
            $table->bigInteger('cpf')->nullable()->unique();
            $table->date('dataNascimento')->nullable();
            $table->decimal('status', 1, 0)->nullable()->default(1);
            $table->string('lastIpAddress', 46)->nullable();
            $table->string('fotoPerfil', 120)->nullable();
            $table->bigInteger('telefone')->nullable();
            $table->string('schoolSufix')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};

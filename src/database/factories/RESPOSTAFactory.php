<?php

namespace Database\Factories;

use App\Models\APLICACAO_PROVA;
use App\Models\RESPOSTA;
use App\Models\User;
use App\Models\QUESTAO;
use Illuminate\Database\Eloquent\Factories\Factory;

class RESPOSTAFactory extends Factory
{
    protected $model = RESPOSTA::class;

    public function definition(): array
    {
        return [
            'cpf' => User::factory(),
            'idQuestao' => QUESTAO::factory(),
            'idAplicacao' => APLICACAO_PROVA::factory(),
            'resposta' => $this->faker->numberBetween(1, 4),
            'dataHoraResposta' => $this->faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d H:i:s'),
        ];
    }
}

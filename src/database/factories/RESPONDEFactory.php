<?php

namespace Database\Factories;

use App\Models\RESPONDE;
use App\Models\User;
use App\Models\QUESTAO;
use App\Models\PROVA;
use Illuminate\Database\Eloquent\Factories\Factory;

class RESPONDEFactory extends Factory
{
    protected $model = RESPONDE::class;

    public function definition(): array
    {
        return [
            'cpf' => User::factory(),
            'idQuestao' => QUESTAO::factory(),
            'idProva' => PROVA::factory(),
            'resposta' => $this->faker->numberBetween(1, 4),
            'dataHoraResposta' => $this->faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d H:i:s'),
        ];
    }
}

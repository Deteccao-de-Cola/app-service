<?php

namespace Database\Factories;

use App\Models\Responde;
use App\Models\User;
use App\Models\Questao;
use Illuminate\Database\Eloquent\Factories\Factory;

class RESPONDEFactory extends Factory
{
    protected $model = Responde::class;

    public function definition(): array
    {
        return [
            'cpf' => User::factory(),
            'idQuestao' => Questao::factory(),
            'resposta' => $this->faker->numberBetween(1, 4),
            'dataHoraResposta' => $this->faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d H:i:s'),
        ];
    }
}

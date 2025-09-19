<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\RESPONDE;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\RESPONDE>
 */
final class RESPONDEFactory extends Factory
{
    /**
    * The name of the factory's corresponding model.
    *
    * @var string
    */
    protected $model = RESPONDE::class;

    /**
    * Define the model's default state.
    *
    * @return array
    */
    public function definition(): array
    {
        return [
            'cpf' => \App\Models\User::factory(),
            'idQuestao' => \App\Models\QUESTAO::factory(),
            'resposta' => fake()->optional()->randomNumber(),
            'dataHoraResposta' => fake()->optional()->date(),
        ];
    }
}

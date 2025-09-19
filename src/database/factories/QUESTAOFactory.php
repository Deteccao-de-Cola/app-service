<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\QUESTAO;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\QUESTAO>
 */
final class QUESTAOFactory extends Factory
{
    /**
    * The name of the factory's corresponding model.
    *
    * @var string
    */
    protected $model = QUESTAO::class;

    /**
    * Define the model's default state.
    *
    * @return array
    */
    public function definition(): array
    {
        return [
            'nome' => fake()->optional()->word,
            'descricao' => fake()->optional()->text,
            'opcaoCorreta' => fake()->optional()->randomNumber(),
            'idProva' => \App\Models\PROVA::factory(),
        ];
    }
}

<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ALTERNATIVA;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\ALTERNATIVA>
 */
final class ALTERNATIVAFactory extends Factory
{
    /**
    * The name of the factory's corresponding model.
    *
    * @var string
    */
    protected $model = ALTERNATIVA::class;

    /**
    * Define the model's default state.
    *
    * @return array
    */
    public function definition(): array
    {
        return [
            'descricao' => fake()->optional()->text,
            'idQuestao' => \App\Models\QUESTAO::factory(),
        ];
    }
}

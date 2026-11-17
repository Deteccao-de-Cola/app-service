<?php

namespace Database\Factories;

use App\Models\PROVA;
use Illuminate\Database\Eloquent\Factories\Factory;

class PROVAFactory extends Factory
{
    protected $model = PROVA::class;

    public function definition(): array
    {
        return [
            'titulo'              => $this->faker->unique()->sentence(4),
            'anoAplicacao'        => $this->faker->numberBetween(2020, 2026),
            'serie'               => $this->faker->randomElement(['1', '2', '3']),
            'periodo'             => $this->faker->randomElement(['matutino', 'vespertino']),
            'bimestre'            => $this->faker->randomElement(['1B', '2B']),
            'salvarTempoResposta' => $this->faker->boolean(),
        ];
    }
}

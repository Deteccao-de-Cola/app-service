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
            'tempoMaximo'         => $this->faker->numberBetween(30, 180),
            'salvarTempoResposta' => $this->faker->boolean(),
        ];
    }
}

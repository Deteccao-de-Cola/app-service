<?php

namespace Database\Factories;

use App\Models\Prova;
use Illuminate\Database\Eloquent\Factories\Factory;

class PROVAFactory extends Factory
{
    protected $model = Prova::class;

    public function definition(): array
    {
        $dataInicio = $this->faker->dateTimeBetween('-1 month', '+1 month');
        $dataFim = (clone $dataInicio)->modify('+' . rand(30, 180) . ' minutes');
        return [
            'titulo' => $this->faker->sentence(4),
            'tempoMaximo' => $this->faker->numberBetween(30, 180), // tempo em minutos
            'dataHoraAplicacao' => $this->faker->dateTimeBetween('-1 month', '+2 months')->format('Y-m-d'),
            'dataHoraInicio' => $dataInicio,
            'dataHoraFim' => $dataFim,
        ];
    }
}

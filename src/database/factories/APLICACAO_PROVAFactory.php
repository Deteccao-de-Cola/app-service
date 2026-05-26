<?php

namespace Database\Factories;

use App\Models\APLICACAO_PROVA;
use App\Models\PROVA;
use Illuminate\Database\Eloquent\Factories\Factory;

class APLICACAO_PROVAFactory extends Factory
{
    protected $model = APLICACAO_PROVA::class;

    public function definition(): array
    {
        $inicio = $this->faker->dateTimeBetween('-1 month', '+1 month');
        $fim = $this->faker->dateTimeBetween($inicio, '+2 months');

        return [
            'idProva'        => PROVA::factory(),
            'tipo'           => $this->faker->randomElement(['CN', 'COD', 'HUM', 'MAT', 'GERAL']),
            'dataHoraInicio' => $inicio->format('Y-m-d H:i:s'),
            'dataHoraFim'    => $fim->format('Y-m-d H:i:s'),
        ];
    }
}

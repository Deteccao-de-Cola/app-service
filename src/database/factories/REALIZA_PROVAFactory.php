<?php

namespace Database\Factories;

use App\Models\REALIZA_PROVA;
use App\Models\User;
use App\Models\APLICACAO_PROVA;
use Illuminate\Database\Eloquent\Factories\Factory;

class REALIZA_PROVAFactory extends Factory
{
    protected $model = REALIZA_PROVA::class;

    public function definition(): array
    {
        $inicio = $this->faker->dateTimeBetween('-1 month', '-1 hour');
        $fim = $this->faker->dateTimeBetween($inicio, 'now');

        return [
            'cpf'            => User::factory(),
            'idAplicacao'    => APLICACAO_PROVA::factory(),
            'dataHoraInicio' => $inicio->format('Y-m-d H:i:s'),
            'dataHoraFim'    => $fim->format('Y-m-d H:i:s'),
            'finalizada'     => true,
        ];
    }

    public function naoFinalizada(): static
    {
        return $this->state(fn () => [
            'dataHoraFim' => null,
            'finalizada'  => false,
        ]);
    }
}

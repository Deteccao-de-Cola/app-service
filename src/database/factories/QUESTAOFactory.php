<?php

namespace Database\Factories;

use App\Models\Questao;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

class QUESTAOFactory extends Factory
{
    protected $model = Questao::class;

    public function definition(): array
    {
        return [
            'nome' => $this->faker->sentence(6),
            'descricao' => $this->faker->paragraph(3),
        ];
    }

}

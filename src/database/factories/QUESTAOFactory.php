<?php

namespace Database\Factories;

use App\Models\QUESTAO;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

class QUESTAOFactory extends Factory
{
    protected $model = QUESTAO::class;

    public function definition(): array
    {
        return [
            'descricao' => $this->faker->sentence(6),
            'observacao' => $this->faker->paragraph(3),
            'idArea' => DB::table('AREA_CONHECIMENTO')->where('sigla', 'GERAL')->value('idArea'),
        ];
    }

}

<?php

namespace Database\Factories;

use App\Models\Alternativa;
use App\Models\Questao;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

class ALTERNATIVAFactory extends Factory
{
    protected $model = Alternativa::class;

    public function definition(): array
    {
        return [
            'descricao' => $this->faker->sentence(8),
            'idQuestao' => Questao::factory(),
        ];
    }
        public function configure()
    {
        return $this->afterCreating(function ($alternativa) {
            // Get all alternatives for this question
            $alternativas = DB::table('ALTERNATIVA')
                ->where('idQuestao', $alternativa->idQuestao)
                ->pluck('idAlternativa')
                ->toArray();
            
            // Get the question
            $questao = Questao::find($alternativa->idQuestao);
            
            // If the question doesn't have a correct answer yet, set one randomly
            if ($questao && empty($questao->opcaoCorreta)) {
                $questao->update([
                    'opcaoCorreta' => $alternativas[array_rand($alternativas)]
                ]);
            }
        });
    }
}
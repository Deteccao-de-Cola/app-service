<?php

namespace Database\Seeders;

use App\Models\PROVA;
use App\Models\QUESTAO;
use App\Models\ALTERNATIVA;
use App\Models\User;
use App\Models\RESPONDE;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseProvaSeeder extends Seeder
{

        public function run(): void{
        $users = User::factory(10)->create();

        $questoes = QUESTAO::factory(50)->create()->each(function ($questao, $index) {
            ALTERNATIVA::factory(5)->create([
                'idQuestao' => $questao->idQuestao
            ]);
        });
        $provas = PROVA::factory(5)->create();

        $provas->each(function ($prova, $index) use ($questoes) {
            $numQuestoes = rand(20, 40);
            
            $questoesSelecionadas = $questoes->random($numQuestoes)->pluck('idQuestao')->toArray();
            
            $prova->questoes()->attach($questoesSelecionadas);
            
        });
        $totalRespostas = 0;
        
        $users->each(function ($user) use ($questoes, &$totalRespostas) {
            $numRespostas = rand(10, 30);
            $questoesRespondidas = $questoes->random($numRespostas);
            
            foreach ($questoesRespondidas as $questao) {
                $alternativas = DB::table('ALTERNATIVA')
                    ->where('idQuestao', $questao->idQuestao)
                    ->pluck('idAlternativa')
                    ->toArray();

                if (!empty($alternativas)) {
                    RESPONDE::factory()->create([
                        'cpf' => $user->cpf,
                        'idQuestao' => $questao->idQuestao,
                        'resposta' => $alternativas[array_rand($alternativas)]
                    ]);
                    $totalRespostas++;
                }
            }
        });

    }
}
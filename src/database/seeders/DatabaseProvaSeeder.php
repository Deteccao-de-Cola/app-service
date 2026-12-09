<?php

//php artisan db:seed DatabaseProvaSeeder

namespace Database\Seeders;

use App\Models\APLICACAO_PROVA;
use App\Models\PROVA;
use App\Models\QUESTAO;
use App\Models\ALTERNATIVA;
use App\Models\User;
use App\Models\RESPOSTA;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseProvaSeeder extends Seeder
{
    public function run(): void
    {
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

            $aplicacao = APLICACAO_PROVA::factory()->create([
                'idProva' => $prova->idProva,
                'tipo'    => 'GERAL',
            ]);
            $aplicacao->questoes()->attach($questoesSelecionadas);

        });
        $totalRespostas = 0;

        $users->each(function ($user) use ($provas, &$totalRespostas) {
            // Para cada usuário, responder questões de provas aleatórias
            $provasParaResponder = $provas->random(rand(1, $provas->count()));

            foreach ($provasParaResponder as $prova) {
                $aplicacao = APLICACAO_PROVA::where('idProva', $prova->idProva)->first();

                $questoesDaProva = DB::table('contem')
                    ->where('idAplicacao', $aplicacao->idAplicacao)
                    ->pluck('idQuestao')
                    ->toArray();

                $numRespostas = rand(1, count($questoesDaProva));
                $questoesParaResponder = array_slice($questoesDaProva, 0, $numRespostas);

                foreach ($questoesParaResponder as $idQuestao) {
                    $alternativas = DB::table('ALTERNATIVA')
                        ->where('idQuestao', $idQuestao)
                        ->pluck('idAlternativa')
                        ->toArray();

                    if (!empty($alternativas)) {
                        RESPOSTA::factory()->create([
                            'cpf' => $user->cpf,
                            'idQuestao' => $idQuestao,
                            'idAplicacao' => $aplicacao->idAplicacao,
                            'resposta' => $alternativas[array_rand($alternativas)]
                        ]);
                        $totalRespostas++;
                    }
                }
            }
        });
    }
}

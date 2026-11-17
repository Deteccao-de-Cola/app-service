<?php

namespace Tests\Feature;

use App\Models\ALTERNATIVA;
use App\Models\APLICACAO_PROVA;
use App\Models\PROVA;
use App\Models\QUESTAO;
use App\Models\REALIZA_PROVA;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class QuestaoTest extends TestCase
{
    use DatabaseTransactions;
    private User $admin;
    private PROVA $prova;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::firstOrCreate(['name' => 'create questao', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'update questao', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete questao', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'read questao', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'read questao student', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'participate prova', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'answer questao', 'guard_name' => 'web']);

        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $role->givePermissionTo(['create questao', 'update questao', 'delete questao', 'read questao', 'read questao student', 'participate prova', 'answer questao']);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
        $this->prova = PROVA::factory()->create();
    }

    public function test_listing_questions()
    {
        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/questoes', [
                'descricao'   => 'Questão de exemplo',
                'observacao'  => 'Descrição da questão de exemplo',
                'dificuldade' => 'MEDIA',
                'idProva'     => $this->prova->idProva,
            ]);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/questoes', [
                'descricao'   => 'Questão de exemplo 2',
                'observacao'  => 'Descrição da questão de exemplo 2',
                'dificuldade' => 'DIFICIL',
                'idProva'     => $this->prova->idProva,
            ]);


        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/questoes');


        $response->assertJsonStructure([
            'data' => [
                '*' => ['descricao', 'observacao', 'dificuldade']
            ]
        ]);

        $response->assertJsonPath('data.0.descricao', 'Questão de exemplo');
        $response->assertJsonPath('data.1.descricao', 'Questão de exemplo 2');
    }
    /** @var \App\Models\User $user */
    public function test_admin_pode_criar_questao(): void
    {

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/questoes', [
                'descricao'   => 'Questão de exemplo',
                'observacao'  => 'Descrição da questão de exemplo',
                'dificuldade' => 'MEDIA',
                'idProva'     => $this->prova->idProva,
            ]);


        $response->assertStatus(201);

        $response->assertJsonPath('data.descricao', 'Questão de exemplo');

        $this->assertDatabaseHas('QUESTAO', [
            'descricao' => 'Questão de exemplo',
        ]);
    }

    public function test_admin_pode_atualizar_questão(): void
    {

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/questoes', [
                'descricao'   => 'Questão de exemplo',
                'observacao'  => 'Descrição da questão de exemplo',
                'dificuldade' => 'MEDIA',
                'idProva'     => $this->prova->idProva,
            ]);

        $idQuestao = $response->json('data.id');

        $response = $this->actingAs($this->admin, 'sanctum')
            ->put("/questoes/{$idQuestao}", [
                'descricao'   => 'Questão de exemplo etualizado',
            ]);

        $response->assertStatus(200);
        $response->assertJsonPath('data.descricao', 'Questão de exemplo etualizado');

        $this->assertDatabaseHas('QUESTAO', [
            'idQuestao' => $idQuestao,
            'descricao' => 'Questão de exemplo etualizado',
        ]);
    }

    public function test_admin_pode_excluir_questao(): void
    {
        $questao = QUESTAO::factory()->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->delete("/questoes/{$questao->idQuestao}");

        $response->assertStatus(200);
        $response->assertJsonPath('deleted', true);

        $this->assertDatabaseMissing('ALTERNATIVA', [
            'idQuestao' => $questao->idQuestao,
        ]);
    }
    public function test_verify_unique_question_name(): void
    {

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/questoes', [
                'descricao'   => 'Questão de exemplo',
                'observacao'  => 'Descrição da questão de exemplo',
                'dificuldade' => 'MEDIA',
                'idProva'     => $this->prova->idProva,
            ]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/questoes/verify-unique', [
                'descricao'   => 'Questão de exemplo 2',
            ]);


        $response->assertStatus(200);
        $response->assertJsonPath('data', []);

    }

    public function test_verify_simple_question(): void
    {
        $questao = QUESTAO::factory()->create();
        ALTERNATIVA::factory()->create(['idQuestao' => $questao->idQuestao]);
        ALTERNATIVA::factory()->create(['idQuestao' => $questao->idQuestao]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson("/questoes/{$questao->idQuestao}/simple");


        $response->assertStatus(200);

        $this->assertCount(2, $response['data']['alternativas']);
    }

    public function test_retorna_questao_sem_resposta_da_aplicacao(): void
    {
        $prova = PROVA::factory()->create();
        $aplicacao = APLICACAO_PROVA::create([
            'idProva'        => $prova->idProva,
            'tipo'           => 'GERAL',
            'dataHoraInicio' => now()->subHour(),
            'dataHoraFim'    => now()->addHour(),
        ]);

        $questao = QUESTAO::factory()->create();
        DB::table('contem')->insert(['idAplicacao' => $aplicacao->idAplicacao, 'idQuestao' => $questao->idQuestao]);

        ALTERNATIVA::factory()->create(['idQuestao' => $questao->idQuestao]);
        ALTERNATIVA::factory()->create(['idQuestao' => $questao->idQuestao]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson("/questoes/exam/{$aplicacao->idAplicacao}/question/{$questao->idQuestao}");

        $response->assertStatus(200);
        $response->assertJsonPath('data.id', $questao->idQuestao);
        $response->assertJsonPath('data.resposta', null);
        $this->assertCount(2, $response->json('data.alternativas'));
    }

    public function test_retorna_questao_com_resposta_ja_registrada(): void
    {
        $prova = PROVA::factory()->create();
        $aplicacao = APLICACAO_PROVA::create([
            'idProva'        => $prova->idProva,
            'tipo'           => 'HUM',
            'dataHoraInicio' => now()->subHour(),
            'dataHoraFim'    => now()->addHour()
        ]);

        $questao = QUESTAO::factory()->create();
        DB::table('contem')->insert(['idAplicacao' => $aplicacao->idAplicacao, 'idQuestao' => $questao->idQuestao]);

        $alternativa = ALTERNATIVA::factory()->create(['idQuestao' => $questao->idQuestao]);
        ALTERNATIVA::factory()->create(['idQuestao' => $questao->idQuestao]);

        DB::table('RESPOSTA')->insert([
            'cpf'              => $this->admin->cpf,
            'idQuestao'        => $questao->idQuestao,
            'idAplicacao'      => $aplicacao->idAplicacao,
            'resposta'         => $alternativa->idAlternativa,
            'dataHoraResposta' => now(),
        ]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson("/questoes/exam/{$aplicacao->idAplicacao}/question/{$questao->idQuestao}");

        $response->assertStatus(200);
        $response->assertJsonPath('data.id', $questao->idQuestao);
        $response->assertJsonPath('data.resposta', $alternativa->idAlternativa);
        $this->assertCount(2, $response->json('data.alternativas'));
    }

    public function test_retorna_null_para_questao_fora_da_aplicacao(): void
    {
        $provaA = PROVA::factory()->create();
        $aplicacaoA = APLICACAO_PROVA::create([
            'idProva'        => $provaA->idProva,
            'tipo'           => 'GERAL',
            'dataHoraInicio' => now()->subHour(),
            'dataHoraFim'    => now()->addHour(),
        ]);

        $provaB = PROVA::factory()->create();
        $aplicacaoB = APLICACAO_PROVA::create([
            'idProva'        => $provaB->idProva,
            'tipo'           => 'GERAL',
            'dataHoraInicio' => now()->subHour(),
            'dataHoraFim'    => now()->addHour(),
        ]);
        $questaoDeB = QUESTAO::factory()->create();
        DB::table('contem')->insert(['idAplicacao' => $aplicacaoB->idAplicacao, 'idQuestao' => $questaoDeB->idQuestao]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson("/questoes/exam/{$aplicacaoA->idAplicacao}/question/{$questaoDeB->idQuestao}");

        $response->assertStatus(200);
        $response->assertJsonPath('data', null);
    }

    public function test_update_user_question_answer(): void
    {
        $provaA = PROVA::factory()->create();
        $aplicacaoA = APLICACAO_PROVA::create([
            'idProva'        => $provaA->idProva,
            'tipo'           => 'GERAL',
            'dataHoraInicio' => now()->subHour(),
            'dataHoraFim'    => now()->addHour(),
        ]);
        $questao = QUESTAO::factory()->create();
        DB::table('contem')->insert(['idAplicacao' => $aplicacaoA->idAplicacao, 'idQuestao' => $questao->idQuestao]);
        REALIZA_PROVA::factory()->naoFinalizada()->create([
            'cpf'         => $this->admin->cpf,
            'idAplicacao' => $aplicacaoA->idAplicacao,
        ]);
        ALTERNATIVA::factory()->create(['idQuestao' => $questao->idQuestao]);
        $alternativa = ALTERNATIVA::factory()->create(['idQuestao' => $questao->idQuestao]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/questoes/{$questao->idQuestao}/answer", [
                'selectedId'  => $alternativa->idAlternativa,
                'idAplicacao' => $aplicacaoA->idAplicacao,
            ]);

        $response->assertStatus(200);
        $response->assertJsonPath('message', 'Resposta registrada com sucesso');
        $this->assertDatabaseHas('RESPOSTA', [
            'cpf'        => $this->admin->cpf,
            'idQuestao'  => $questao->idQuestao,
            'idAplicacao' => $aplicacaoA->idAplicacao,
            'resposta'   => $alternativa->idAlternativa,
        ]);
    }

}

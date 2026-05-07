<?php

namespace Tests\Feature;

use App\Models\ALTERNATIVA;
use App\Models\QUESTAO;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AlternativaTest extends TestCase
{
    use DatabaseTransactions;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::firstOrCreate(['name' => 'create alternativa', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'update alternativa', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete alternativa', 'guard_name' => 'web']);

        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $role->givePermissionTo(['create alternativa', 'update alternativa', 'delete alternativa']);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    public function test_admin_pode_criar_alternativa(): void
    {
        $questao = QUESTAO::factory()->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/alternativas', [
                'descricao'          => 'Alternativa de exemplo',
                'idQuestao'          => $questao->idQuestao,
                'alternativaCorreta' => false,
            ]);

        $response->assertStatus(201);

        $response->assertJsonPath('data.descricao', 'Alternativa de exemplo');

        $this->assertDatabaseHas('ALTERNATIVA', [
            'descricao' => 'Alternativa de exemplo',
            'idQuestao' => $questao->idQuestao,
        ]);
    }

    public function test_admin_pode_atualizar_alternativa(): void
    {
        $questao     = QUESTAO::factory()->create();
        $alternativa = ALTERNATIVA::create([
            'descricao'          => 'Descrição original',
            'idQuestao'          => $questao->idQuestao,
            'alternativaCorreta' => false,
        ]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->put("/alternativas/{$alternativa->idAlternativa}", [
                'descricao' => 'Descrição atualizada',
            ]);

        $response->assertStatus(200);
        $response->assertJsonPath('data.descricao', 'Descrição atualizada');

        $this->assertDatabaseHas('ALTERNATIVA', [
            'idAlternativa' => $alternativa->idAlternativa,
            'descricao'     => 'Descrição atualizada',
        ]);
    }

    public function test_admin_pode_excluir_alternativa(): void
    {
        $questao     = QUESTAO::factory()->create();
        $alternativa = ALTERNATIVA::create([
            'descricao'          => 'Alternativa a excluir',
            'idQuestao'          => $questao->idQuestao,
            'alternativaCorreta' => false,
        ]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->delete("/alternativas/{$alternativa->idAlternativa}");

        $response->assertStatus(200);
        $response->assertJsonPath('deleted', true);

        $this->assertDatabaseMissing('ALTERNATIVA', [
            'idAlternativa' => $alternativa->idAlternativa,
        ]);
    }
}

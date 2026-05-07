<?php

namespace Tests\Feature;

use App\Models\PROVA;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProvaTest extends TestCase
{
    use DatabaseTransactions;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::firstOrCreate(['name' => 'create prova', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'update prova', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete prova', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'read prova', 'guard_name' => 'web']);

        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $role->givePermissionTo(['create prova', 'update prova', 'delete prova', 'read prova']);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    public function test_admin_pode_criar_prova(): void
    {
        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/provas', [
                'titulo'      => 'Prova de exemplo',
                'tempoMaximo' => 60,
            ]);

        $response->assertStatus(200);
        $response->assertJsonPath('data.titulo', 'Prova de exemplo');

        $this->assertDatabaseHas('PROVA', [
            'titulo' => 'Prova de exemplo',
        ]);
    }

    public function test_admin_pode_listar_provas(): void
    {
        PROVA::factory()->create();
        PROVA::factory()->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/provas');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'titulo', 'tempoMaximo'],
            ],
        ]);
    }

    public function test_admin_pode_atualizar_prova(): void
    {
        $prova = PROVA::factory()->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->put("/provas/{$prova->idProva}", [
                'titulo' => 'Título atualizado',
            ]);

        $response->assertStatus(200);
        $response->assertJsonPath('data.titulo', 'Título atualizado');

        $this->assertDatabaseHas('PROVA', [
            'idProva' => $prova->idProva,
            'titulo'  => 'Título atualizado',
        ]);
    }

    public function test_admin_pode_excluir_prova(): void
    {
        $prova = PROVA::factory()->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->delete("/provas/{$prova->idProva}");

        $response->assertStatus(200);
        $response->assertJsonPath('deleted', true);

        $this->assertDatabaseMissing('PROVA', [
            'idProva' => $prova->idProva,
        ]);
    }
}

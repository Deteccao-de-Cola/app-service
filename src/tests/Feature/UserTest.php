<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserTest extends TestCase
{
    use DatabaseTransactions;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::firstOrCreate(['name' => 'read usuario', 'guard_name' => 'web']);

        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $role->givePermissionTo(['read usuario']);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    public function test_admin_pode_listar_usuarios(): void
    {
        User::factory()->create();
        User::factory()->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/users');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'email'],
            ],
        ]);
    }

    public function test_admin_pode_pesquisar_usuarios_por_nome_ou_email(): void
    {
        $porNome = User::factory()->create(['name' => 'Fulano Pesquisavel', 'email' => 'fulano.teste@example.com']);
        $porEmail = User::factory()->create(['name' => 'Beltrano', 'email' => 'pesquisavel.teste@example.com']);
        $outro = User::factory()->create(['name' => 'Ciclano', 'email' => 'ciclano.teste@example.com']);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/users?search=pesquisavel');

        $response->assertStatus(200);
        $ids = collect($response->json('data'))->pluck('id');
        $this->assertTrue($ids->contains($porNome->id));
        $this->assertTrue($ids->contains($porEmail->id));
        $this->assertFalse($ids->contains($outro->id));
    }

    public function test_usuario_autenticado_pode_ver_dados_atuais(): void
    {
        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/current-user');

        $response->assertStatus(200);
        $response->assertJsonPath('data.email', $this->admin->email);
    }
}

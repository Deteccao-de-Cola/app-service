<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Faker\Factory as FakerFactory;
use Faker\Generator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GuestLoginController extends Controller
{
    private const GUEST_PASSWORD  = 'GuestProva@2024';
    private const GUEST_APLICACAO = 9001;

    public function store(Request $request)
    {
        // só entra quem marcou a caixa do termo
        $request->validate(['consentimento' => ['accepted']]);

        $faker = FakerFactory::create('pt_BR');

        $user = User::create([
            'name'     => $faker->name(),
            'email'    => 'guest_' . Str::uuid() . '@provatest.local',
            'password' => Hash::make(self::GUEST_PASSWORD),
            'cpf'      => $this->generateUniqueFakeCPF($faker),
            'status'   => 1,
        ]);

        // Coluna usa snake_case no banco; atualiza diretamente para não depender do fillable
        $user->forceFill(['email_verified_at' => now()])->save();

        $user->assignRole('client');

        Auth::login($user);
        $request->session()->regenerate();

        return $this->loginResponse();
    }

    // CPF fictício do Faker, sem repetir um já cadastrado
    private function generateUniqueFakeCPF(Generator $faker): string
    {
        do {
            $digits = (string) $faker->format('cpf', [false]);
        } while (User::where('cpf', $digits)->exists());

        return $digits;
    }

    private function loginResponse()
    {
        return response()->json([
            'idAplicacao' => self::GUEST_APLICACAO,
            'message'     => 'Login realizado com sucesso.',
        ]);
    }
}

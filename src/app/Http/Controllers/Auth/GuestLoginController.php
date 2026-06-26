<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Shared\Helper;
use App\Models\User;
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
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'cpf'  => ['nullable', 'string'],
        ]);

        $cpfProvided = filled($request->cpf);
        $cpfFake     = false;

        if ($cpfProvided) {
            $cpf = preg_replace('/\D/', '', $request->cpf);

            if (!Helper::validaCPF($cpf)) {
                return response()->json([
                    'message' => 'CPF inválido. Insira um CPF válido ou deixe o campo em branco.',
                ], 422);
            }

            $existing = User::where('cpf', $cpf)->first();
            if ($existing) {
                Auth::login($existing);
                $request->session()->regenerate();
                return $this->loginResponse();
            }
        } else {
            $cpf     = $this->generateUniqueFakeCPF();
            $cpfFake = true;
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => 'guest_' . Str::uuid() . '@provatest.local',
            'password' => Hash::make(self::GUEST_PASSWORD),
            'cpf'      => $cpf,
            'cpf_fake' => $cpfFake,
            'status'   => 1,
        ]);

        // Coluna usa snake_case no banco; atualiza diretamente para não depender do fillable
        $user->forceFill(['email_verified_at' => now()])->save();

        $user->assignRole('client');

        Auth::login($user);
        $request->session()->regenerate();

        return $this->loginResponse();
    }

    private function generateUniqueFakeCPF(): string
    {
        do {
            $digits = str_pad((string) random_int(0, 99999999999), 11, '0', STR_PAD_LEFT);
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

<?php

namespace App\Http\Controllers\System\Users;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\System\UserController;
use App\Models\PEDIDOREEMBOLSO;
use App\Models\FATURACompra;

class AdministradorController extends UserController
{
    public function __construct()
    {

    }

    public function deleteUserAccountUnderDemand($userId)
    {
        $errorMessage = '';
        $user = DB::table('users')
        ->where('id', '=', $userId)
        ->where('status', '=', -1)
        ->first();
        if ($user) {
            try {
                // forceDelete: exclusão definitiva sob pedido do usuário (não soft delete).
                User::where('id', '=', $userId)->forceDelete();
            } catch (QueryException $e) {
                // RESPOSTA/realiza_prova ainda referenciam este usuário (ON DELETE RESTRICT):
                // dado de avaliação é imutável, não pode ser apagado em cascata.
                $errorMessage = 'Não é possível excluir definitivamente: o usuário possui respostas/avaliações registradas.';
            }
        } else {
            $errorMessage = 'O usuário especificado não solicitou a deleção de conta.';
        }
        return ['data' => $userId, 'error' => $errorMessage];
    }
}

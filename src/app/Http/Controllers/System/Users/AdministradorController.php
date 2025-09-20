<?php

namespace App\Http\Controllers\System\Users;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\System\UserController;
use App\Models\PEDIDOREEMBOLSO;
use App\Models\FATURACompra;

class AdministradorController extends UserController
{
    public function __construct()
    {

    }
    /**
     * Display a listing of the resource.
     */
    private function getSalesStatistics()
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
            User::where('id', '=', $userId)->delete();
        } else {
            $errorMessage = 'O usuário especificado não solicitou a deleção de conta.';
        }
        return ['data' => $userId, 'error' => $errorMessage];
    }
}

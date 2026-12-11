<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SurveyController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'idAplicacao' => ['required', 'integer'],
            'respostas'   => ['required', 'array', 'min:1'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // uma resposta por participante: se enviar de novo, vale a última
        DB::table('survey_responses')->updateOrInsert(
            ['cpf' => $user->cpf, 'idAplicacao' => $request->input('idAplicacao')],
            ['respostas' => json_encode($request->input('respostas')), 'created_at' => now()]
        );

        return response()->json(['message' => 'Respostas da pesquisa registradas com sucesso.']);
    }
}

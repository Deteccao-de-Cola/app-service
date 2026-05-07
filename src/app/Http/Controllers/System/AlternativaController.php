<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\ALTERNATIVA;
use App\Http\Requests\StoreAlternativaRequest;
use App\Http\Requests\UpdateAlternativaRequest;
use App\Http\Resources\AlternativaResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlternativaController extends Controller
{
    public function index(Request $request)
    {
        $fatherId = $request->input('idQuestao');

        $AlternativasList = DB::table('ALTERNATIVA')
            ->where('idQuestao', '=', $fatherId)
            ->orderBy('idAlternativa')
            ->get();

        return AlternativaResource::collection($AlternativasList);
    }

    public function store(StoreAlternativaRequest $request)
    {
        $validated = $request->validated();
        $data = ALTERNATIVA::firstOrCreate(
            ['idQuestao' => $validated['idQuestao'], 'descricao' => $validated['descricao']],
            $validated
        );
        return AlternativaResource::make($data);
    }

    public function show(ALTERNATIVA $Alternativa)
    {
        return AlternativaResource::make($Alternativa);
    }

    public function update(UpdateAlternativaRequest $request, ALTERNATIVA $Alternativa)
    {
        $validated = $request->validated();

        if (!empty($validated['alternativaCorreta'])) {
            ALTERNATIVA::where('idQuestao', $Alternativa->idQuestao)
                ->where('idAlternativa', '!=', $Alternativa->idAlternativa)
                ->update(['alternativaCorreta' => false]);
        }

        $Alternativa->update($validated);
        return AlternativaResource::make($Alternativa);
    }

    public function destroy(ALTERNATIVA $Alternativa)
    {
        $deleted = $Alternativa->delete();
        return response()->json(['deleted' => $deleted]);
    }
}

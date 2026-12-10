<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Http\Requests\RetriveAnalyticsRequest;
use App\Jobs\AnalisarProva;
use App\Models\Processamento;
use App\Models\PROVA;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class DetectionApiController extends Controller
{
    public function comparison(RetriveAnalyticsRequest $request)
    {
        /** @var PROVA $prova */
        $prova = PROVA::findOrFail($request->examId);

        if ($prova->ultimaAnalise !== null && !$request->boolean('force')) {
            return response($prova->ultimaAnalise, 200)
                ->header('Content-Type', 'application/json');
        }

        $processamento = Processamento::where('idProva', $prova->idProva)
        ->whereIn('status', ['pendente', 'processando'])
        ->first();

        if (! $processamento) {
            $processamento = Processamento::create(['idProva' => $prova->idProva]);

            AnalisarProva::dispatch($processamento, $request->input('metric', 'both'))
                ->onQueue('sequencial');
        }

        return response()->json([
            'processamentoId' => $processamento->id,
            'status' => $processamento->status,
            'posicao' => $processamento->status === 'pendente' ? $processamento->posicaoNaFila() : null,
            'consultarEm' => route('comparison.status', $processamento),
        ], 202);

    }

    public function status(Processamento $processamento)
    {
        $status = $processamento->status;

        return response()->json([
            'processamentoId' => $processamento->id,
            'status' => $status,
            'posicao' => $status === 'pendente' ? $processamento->posicaoNaFila() : null,
            'resultado' => $status === 'concluido' ? json_decode($processamento->prova->ultimaAnalise) : null,
            'erro' => $processamento->erro,
        ]);
    }

    public function entregaJaccard(Request $request)
    {
        $response = Http::timeout(300)->get(
            'http://detection-service:8000/api/entrega-jaccard/',
            ['force' => $request->boolean('force') ? 1 : 0]
        );

        return response($response->body(), $response->status())
            ->header('Content-Type', 'application/json');
    }

    public function entregaJaccardPermutacao(Request $request)
    {
        $response = Http::timeout(300)->get(
            'http://detection-service:8000/api/entrega-jaccard/permutacao',
            [
                'force' => $request->boolean('force') ? 1 : 0,
                'permutacoes' => $request->input('permutacoes', 2000),
            ]
        );

        return response($response->body(), $response->status())
            ->header('Content-Type', 'application/json');
    }

    public function analiseGeral()
    {
        $response = Http::timeout(300)->get(
            'http://detection-service:8000/api/analise-geral/'
        );

        return response($response->body(), $response->status())
            ->header('Content-Type', 'application/json');
    }

    public function proxyHeatmap(string $filename)
    {
        if (!preg_match('/^[a-zA-Z0-9_\-]+\.png$/', $filename)) {
            abort(404);
        }

        $upstream = Http::timeout(30)->get("http://detection-service:8000/public/{$filename}");

        if (!$upstream->successful()) {
            abort(404);
        }

        return response($upstream->body(), 200)
            ->header('Content-Type', $upstream->header('Content-Type'));
    }

    public function importarCSV(Request $request)
    {
        $request->validate([
            'anoAplicacao' => 'required|integer|between:2000,2100',
            'serie' => 'required|integer|in:1,2,3',
            'periodo' => 'required|in:matutino,vespertino',
            'bimestre' => 'required|in:1B,2B',
            'turmas' => 'required|array|min:1',
            'turmas.*' => 'distinct|regex:/^[A-X]$/',
            'arquivo_cod' => 'nullable|file|mimes:csv,txt',
            'arquivo_cn' => 'nullable|file|mimes:csv,txt',
            'arquivo_hum' => 'nullable|file|mimes:csv,txt',
            'arquivo_mat' => 'nullable|file|mimes:csv,txt',
            'gabarito_cod' => 'nullable|file|mimes:csv,txt',
            'gabarito_cn' => 'nullable|file|mimes:csv,txt',
            'gabarito_hum' => 'nullable|file|mimes:csv,txt',
            'gabarito_mat' => 'nullable|file|mimes:csv,txt',
        ]);

        $dados = $request->only(['anoAplicacao', 'serie', 'periodo', 'bimestre', 'turmas']);

        // Reimportar a mesma prova (mesmo conjunto de turmas) pode; cruzar com outra prova, não
        $conflito = PROVA::conflitoDeTurmas($dados, PROVA::idComMesmasTurmas($dados));
        if ($conflito) {
            throw ValidationException::withMessages(['turmas' => $conflito]);
        }

        $http = Http::timeout(120)->asMultipart();

        $campos = [
            'arquivo_cod', 'arquivo_cn', 'arquivo_hum', 'arquivo_mat',
            'gabarito_cod', 'gabarito_cn', 'gabarito_hum', 'gabarito_mat',
        ];

        foreach ($campos as $campo) {
            if ($request->hasFile($campo)) {
                $arquivo = $request->file($campo);
                $http = $http->attach(
                    $campo,
                    file_get_contents($arquivo->getRealPath()),
                    $arquivo->getClientOriginalName()
                );
            }
        }

        $turmas = $request->input('turmas');
        sort($turmas);

        $response = $http->post('http://detection-service:8000/api/importacao/importar', [
            'anoAplicacao' => $request->input('anoAplicacao'),
            'serie' => $request->input('serie'),
            'periodo' => $request->input('periodo'),
            'bimestre' => $request->input('bimestre'),
            'turmas' => implode('', $turmas),
        ]);

        return response()->json($response->json(), $response->status());
    }
}

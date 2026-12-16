<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\APLICACAO_PROVA;
use App\Models\PROVA;
use App\Models\QUESTAO;
use App\Http\Requests\StorePROVARequest;
use App\Http\Requests\UpdatePROVARequest;
use App\Http\Resources\AplicacaoProvaResource;
use App\Http\Resources\ProvaAnswerResource;
use App\Http\Resources\ProvaResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class ProvaController extends Controller
{
    public function index(Request $request)
    {
        $titulo = $request->input('titulo', '');
        $per_page = $request->input('per_page', 15);
        $turmas = $this->listaDoFiltro($request, 'turmas');
        $areas = $this->listaDoFiltro($request, 'areas');
        $ano = $this->valorDoFiltro($request, 'anoAplicacao');
        $serie = $this->valorDoFiltro($request, 'serie');
        $periodo = $this->valorDoFiltro($request, 'periodo');

        /** @var \App\Models\User $user */
        $user = auth()->user();

        $query = PROVA::query()
            ->select('PROVA.*')
            ->selectSub(function ($sub) {
                $sub->from('APLICACAO_PROVA as ap')
                    ->join('AREA_CONHECIMENTO as ac', 'ac.idArea', '=', 'ap.idArea')
                    ->whereColumn('ap.idProva', 'PROVA.idProva')
                    ->selectRaw("GROUP_CONCAT(DISTINCT ac.sigla ORDER BY ac.sigla SEPARATOR ', ')");
            }, 'areas')
            ->where('titulo', 'LIKE', '%' . $titulo . '%')
            ->when($turmas, function ($query, $turmas) {
                return $query->leftJoin('PROVA_TURMA', 'PROVA_TURMA.idProva', '=', 'PROVA.idProva')
                    ->whereIn('PROVA_TURMA.letra', $turmas)
                    ->groupBy('PROVA.idProva');
            })

            ->when($areas, function ($query, $areas) {
                return $query->whereExists(function ($sub) use ($areas) {
                    $sub->from('APLICACAO_PROVA as ap')
                        ->join('AREA_CONHECIMENTO as ac', 'ac.idArea', '=', 'ap.idArea')
                        ->whereColumn('ap.idProva', 'PROVA.idProva')
                        ->whereIn('ac.sigla', $areas);
                });
            })
            ->when($ano, fn ($query, $ano) => $query->where('PROVA.anoAplicacao', (int) $ano))

            ->when($serie, fn ($query, $serie) => $query->where('PROVA.serie', $serie))
            ->when($periodo, fn ($query, $periodo) => $query->where('PROVA.periodo', $periodo));

        if (!$user->hasRole('admin')) {
            $query->where('createdBy', '=', $user->id);
        }

        return ProvaResource::collection(
            $query->orderBy('PROVA.idProva', 'desc')->paginate($per_page)
        );
    }

    /**
     * Valores que os filtros da listagem podem assumir (distintos, só entre as provas que o usuário enxerga):
     * ano, série, período e as áreas das aplicações. A tela monta os campos a partir disso.
     */
    public function filtros()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $dono = fn ($query) => $query->when(
            !$user->hasRole('admin'),
            fn ($q) => $q->where('PROVA.createdBy', $user->id)
        );

        $distintos = fn (string $coluna, string $ordem = 'asc') => $dono(DB::table('PROVA'))
            ->whereNotNull($coluna)
            ->distinct()
            ->orderBy($coluna, $ordem)
            ->pluck($coluna);

        return response()->json(['data' => [
            'anos'     => $distintos('anoAplicacao', 'desc'),
            'series'   => $distintos('serie'),
            'periodos' => $distintos('periodo'),
            'areas'    => $dono(DB::table('PROVA'))
                ->join('APLICACAO_PROVA as ap', 'ap.idProva', '=', 'PROVA.idProva')
                ->join('AREA_CONHECIMENTO as ac', 'ac.idArea', '=', 'ap.idArea')
                ->distinct()
                ->orderBy('ac.sigla')
                ->pluck('ac.sigla'),
        ]]);
    }

    /**
     * Lista enviada pelo filtro (turmas[]=A&turmas[]=B), em maiúsculas e sem vazios.
     *
     * @return string[]
     */
    private function listaDoFiltro(Request $request, string $campo): array
    {
        return collect($request->input($campo, []))
            ->filter(fn ($valor) => is_scalar($valor))
            ->map(fn ($valor) => strtoupper(trim((string) $valor)))
            ->filter(fn ($valor) => $valor !== '')
            ->unique()
            ->values()
            ->all();
    }
    private function valorDoFiltro(Request $request, string $campo): ?string
    {
        $valor = $request->input($campo);

        if (!is_scalar($valor) || trim((string) $valor) === '') {
            return null;
        }

        return trim((string) $valor);
    }

    public function verifyUnique(Request $request)
    {
        $titulo = $request->input('titulo');
        return ProvaResource::collection(PROVA::where('titulo', $titulo)->get());
    }

    public function store(StorePROVARequest $request)
    {
        $validated = $request->validated();
        $turmas = $validated['turmas'];
        unset($validated['turmas']);

        // Texto: o MySQL trata número em ENUM('1','2','3') como posição na lista
        $validated['serie'] = (string) $validated['serie'];
        $validated['titulo'] = PROVA::tituloGerado($validated, $turmas);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $validated['createdBy'] = $user->id;

        $prova = DB::transaction(function () use ($validated, $turmas) {
            /** @var PROVA $prova */
            $prova = PROVA::create($validated);
            $prova->turmas()->createMany(array_map(fn ($letra) => ['letra' => $letra], $turmas));
            return $prova;
        });

        return ProvaResource::make($prova->load('turmas'));
    }

    public function show(PROVA $Prova)
    {
        $Prova->load('aplicacoes.questoes.alternativas', 'turmas');

        $questoes = collect();
        foreach ($Prova->aplicacoes as $aplicacao) {
            foreach ($aplicacao->questoes as $questao) {
                $questoes->push($questao);
            }
        }
        $Prova->setRelation('questoes', $questoes);

        return ProvaResource::make($Prova);
    }

    public function update(UpdatePROVARequest $request, PROVA $Prova)
    {
        $validated = $request->validated();
        $turmas = $validated['turmas'];
        unset($validated['turmas']);

        // Texto: o MySQL trata número em ENUM('1','2','3') como posição na lista
        $validated['serie'] = (string) $validated['serie'];

        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $validated['updatedByUser'] = $user ? $user->id : null;

        DB::transaction(function () use ($Prova, $validated, $turmas) {
            $Prova->update($validated);
            $Prova->turmas()->delete();
            $Prova->turmas()->createMany(array_map(fn ($letra) => ['letra' => $letra], $turmas));
        });

        return ProvaResource::make($Prova->load('turmas'));
    }

    public function destroy(PROVA $Prova)
    {
        return response()->json(['deleted' => $Prova->delete()]);
    }

    public function getQuestionIdsFromContest($idProva)
    {
        $data = DB::table('contem')
            ->join('APLICACAO_PROVA', 'APLICACAO_PROVA.idAplicacao', '=', 'contem.idAplicacao')
            ->select('contem.idQuestao AS id')
            ->where('APLICACAO_PROVA.idProva', '=', $idProva)
            ->get();

        return ['data' => $data];
    }

    public function updateQuestions(Request $request, PROVA $Prova)
    {
        $validator = Validator::make($request->all(), [
            'idQuestao' => 'required|array',
            'idQuestao.*' => 'integer|exists:QUESTAO,idQuestao',
        ], [
            'idQuestao.required' => 'A prova deve possuir pelo menos uma questão.',
            'idQuestao.array' => 'As questões devem ser um array.',
            'idQuestao.*.integer' => 'Cada questão deve ser um número inteiro.',
            'idQuestao.*.exists' => 'Uma ou mais questões não existem.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $questoesPorAplicacao = [];
        foreach ($Prova->aplicacoes as $aplicacao) {
            $questoesPorAplicacao[$aplicacao->idAplicacao] = [];
        }

        $questoes = QUESTAO::whereIn('idQuestao', $validator->validated()['idQuestao'])->get();
        foreach ($questoes as $questao) {
            $aplicacao = $Prova->aplicacaoDaArea($questao->idArea);
            if (!$aplicacao) {
                return response()->json([
                    'message' => "A questão {$questao->idQuestao} é de uma área que esta prova não tem.",
                ], 422);
            }
            $questoesPorAplicacao[$aplicacao->idAplicacao][] = $questao->idQuestao;
        }

        DB::transaction(function () use ($Prova, $questoesPorAplicacao) {
            foreach ($Prova->aplicacoes as $aplicacao) {
                $aplicacao->questoes()->sync($questoesPorAplicacao[$aplicacao->idAplicacao]);
            }
        });

        return response()->json([
            'message' => 'Questões atualizadas com sucesso',
            'total_questions' => count($validator->validated()['idQuestao']),
        ]);
    }

    public function storeAplicacao(Request $request, PROVA $Prova)
    {
        $validator = Validator::make($request->all(), [
            'tipo' => 'required|exists:AREA_CONHECIMENTO,sigla',
            'dataHoraInicio' => 'required|date',
            'dataHoraFim' => 'required|date|after:dataHoraInicio',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $aplicacao = $Prova->aplicacoes()->create($validator->validated());
        return AplicacaoProvaResource::make($aplicacao);
    }

    public function updateAplicacao(Request $request, PROVA $Prova, APLICACAO_PROVA $Aplicacao)
    {
        $validator = Validator::make($request->all(), [
            'tipo' => 'sometimes|exists:AREA_CONHECIMENTO,sigla',
            'dataHoraInicio' => 'sometimes|date',
            'dataHoraFim' => 'sometimes|date|after:dataHoraInicio',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $Aplicacao->update($validator->validated());
        return AplicacaoProvaResource::make($Aplicacao);
    }

    public function destroyAplicacao(PROVA $Prova, APLICACAO_PROVA $Aplicacao)
    {
        return response()->json(['deleted' => $Aplicacao->delete()]);
    }

    public function availableContests(Request $request)
    {
        return $this->buildAvailableContestsResponse($request);
    }

    // public function availableContestsForClient(Request $request)
    // {
    //     return $this->buildAvailableContestsResponse($request, restrictToOwner: false);
    // }

    private function buildAvailableContestsResponse(Request $request)
    {
        $titulo = $request->input('titulo', '');
        $per_page = $request->input('per_page', 15);

        /** @var \App\Models\User $user */
        $user = auth()->user();
        $cpf = $user->cpf;
        $now = Carbon::now();

        $provasQuery = DB::table('PROVA')
            ->join('APLICACAO_PROVA', 'PROVA.idProva', '=', 'APLICACAO_PROVA.idProva')
            ->select('PROVA.idProva', 'PROVA.titulo', 'PROVA.salvarTempoResposta')
            ->where('PROVA.titulo', 'LIKE', '%' . $titulo . '%')
            ->where('APLICACAO_PROVA.dataHoraInicio', '<=', $now)
            ->where('APLICACAO_PROVA.dataHoraFim', '>=', $now)
            ->whereNotIn('APLICACAO_PROVA.idAplicacao', function ($q) use ($cpf) {
                $q->select('idAplicacao')
                    ->from('realiza_prova')
                    ->where('cpf', '=', $cpf)
                    ->where('finalizada', '=', true);
            })
            ->groupBy('PROVA.idProva', 'PROVA.titulo', 'PROVA.salvarTempoResposta');

        if ($user->hasRole('admin')) {
            $provasQuery->where('PROVA.createdBy', '=', $user->id);
        }

        $paginator = $provasQuery->orderBy('PROVA.idProva', 'desc')->paginate($per_page);

        $items = collect($paginator->items())->map(function ($prova) use ($cpf, $now) {
            $prova->aplicacoes = DB::table('APLICACAO_PROVA')
                ->join('AREA_CONHECIMENTO', 'APLICACAO_PROVA.idArea', '=', 'AREA_CONHECIMENTO.idArea')
                ->select('idAplicacao as id', 'AREA_CONHECIMENTO.sigla as tipo', 'dataHoraInicio', 'dataHoraFim')
                ->where('idProva', '=', $prova->idProva)
                ->where('dataHoraInicio', '<=', $now)
                ->where('dataHoraFim', '>=', $now)
                ->whereNotIn('idAplicacao', function ($q) use ($cpf) {
                    $q->select('idAplicacao')
                        ->from('realiza_prova')
                        ->where('cpf', '=', $cpf)
                        ->where('finalizada', '=', true);
                })
                ->orderBy('AREA_CONHECIMENTO.sigla')
                ->get();
            return $prova;
        });

        return response()->json([
            'data' => $items,
            'links' => [
                'first' => $paginator->url(1),
                'last' => $paginator->url($paginator->lastPage()),
                'prev' => $paginator->previousPageUrl(),
                'next' => $paginator->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
        ]);
    }

    public function pastContests(Request $request)
    {
        $titulo = $request->input('titulo', '');
        $per_page = $request->input('per_page', 15);

        /** @var \App\Models\User $user */
        $user = auth()->user();
        $cpf = $user->cpf;

        $provasQuery = DB::table('PROVA')
            ->join('APLICACAO_PROVA', 'PROVA.idProva', '=', 'APLICACAO_PROVA.idProva')
            ->join('AREA_CONHECIMENTO', 'APLICACAO_PROVA.idArea', '=', 'AREA_CONHECIMENTO.idArea')
            ->join('realiza_prova', function ($join) use ($cpf) {
                $join->on('realiza_prova.idAplicacao', '=', 'APLICACAO_PROVA.idAplicacao')
                    ->where('realiza_prova.cpf', '=', $cpf)
                    ->where('realiza_prova.finalizada', '=', true);
            })
            ->select(
                'PROVA.idProva',
                'PROVA.titulo',
                'APLICACAO_PROVA.idAplicacao',
                'AREA_CONHECIMENTO.sigla as tipo',
                'APLICACAO_PROVA.dataHoraInicio',
                'APLICACAO_PROVA.dataHoraFim'
            )
            ->where('PROVA.titulo', 'LIKE', '%' . $titulo . '%')
            ->groupBy(
                'PROVA.idProva',
                'PROVA.titulo',
                'APLICACAO_PROVA.idAplicacao',
                'AREA_CONHECIMENTO.sigla',
                'APLICACAO_PROVA.dataHoraInicio',
                'APLICACAO_PROVA.dataHoraFim'
            )
            ->orderBy('PROVA.idProva', 'desc');

        $paginator = $provasQuery->paginate($per_page);

        $items = collect($paginator->items())->map(function ($row) {
            return [
                'idProva' => $row->idProva,
                'titulo' => $row->titulo,
                'aplicacoes' => [
                    [
                        'id' => $row->idAplicacao,
                        'tipo' => $row->tipo,
                        'dataHoraInicio' => $row->dataHoraInicio,
                        'dataHoraFim' => $row->dataHoraFim,
                    ]
                ],
            ];
        });

        return response()->json([
            'data' => $items,
            'links' => [
                'first' => $paginator->url(1),
                'last' => $paginator->url($paginator->lastPage()),
                'prev' => $paginator->previousPageUrl(),
                'next' => $paginator->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
        ]);
    }

    /** Retorna questões e metadados para o aluno realizar a aplicação. */
    public function userContest($idAplicacao)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $realizaProva = DB::table('realiza_prova')
            ->where('cpf', '=', $cpf)
            ->where('idAplicacao', '=', $idAplicacao)
            ->first();

        if ($realizaProva && $realizaProva->finalizada) {
            return response()->json([
                'message' => 'Esta prova ja foi finalizada e nao pode ser acessada novamente.',
                'finalizada' => true,
            ], 403);
        }

        $aplicacao = DB::table('APLICACAO_PROVA')
            ->join('PROVA', 'APLICACAO_PROVA.idProva', '=', 'PROVA.idProva')
            ->select('APLICACAO_PROVA.*', 'PROVA.titulo', 'PROVA.salvarTempoResposta')
            ->where('APLICACAO_PROVA.idAplicacao', '=', $idAplicacao)
            ->first();

        if (!$aplicacao) {
            return response()->json(['message' => 'Aplicação não encontrada.'], 404);
        }

        $questionList = DB::table('contem')
            ->select('QUESTAO.idQuestao', 'QUESTAO.descricao', 'RESPOSTA.resposta')
            ->join('QUESTAO', 'contem.idQuestao', '=', 'QUESTAO.idQuestao')
            ->leftJoin('RESPOSTA', function ($join) use ($cpf, $idAplicacao) {
                $join->on('QUESTAO.idQuestao', '=', 'RESPOSTA.idQuestao')
                    ->where('RESPOSTA.cpf', '=', $cpf)
                    ->where('RESPOSTA.idAplicacao', '=', $idAplicacao);
            })
            ->where('contem.idAplicacao', '=', $idAplicacao)
            ->get();

        foreach ($questionList as $question) {
            $question->alternativas = DB::table('ALTERNATIVA')
                ->select('descricao as alternativa', 'idAlternativa')
                ->where('idQuestao', '=', $question->idQuestao)
                ->get();
        }

        return [
            'data' => [
                'questionList' => $questionList,
                'titulo' => $aplicacao->titulo,
                'dataHoraInicio' => $aplicacao->dataHoraInicio,
                'dataHoraInicioUsuario' => $realizaProva->dataHoraInicio ?? null,
                'finalizada' => false,
            ]
        ];
    }

    public function initStudentContest(Request $request)
    {
        $idAplicacao = (int) $request->input('idAplicacao');

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $existing = DB::table('realiza_prova')
            ->where('cpf', '=', $cpf)
            ->where('idAplicacao', '=', $idAplicacao)
            ->first();

        if ($existing && $existing->finalizada) {
            return response()->json([
                'message' => 'Esta prova ja foi finalizada e nao pode ser refeita.',
                'finalizada' => true,
            ], 403);
        }

        if (!$existing) {
            DB::table('realiza_prova')->insert([
                'cpf' => $cpf,
                'idAplicacao' => $idAplicacao,
                'dataHoraInicio' => Carbon::now(),
                'dataHoraFim' => null,
                'finalizada' => false,
            ]);
        }

        return [
            'data' => [
                'message' => 'Contest initialized',
                'idAplicacao' => $idAplicacao,
                'finalizada' => false,
            ]
        ];
    }

    public function checkProvaStatus(Request $request)
    {
        $idAplicacao = (int) $request->input('idAplicacao');

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $realizaProva = DB::table('realiza_prova')
            ->where('cpf', '=', $cpf)
            ->where('idAplicacao', '=', $idAplicacao)
            ->first();

        if (!$realizaProva) {
            return response()->json([
                'iniciada' => false,
                'finalizada' => false,
                'dataHoraInicio' => null,
                'dataHoraFim' => null,
            ]);
        }

        return response()->json([
            'iniciada' => true,
            'finalizada' => (bool) $realizaProva->finalizada,
            'dataHoraInicio' => $realizaProva->dataHoraInicio,
            'dataHoraFim' => $realizaProva->dataHoraFim,
        ]);
    }

    public function finalizeUserContest(Request $request)
    {
        $idAplicacao = (int) $request->input('idAplicacao');

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $existing = DB::table('realiza_prova')
            ->where('cpf', '=', $cpf)
            ->where('idAplicacao', '=', $idAplicacao)
            ->first();

        if ($existing && $existing->finalizada) {
            return response()->json(['message' => 'Esta prova ja foi finalizada anteriormente.'], 403);
        }

        DB::table('RESPOSTA')
            ->where('cpf', '=', $cpf)
            ->where('idAplicacao', '=', $idAplicacao)
            ->update(['dataHoraResposta' => Carbon::now()]);

        DB::table('realiza_prova')->updateOrInsert(
            ['cpf' => $cpf, 'idAplicacao' => $idAplicacao],
            ['dataHoraFim' => Carbon::now(), 'finalizada' => true]
        );

        return response()->json(['message' => 'Prova finalizada com sucesso']);
    }

    public function getProvaResults(Request $request)
    {
        $idAplicacao = $request->input('idAplicacao');

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $idProva = DB::table('APLICACAO_PROVA')
            ->where('idAplicacao', $idAplicacao)
            ->value('idProva');

        $stats = PROVA::getStatsFromExam($idAplicacao, $cpf);

        $questionResults = DB::table('QUESTAO')
            ->select(
                'QUESTAO.idQuestao',
                'QUESTAO.descricao',
                DB::raw('(SELECT idAlternativa FROM ALTERNATIVA WHERE idQuestao = QUESTAO.idQuestao AND alternativaCorreta = 1 LIMIT 1) as opcaoCorreta'),
                'RESPOSTA.resposta',
            )
            ->join('contem', 'QUESTAO.idQuestao', '=', 'contem.idQuestao')
            ->leftJoin('RESPOSTA', function ($join) use ($cpf, $idAplicacao) {
                $join->on('QUESTAO.idQuestao', '=', 'RESPOSTA.idQuestao')
                    ->where('RESPOSTA.cpf', '=', $cpf)
                    ->where('RESPOSTA.idAplicacao', '=', $idAplicacao);
            })
            ->where('contem.idAplicacao', '=', $idAplicacao)
            ->get();

        $questionResults = $this->resolveCorrect($questionResults);

        return ['data' => ['stats' => $stats, 'questionResults' => $questionResults, 'idProva' => $idProva]];
    }

    /** Retorna todas as respostas de todos os alunos de uma prova (para detecção). */
    public function getAll(Request $request)
    {
        $examId = $request->input('examId'); // idProva

        $contest_users = DB::table('RESPOSTA')
            ->select(DB::raw('DISTINCT(users.id)'), 'users.cpf')
            ->join('APLICACAO_PROVA', 'RESPOSTA.idAplicacao', '=', 'APLICACAO_PROVA.idAplicacao')
            ->join('users', 'RESPOSTA.cpf', '=', 'users.cpf')
            ->where('APLICACAO_PROVA.idProva', '=', $examId)
            ->get();

        $users_answers = [];

        foreach ($contest_users as $user) {
            $users_answers[$user->id] = DB::table('RESPOSTA')
                ->select('RESPOSTA.idQuestao', 'RESPOSTA.resposta', 'RESPOSTA.dataHoraResposta', 'APLICACAO_PROVA.idProva')
                ->join('APLICACAO_PROVA', 'RESPOSTA.idAplicacao', '=', 'APLICACAO_PROVA.idAplicacao')
                ->where('APLICACAO_PROVA.idProva', '=', $examId)
                ->where('RESPOSTA.cpf', '=', $user->cpf)
                ->get();
        }

        return ['data' => $users_answers];
    }

    public function getAllsolvedContestsByUser()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $provas = DB::table('APLICACAO_PROVA')
            ->select(
                'PROVA.*',
                'APLICACAO_PROVA.idAplicacao',
                'APLICACAO_PROVA.dataHoraInicio',
                'APLICACAO_PROVA.dataHoraFim',
            )
            ->selectRaw(
                '(SELECT COUNT(DISTINCT r.idQuestao)
                    FROM RESPOSTA r
                    WHERE r.idAplicacao = APLICACAO_PROVA.idAplicacao
                    AND r.cpf = ?
                ) as answered_count',
                [$cpf]
            )
            ->selectRaw(
                '(SELECT COUNT(DISTINCT r.idQuestao)
                    FROM RESPOSTA r
                    WHERE r.idAplicacao = APLICACAO_PROVA.idAplicacao
                    AND r.cpf = ?
                    AND EXISTS(SELECT 1 FROM ALTERNATIVA alt WHERE alt.idAlternativa = r.resposta AND alt.alternativaCorreta = 1)
                ) as corrects_count',
                [$cpf]
            )
            ->join('PROVA', 'APLICACAO_PROVA.idProva', '=', 'PROVA.idProva')
            ->having('answered_count', '>', 0)
            ->paginate();

        return ProvaAnswerResource::collection($provas);
    }

    private function resolveCorrect(\Illuminate\Support\Collection $rows): \Illuminate\Support\Collection
    {
        return $rows->map(function ($row) {
            $row->correct = match (true) {
                $row->resposta === null => null,
                $row->resposta === $row->opcaoCorreta => 1,
                default => 0,
            };
            return $row;
        });
    }
}

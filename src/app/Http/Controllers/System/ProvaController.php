<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\PROVA;
use App\Models\REALIZA_PROVA;
use App\Http\Requests\StorePROVARequest;
use App\Http\Requests\UpdatePROVARequest;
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
        $dataHoraFim = $request->input('dataHoraFim');
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $now = Carbon::now();

        $ProvasList = PROVA::query()
            ->where('titulo', 'LIKE', '%' . $titulo . '%');

        if ($dataHoraFim) {
            $ProvasList->whereDate('dataHoraFim', '=', $dataHoraFim);
        }

        if(!$user->hasRole('admin')){
            $ProvasList->where('created_by', '=', $user->id)
            ->where('dataHoraAplicacao', '<=', $now)
            ->where('dataHoraFim', '>=', $now);
        }

        $ProvasList = $ProvasList->orderBy('idProva', 'desc')
            ->paginate($per_page);

        return ProvaResource::collection($ProvasList);
    }

    public function availableContests(Request $request)
    {
        $titulo = $request->input('titulo', '');
        $per_page = $request->input('per_page', 15);
        $dataHoraFim = $request->input('dataHoraFim');

        /** @var \App\Models\User $user */
        $user = auth()->user();
        $cpf = $user->cpf;
        $now = Carbon::now();

        $ProvasList = PROVA::query()
            ->where('titulo', 'LIKE', '%' . $titulo . '%')
            ->where('dataHoraAplicacao', '<=', $now)
            ->where('dataHoraFim', '>=', $now)
            ->whereNotIn('PROVA.idProva', function ($query) use ($cpf) {
                $query->select('idProva')
                    ->from('REALIZA_PROVA')
                    ->where('cpf', '=', $cpf)
                    ->where('finalizada', '=', true);
            });

        if ($dataHoraFim) {
            $ProvasList->whereDate('dataHoraFim', '=', $dataHoraFim);
        }

        if (!$user->hasRole('admin')) {
            $ProvasList->where('created_by', '=', $user->id);
        }

        $ProvasList = $ProvasList->orderBy('idProva', 'desc')
            ->paginate($per_page);

        return ProvaResource::collection($ProvasList);
    }

    public function verifyUnique(Request $request)
    {
        $titulo = $request->input('titulo');
        $Prova = PROVA::where('titulo', $titulo)->get();
        return ProvaResource::collection($Prova);
    }

    public function store(StorePROVARequest $request)
    {
        $validated = $request->validated();

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $userId = $user->id;

        $validated['created_by'] = $userId;

        $data = PROVA::create($validated);
        return ProvaResource::make($data);
    }

    public function updateQuestions(Request $request, PROVA $Prova)
    {
        $rules = [
            'idQuestao' => 'required|array',
            'idQuestao.*' => 'integer|exists:QUESTAO,idQuestao'
        ];

        $messages = [
            'idQuestao.required' => 'A prova deve possuir pelo menos uma questão.',
            'idQuestao.array' => 'As questões devem ser um array.',
            'idQuestao.*.integer' => 'Cada questão deve ser um número inteiro.',
            'idQuestao.*.exists' => 'Uma ou mais questões não existem.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        $Prova->abrange()->sync($validated['idQuestao']);

        return response()->json([
            'message' => 'Questões atualizadas com sucesso',
            'total_questions' => count($validated['idQuestao'])
        ], 200);
    }

    public function updateQuestionsWithPivot(Request $request, PROVA $Prova)
    {
        $rules = [
            'questoes' => 'required|array',
            'questoes.*.idQuestao' => 'required|integer|exists:QUESTAO,idQuestao',
            'questoes.*.pontuacao' => 'nullable|numeric'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        $syncData = [];
        foreach ($validated['questoes'] as $questao) {
            $syncData[$questao['idQuestao']] = [
                'pontuacao' => $questao['pontuacao'] ?? null
            ];
        }

        $Prova->abrange()->sync($syncData);

        return response()->json([
            'message' => 'Questões atualizadas com sucesso',
            'total_questions' => count($syncData)
        ], 200);
    }

    public function show(PROVA $Prova)
    {
        $Prova->load('questoes.alternativas');
        return ProvaResource::make($Prova);
    }

    public function update(UpdatePROVARequest $request, PROVA $Prova)
    {
        $validated = $request->validated();

        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $userId = $user ? $user->id : null;

        $validated['updatedByUser'] = $userId;

        $Prova->update($validated);
        return ProvaResource::make($Prova);
    }

    public function destroy(PROVA $Prova)
    {
        $deleted = $Prova->delete();
        return response()->json(['deleted' => $deleted]);
    }

    public function getQuestionIdsFromContest($idProva)
    {
        $data = DB::table('contem')
            ->select('idQuestao AS id')
            ->where('idProva', '=', $idProva)
            ->get();

        return ['data' => $data];
    }

    public function getAllsolvedContestsByUser()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $provas = DB::table('PROVA')
            ->select(
                'PROVA.*',
                DB::raw('COUNT(DISTINCT RESPONDE.idQuestao) as answered_count')
            )
            ->selectRaw(
                '(SELECT COUNT(DISTINCT r.idQuestao)
                    FROM RESPONDE r
                    INNER JOIN QUESTAO q ON r.idQuestao = q.idQuestao
                    WHERE r.idProva = PROVA.idProva
                    AND r.cpf = ?
                    AND q.opcaoCorreta = r.resposta
                ) as corrects_count',
                [$cpf]
            )
            ->join('contem', 'PROVA.idProva', '=', 'contem.idProva')
            ->join('QUESTAO', 'contem.idQuestao', '=', 'QUESTAO.idQuestao')
            ->leftJoin('RESPONDE', function ($join) use ($cpf) {
                $join->on('QUESTAO.idQuestao', '=', 'RESPONDE.idQuestao')
                    ->on('PROVA.idProva', '=', 'RESPONDE.idProva')
                    ->where('RESPONDE.cpf', '=', $cpf);
            })
            ->groupBy('PROVA.idProva')
            ->having('answered_count', '>', 0)
            ->paginate();

        return ProvaAnswerResource::collection($provas);
    }

    public function userContest(PROVA $Prova)
    {
        $idProva = $Prova->idProva;
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $realizaProva = DB::table('REALIZA_PROVA')
            ->where('cpf', '=', $cpf)
            ->where('idProva', '=', $idProva)
            ->first();

        if ($realizaProva && $realizaProva->finalizada) {
            return response()->json([
                'message' => 'Esta prova ja foi finalizada e nao pode ser acessada novamente.',
                'finalizada' => true
            ], 403);
        }

        $questionList = DB::table('contem')
            ->select('QUESTAO.idQuestao', 'QUESTAO.nome')
            ->join('QUESTAO', 'contem.idQuestao', '=', 'QUESTAO.idQuestao')
            ->where('contem.idProva', '=', $idProva)
            ->get();

        $Prova->questionList = $questionList;

        foreach ($Prova->questionList as $key => $question) {
            $Prova->questionList[$key]->alternativas = DB::table('ALTERNATIVA')
                ->select('descricao as alternativa', 'idAlternativa')
                ->where('idQuestao', '=', $question->idQuestao)
                ->get();
        }

        /** @phpstan-ignore-next-line */
        $Prova->finalizada = false;
        /** @phpstan-ignore-next-line */
        $Prova->dataHoraInicioUsuario = $realizaProva ? $realizaProva->dataHoraInicio : null;

        return ['data' => $Prova];
    }

    public function initStudentContest(Request $request)
    {
        $provaId = (int) $request->input('idProva');

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $existingRecord = DB::table('REALIZA_PROVA')
            ->where('cpf', '=', $cpf)
            ->where('idProva', '=', $provaId)
            ->first();

        if ($existingRecord && $existingRecord->finalizada) {
            return response()->json([
                'message' => 'Esta prova ja foi finalizada e nao pode ser refeita.',
                'finalizada' => true
            ], 403);
        }

        if (!$existingRecord) {
            DB::table('REALIZA_PROVA')->insert([
                'cpf' => $cpf,
                'idProva' => $provaId,
                'dataHoraInicio' => Carbon::now(),
                'dataHoraFim' => null,
                'finalizada' => false
            ]);
        }

        return ['data' => [
            'message' => 'Contest initialized',
            'idProva' => $provaId,
            'finalizada' => false
        ]];
    }

    public function checkProvaStatus(Request $request)
    {
        $idProva = (int) $request->input('idProva');
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $realizaProva = DB::table('REALIZA_PROVA')
            ->where('cpf', '=', $cpf)
            ->where('idProva', '=', $idProva)
            ->first();

        if (!$realizaProva) {
            return response()->json([
                'iniciada' => false,
                'finalizada' => false,
                'dataHoraInicio' => null,
                'dataHoraFim' => null
            ]);
        }

        return response()->json([
            'iniciada' => true,
            'finalizada' => (bool) $realizaProva->finalizada,
            'dataHoraInicio' => $realizaProva->dataHoraInicio,
            'dataHoraFim' => $realizaProva->dataHoraFim
        ]);
    }

    public function finalizeUserContest(Request $request)
    {
        $idProva = (int) $request->input('idProva');
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $existingRecord = DB::table('REALIZA_PROVA')
            ->where('cpf', '=', $cpf)
            ->where('idProva', '=', $idProva)
            ->first();

        if ($existingRecord && $existingRecord->finalizada) {
            return response()->json([
                'message' => 'Esta prova ja foi finalizada anteriormente.'
            ], 403);
        }

        DB::table('RESPONDE')
            ->where('cpf', '=', $cpf)
            ->where('idProva', '=', $idProva)
            ->update([
                'dataHoraResposta' => Carbon::now()
            ]);

        DB::table('REALIZA_PROVA')->updateOrInsert(
            ['cpf' => $cpf, 'idProva' => $idProva],
            [
                'dataHoraFim' => Carbon::now(),
                'finalizada' => true
            ]
        );

        return response()->json(['message' => 'Prova finalizada com sucesso']);
    }

    public function getProvaResults(Request $request)
    {
        $idProva = $request->input('idProva');

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $stats = PROVA::getStatsFromExam($idProva, $cpf);

        $questionResults = DB::table('QUESTAO')
            ->select(
                'QUESTAO.idQuestao',
                'QUESTAO.nome',
                'QUESTAO.opcaoCorreta',
                'RESPONDE.resposta',
                DB::raw('CASE WHEN RESPONDE.resposta IS NULL THEN NULL WHEN QUESTAO.opcaoCorreta = RESPONDE.resposta THEN 1 ELSE 0 END as correct')
            )
            ->join('contem', 'QUESTAO.idQuestao', '=', 'contem.idQuestao')
            ->leftJoin('RESPONDE', function ($join) use ($cpf, $idProva) {
                $join->on('QUESTAO.idQuestao', '=', 'RESPONDE.idQuestao')
                    ->where('RESPONDE.cpf', '=', $cpf)
                    ->where('RESPONDE.idProva', '=', $idProva);
            })
            ->where('contem.idProva', '=', $idProva)
            ->get();

        $data = [
            'stats' => $stats,
            'questionResults' => $questionResults
        ];

        return ['data' => $data];
    }

    public function getAll(Request $request){
        $examId = $request->input('examId');

        $contest_users = DB::table('RESPONDE')
            ->select(DB::raw('DISTINCT(users.id)'), 'users.cpf')
            ->where('RESPONDE.idProva', '=', $examId)
            ->join('users', 'RESPONDE.cpf' , '=' ,'users.cpf')
            ->get();

        $users_answers = [];

        foreach($contest_users as $user){
            $users_answers[$user->id] = DB::table('RESPONDE')
                ->select('RESPONDE.idQuestao', 'resposta', 'dataHoraResposta', 'RESPONDE.idProva')
                ->where('RESPONDE.idProva', '=', $examId)
                ->where('cpf', '=', $user->cpf)
                ->get();
        }

        return ['data' => $users_answers];
    }
}

<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\QUESTAO;
use App\Models\PROVA;
use App\Http\Requests\StoreQUESTAORequest;
use App\Http\Requests\UpdateQUESTAORequest;
use App\Http\Resources\QuestaoResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class QuestaoController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->QuestionFiltersRequest($request);

        $QuestaosList = QUESTAO::query()
            ->with('alternativas')
            ->when($filters['nome'], function ($query, $nome) {
                return $query->where('nome', 'LIKE', "%{$nome}%");
            })
            ->when($filters['idProva'], function ($query, $idProva) {
                return $query->where('idProva', $idProva);
            })
            ->paginate(15);

        return QuestaoResource::collection($QuestaosList);
    }

    public function QuestionFiltersRequest(Request $request)
    {
        return [
            'nome' => $request->input('nome') == 'null' ? null : $request->input('nome'),
            'idProva' => $request->input('idProva') == 'null' ? null : $request->input('idProva'),
        ];
    }

    public function studentIndex(Request $request)
    {
        $filters = $this->QuestionFiltersRequest($request);
        $filters['questionType'] = $request->input('questionType') == 'null' ? null : $request->input('questionType');
        $filters['questionMode'] = $request->input('questionMode') == 'null' ? null : $request->input('questionMode');

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $QuestaosList = QUESTAO::query()
            ->select('QUESTAO.idQuestao AS id', 'QUESTAO.nome', 'QUESTAO.opcaoCorreta')
            ->when($filters['nome'], function ($query, $nome) {
                return $query->where('nome', 'LIKE', "%{$nome}%");
            })
            ->when($filters['idProva'], function ($query, $idProva) {
                return $query->where('idProva', $idProva);
            });

        if ($filters['questionType'] == 1) {
            $QuestaosList = $QuestaosList->whereNotIn('QUESTAO.idQuestao', function ($query) use ($cpf) {
                $query->select('idQuestao')
                    ->from('RESPONDE')
                    ->where('cpf', '=', $cpf);
            });
        }

        if ($filters['questionMode'] == 0) {
            $QuestaosList = $QuestaosList->orderBy(DB::raw('RAND()'));
        }

        $QuestaosList = $QuestaosList->paginate(1);

        if (isset($QuestaosList[0])) {
            $idQ = $QuestaosList[0]->id;
            $QuestaosList[0]->alternativas = DB::table('ALTERNATIVA')
                ->select('idAlternativa AS id', 'descricao AS alternativa')
                ->where('idQuestao', '=', $idQ)
                ->get()
                ->toArray();
        }

        return $QuestaosList;
    }

    public function verifyUnique(Request $request)
    {
        $nome = $request->input('nome');
        $Questao = QUESTAO::where('nome', $nome)->get();
        return QuestaoResource::collection($Questao);
    }

    public function store(StoreQUESTAORequest $request)
    {
        $validated = $request->validated();
        $question = QUESTAO::create($validated);

        return QuestaoResource::make($question);
    }

    public function show_simple($idQuestao)
    {
        $question = DB::table('QUESTAO')
            ->select('QUESTAO.idQuestao AS id', 'nome', 'resposta')
            ->leftJoin('RESPONDE', 'QUESTAO.idQuestao', '=', 'RESPONDE.idQuestao')
            ->where('QUESTAO.idQuestao', '=', $idQuestao)
            ->first();

        if ($question) {
            $question->alternativas = DB::table('ALTERNATIVA')
                ->select('idAlternativa as id', 'descricao as alternativa')
                ->where('idQuestao', '=', $question->id)
                ->get();
        }

        return ['data' => $question];
    }

    public function getQuestionFromExam($idProva, $idQuestao)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $question = DB::table('QUESTAO')
            ->select('QUESTAO.idQuestao AS id', 'QUESTAO.nome', 'QUESTAO.descricao', 'RESPONDE.resposta')
            ->join('contem', 'QUESTAO.idQuestao', '=', 'contem.idQuestao')
            ->leftJoin('RESPONDE', function ($query) use ($cpf) {
                $query->on('QUESTAO.idQuestao', '=', 'RESPONDE.idQuestao')
                    ->where('RESPONDE.cpf', '=', $cpf);
            })
            ->where('contem.idProva', '=', $idProva)
            ->where('QUESTAO.idQuestao', '=', $idQuestao)
            ->first();

        if ($question) {
            $question->alternativas = DB::table('ALTERNATIVA')
                ->select('idAlternativa as id', 'descricao as alternativa')
                ->where('idQuestao', '=', $question->id)
                ->get();
        }

        return ['data' => $question];
    }

    public function show(QUESTAO $Questao)
    {
        $data = QuestaoResource::make(
            $Questao->load('alternativas', 'provas')
        );
        return $data;
    }

    public function updateUserQuestionAnswer(Request $request, QUESTAO $Questao)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $rules = [
            'selectedId' => 'nullable|numeric',
        ];

        $validator = Validator::make($request->all(), $rules, [
            'selectedId.numeric' => 'A resposta deve ser do tipo numérica',
        ]);

        $validated = $validator->validate();

        if ($validator->fails()) {
            return response()->json(['message' => 'Não foi possível validar a resposta informada'], 400);
        }

        // Verify if alternative belongs to question
        if (!DB::table('ALTERNATIVA')
            ->where('idAlternativa', '=', $validated['selectedId'])
            ->where('idQuestao', '=', $Questao->idQuestao)
            ->exists()
        ) {
            return ['data' => [], 'message' => "A alternativa não condiz com a questão, por favor tente novamente"];
        }

        DB::table('RESPONDE')->updateOrInsert(
            [
                'cpf' => $cpf,
                'idQuestao' => $Questao->idQuestao,
            ],
            [
                'resposta' => $validated['selectedId'],
                'dataHoraResposta' => date('Y-m-d'),
            ]
        );

        return response()->json(['message' => 'Resposta registrada com sucesso']);
    }

    public function update(UpdateQUESTAORequest $request, QUESTAO $Questao)
    {
        $validated = $request->validated();
        $Questao->update($validated);

        return QuestaoResource::make($Questao);
    }

    public function getQuestionListByUserResponse(Request $request)
    {
        $questionList = $request->input('questionList', []);
        if (is_string($questionList[0] ?? null)) {
            $questionList = explode(',', $questionList[0]);
        }

        $idProva = $request->input('idProva');
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;
        $data = [];
        $error = '';

        //return ['data' => [$idProva, $cpf]];
        //if (PROVA::contestEnded($idProva, $cpf)) {
        $userRespondeData = QUESTAO::with('alternativas')
            ->with(['responde' => function ($query) use ($cpf) {
                $query->where('cpf', '=', $cpf)
                    ->orderBy('dataHoraResposta', 'DESC');
            }])
            ->whereIn('idQuestao', $questionList)
            ->get();

        $data = QuestaoResource::collection($userRespondeData);
        //}
        //else {
        //$error = 'É necessário finalizar a prova antes de prosseguir para a visualização do resultado';
        //}

        return ['data' => $data, 'error' => $error];
    }

    public function destroy(QUESTAO $Questao)
    {
        $deleted = $Questao->delete();
        return response()->json(['deleted' => $deleted]);
    }

    public function getSingleQuestionResponse(Request $request)
    {
        $question = $request->input('questionList', [])[0] ?? null;

        if (!$question) {
            return response()->json(['error' => 'Question ID not provided'], 400);
        }

        $data['alternativaCorreta'] = DB::table('QUESTAO')
            ->select('QUESTAO.idQuestao', 'QUESTAO.opcaoCorreta', 'ALTERNATIVA.descricao as alternativa')
            ->join('ALTERNATIVA', 'QUESTAO.opcaoCorreta', 'ALTERNATIVA.idAlternativa')
            ->where('QUESTAO.idQuestao', $question)
            ->first();

        return ['data' => $data];
    }
}

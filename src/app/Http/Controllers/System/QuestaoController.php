<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\AREA_CONHECIMENTO;
use App\Models\PROVA;
use App\Models\QUESTAO;
use App\Models\APLICACAO_PROVA;
use App\Http\Requests\StoreQUESTAORequest;
use App\Http\Requests\UpdateQUESTAORequest;
use App\Http\Resources\QuestaoResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class QuestaoController extends Controller
{
    //Tested
    public function index(Request $request)
    {
        $filters = $this->QuestionFiltersRequest($request);

        $QuestaosList = QUESTAO::query()
            ->with('alternativas')
            ->when($filters['descricao'], function ($query, $descricao) {
                return $query->where('descricao', 'LIKE', "%{$descricao}%");
            })
            // ->join('contem', 'QUESTAO.idQuestao', '=', 'contem.idQuestao')
            ->when($filters['idProva'], function ($query, $idProva) {
                return $query->join('contem', 'QUESTAO.idQuestao', '=', 'contem.idQuestao')
                    ->join('APLICACAO_PROVA', 'APLICACAO_PROVA.idAplicacao', '=', 'contem.idAplicacao')
                    ->where('APLICACAO_PROVA.idProva', $idProva);
            })
            ->when($filters['areaConhecimento'], function ($query, $areaConhecimento) {
                return $query->whereHas('area', function ($q) use ($areaConhecimento) {
                    $q->where('sigla', $areaConhecimento);
                });
            })
            ->groupBy('QUESTAO.idQuestao')
            ->paginate(15);

        return QuestaoResource::collection($QuestaosList);
    }

    public function questionsPerArea()
    {
        $data = QUESTAO::query()
            ->join('AREA_CONHECIMENTO', 'QUESTAO.idArea', '=', 'AREA_CONHECIMENTO.idArea')
            ->selectRaw('AREA_CONHECIMENTO.sigla as area, COUNT(*) as total')
            ->groupBy('AREA_CONHECIMENTO.sigla')
            ->orderByDesc('total')
            ->get();

        return response()->json(['data' => $data]);
    }

    public function QuestionFiltersRequest(Request $request)
    {
        return [
            'descricao' => $request->input('descricao') == 'null' ? null : $request->input('descricao'),
            'idProva' => $request->input('idProva') == 'null' ? null : $request->input('idProva'),
            'areaConhecimento' => $request->input('areaConhecimento') == 'null' ? null : $request->input('areaConhecimento'),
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
            ->select('QUESTAO.idQuestao AS id', 'QUESTAO.descricao')
            ->when($filters['descricao'], function ($query, $descricao) {
                return $query->where('QUESTAO.descricao', 'LIKE', "%{$descricao}%");
            })
            ->when($filters['idProva'], function ($query, $idProva) {
                return $query->join('contem', 'QUESTAO.idQuestao', '=', 'contem.idQuestao')
                    ->join('APLICACAO_PROVA', 'APLICACAO_PROVA.idAplicacao', '=', 'contem.idAplicacao')
                    ->where('APLICACAO_PROVA.idProva', $idProva);
            });

        if ($filters['questionType'] == 1) {
            $QuestaosList = $QuestaosList->whereNotIn('QUESTAO.idQuestao', function ($query) use ($cpf) {
                $query->select('idQuestao')
                    ->from('RESPOSTA')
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
        $descricao = $request->input('descricao');
        $Questao = QUESTAO::where('descricao', $descricao)->get();
        return QuestaoResource::collection($Questao);
    }

    public function store(StoreQUESTAORequest $request)
    {
        $validated = $request->validated();
        $idProva = $validated['idProva'] ?? null;
        unset($validated['idProva']);

        $aplicacao = null;
        if ($idProva) {
            $idArea = AREA_CONHECIMENTO::where('sigla', $validated['areaConhecimento'])->value('idArea');
            /** @var PROVA $prova */
            $prova = PROVA::findOrFail($idProva);
            $aplicacao = $prova->aplicacaoDaArea($idArea);
            if (!$aplicacao) {
                throw ValidationException::withMessages([
                    'idProva' => 'Esta prova não tem aplicação da área da questão.',
                ]);
            }
        }

        /** @var QUESTAO $question */
        $question = QUESTAO::create($validated);

        if ($aplicacao) {
            $aplicacao->questoes()->attach($question->idQuestao);
        }

        return QuestaoResource::make($question)->response()->setStatusCode(201);
    }

    //Testing
    public function show_simple($idQuestao)
    {
        $question = DB::table('QUESTAO')
            ->select('QUESTAO.idQuestao AS id', 'QUESTAO.descricao', 'resposta')
            ->leftJoin('RESPOSTA', 'QUESTAO.idQuestao', '=', 'RESPOSTA.idQuestao')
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

    public function getQuestionFromExam($idAplicacao, $idQuestao)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $question = DB::table('QUESTAO')
            ->select('QUESTAO.idQuestao AS id', 'QUESTAO.descricao', 'QUESTAO.observacao', 'RESPOSTA.resposta')
            ->join('contem', 'QUESTAO.idQuestao', '=', 'contem.idQuestao')
            ->leftJoin('RESPOSTA', function ($query) use ($cpf, $idAplicacao) {
                $query->on('QUESTAO.idQuestao', '=', 'RESPOSTA.idQuestao')
                    ->where('RESPOSTA.cpf', '=', $cpf)
                    ->where('RESPOSTA.idAplicacao', '=', $idAplicacao);
            })
            ->where('contem.idAplicacao', '=', $idAplicacao)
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
            $Questao->load('alternativas', 'aplicacoes.prova')
        );
        return $data;
    }

    public function updateUserQuestionAnswer(Request $request, QUESTAO $Questao)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;

        $rules = [
            'selectedId'  => 'required|numeric',
            'idAplicacao' => 'required|numeric|exists:APLICACAO_PROVA,idAplicacao',
        ];

        $validator = Validator::make($request->all(), $rules, [
            'selectedId.required'  => 'A resposta e obrigatoria',
            'selectedId.numeric'   => 'A resposta deve ser do tipo numerica',
            'idAplicacao.required' => 'O identificador da aplicacao e obrigatorio',
            'idAplicacao.exists'   => 'A aplicacao informada nao existe',
        ]);

        if ($validator->fails()) {
            Log::error('Validation failed', ['errors' => $validator->errors()]);
            return response()->json([
                'message' => 'Nao foi possivel validar a resposta informada',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        $realizaProva = DB::table('realiza_prova')
            ->where('cpf', '=', $cpf)
            ->where('idAplicacao', '=', $validated['idAplicacao'])
            ->first();

        if ($realizaProva && $realizaProva->finalizada) {
            return response()->json([
                'message' => 'Esta prova ja foi finalizada. Nao e possivel alterar respostas.',
            ], 403);
        }

        Log::info('Validated data', ['validated' => $validated]);

        if (!DB::table('ALTERNATIVA')
            ->where('idAlternativa', '=', $validated['selectedId'])
            ->where('idQuestao', '=', $Questao->idQuestao)
            ->exists()
        ) {
            Log::error('Alternativa nao encontrada', [
                'selectedId' => $validated['selectedId'],
                'idQuestao'  => $Questao->idQuestao,
            ]);
            return response()->json([
                'message' => 'A alternativa nao condiz com a questao, por favor tente novamente',
            ], 400);
        }

        if (!DB::table('contem')
            ->where('idQuestao', '=', $Questao->idQuestao)
            ->where('idAplicacao', '=', $validated['idAplicacao'])
            ->exists()
        ) {
            Log::error('Questao nao pertence a prova', [
                'idQuestao'   => $Questao->idQuestao,
                'idAplicacao' => $validated['idAplicacao'],
            ]);
            return response()->json([
                'message' => 'A questao nao pertence a prova informada',
            ], 400);
        }

        $dataToSave = [
            'cpf'              => $cpf,
            'idQuestao'        => $Questao->idQuestao,
            'idAplicacao'      => $validated['idAplicacao'],
            'resposta'         => $validated['selectedId'],
            'dataHoraResposta' => date('Y-m-d H:i:s'),
        ];

        Log::info('Saving to RESPOSTA', ['data' => $dataToSave]);

        DB::table('RESPOSTA')->updateOrInsert(
            [
                'cpf'         => $cpf,
                'idQuestao'   => $Questao->idQuestao,
                'idAplicacao' => $validated['idAplicacao'],
            ],
            [
                'resposta'         => $validated['selectedId'],
                'dataHoraResposta' => date('Y-m-d H:i:s'),
            ]
        );

        return response()->json([
            'message' => 'Resposta registrada com sucesso',
            'debug'   => $dataToSave,
        ]);
    }

    public function update(UpdateQUESTAORequest $request, QUESTAO $Questao)
    {
        $validated = $request->validated();
        $hasIdProva = array_key_exists('idProva', $validated);
        $idProva = $validated['idProva'] ?? null;
        unset($validated['idProva']);

        DB::transaction(function () use ($Questao, $validated, $hasIdProva, $idProva) {
            $Questao->update($validated);

            if ($hasIdProva) {
                if ($idProva) {
                    /** @var PROVA $prova */
                    $prova = PROVA::findOrFail($idProva);
                    $aplicacao = $prova->aplicacaoDaArea($Questao->idArea);
                    if (!$aplicacao) {
                        throw ValidationException::withMessages([
                            'idProva' => 'Esta prova não tem aplicação da área da questão.',
                        ]);
                    }
                    $Questao->aplicacoes()->sync([$aplicacao->idAplicacao]);
                } else {
                    $Questao->aplicacoes()->detach();
                }
            }
        });

        return QuestaoResource::make($Questao);
    }

    public function getQuestionListByUserResponse(Request $request)
    {

        /**
         * $aplicacao = DB::table('APLICACAO_PROVA')
         *  ->where('idAplicacao', $idAplicacao)
         *  ->first();
         *  if ($aplicacao === null) {
         *      return ['data' => null, 'error' => 'Aplicação não encontrada.'];
         *  }
         *  $agora = Carbon::now();
         *  $fim = Carbon::parse($aplicacao->dataHoraFim);
         *  if ($agora->lessThanOrEqualTo($fim)) {
         *      return ['data' => null, 'error' => 'O resultado fica disponível após ' . $fim->format('d/m/Y H:i') . '.'];
         *  }
         * 
         * 
         */
        

        $idAplicacao = $request->input('idAplicacao');

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cpf = $user->cpf;
        $error = '';

        $userRespondeData = DB::table("contem")
            ->select("QUESTAO.idQuestao AS id","RESPOSTA.resposta", "QUESTAO.descricao", "QUESTAO.observacao", "QUESTAO.dificuldade", "AREA_CONHECIMENTO.nome")
            ->join("QUESTAO", "contem.idQuestao", "=", "QUESTAO.idQuestao")
            ->leftJoin("RESPOSTA", function ($join) use ($cpf, $idAplicacao) {
                $join->on("QUESTAO.idQuestao", "=", "RESPOSTA.idQuestao")
                    ->where("RESPOSTA.cpf", "=", $cpf)
                    ->where("RESPOSTA.idAplicacao", "=", $idAplicacao);
            })
            ->leftJoin("AREA_CONHECIMENTO", "QUESTAO.idArea", "=", "AREA_CONHECIMENTO.idArea")
            ->where("contem.idAplicacao", "=", $idAplicacao)
            ->orderBy("contem.idQuestao")
            ->get();
        
        $respostas = [];

        if(sizeof($userRespondeData) > 0){
            foreach($userRespondeData as $resposta){
                $resposta->alternativas = DB::table("ALTERNATIVA")
                    ->select("ALTERNATIVA.idAlternativa AS id", "descricao", "ALTERNATIVA.idQuestao", "ALTERNATIVA.alternativaCorreta" )
                    ->where("idQuestao", "=", $resposta->id)
                    ->get();

                $resposta->respostas = ($resposta->resposta === null) ? [] : [["resposta" => $resposta->resposta]];
  
                $respostas[] = $resposta;
            }
        }    


        return ['data' => $respostas, 'error' => $error];
        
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

        $data['alternativaCorreta'] = DB::table('ALTERNATIVA')
            ->select('idAlternativa', 'descricao as alternativa', 'idQuestao')
            ->where('idQuestao', $question)
            ->where('alternativaCorreta', true)
            ->first();

        return ['data' => $data];
    }
}

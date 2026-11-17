<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * Class PROVA
 *
 * @property int $idProva
 * @property string|null $titulo
 * @property int|null $tempoMaximo
 * @property int|null $createdBy
 * @property string|null $ultimaAnalise
 * @property Collection|object $questionList
 *
 * @property Collection|QUESTAO[] $questoes
 * @property Collection|APLICACAO_PROVA[] $aplicacoes
 * @property User|null $creator
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 *
 * @package App\Models
 */
class PROVA extends Model
{
    use HasFactory;

    protected $table = 'PROVA';
    protected $primaryKey = 'idProva';
    public $incrementing = true;
    public $timestamps = false;

    protected $casts = [
        'idProva' => 'int',
        'anoAplicacao' => 'int',
        'tempoMaximo' => 'int',
        'createdBy' => 'int',
        'salvarTempoResposta' => 'boolean',
        'ultimaAnalise' => 'string',
    ];

    protected $fillable = [
        'titulo',
        'anoAplicacao',
        'serie',
        'periodo',
        'bimestre',
        'tempoMaximo',
        'createdBy',
        'salvarTempoResposta',
        'ultimaAnalise',
    ];

    public function questoes()
    {
        /** @phpstan-ignore-next-line */
        return $this->belongsToMany(
            QUESTAO::class,
            'contem',
            'idProva',
            'idQuestao'
        )->orderBy('contem.idQuestao');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'createdBy', 'id');
    }


    public function abrange()
    {
        return $this->questoes();
    }

    public function aplicacoes()
    {
        return $this->hasMany(APLICACAO_PROVA::class, 'idProva', 'idProva');
    }

    public function turmas()
    {
        /** @phpstan-ignore-next-line */
        return $this->hasMany(PROVA_TURMA::class, 'idProva', 'idProva')->orderBy('letra');
    }

    /**
     * Provas do mesmo ano, série, período e bimestre não dividem turma (mesma regra do import).
     * Devolve a mensagem de erro, ou null se não houver conflito. Na edição, $idProva é a própria prova.
     */
    public static function conflitoDeTurmas(array $dados, ?int $idProva = null): ?string
    {
        $conflitos = DB::table('PROVA as p')
            ->join('PROVA_TURMA as t', 't.idProva', '=', 'p.idProva')
            ->when($idProva, fn ($query) => $query->where('p.idProva', '<>', $idProva))
            ->where('p.anoAplicacao', $dados['anoAplicacao'])
            ->where('p.serie', (string) $dados['serie'])
            ->where('p.periodo', $dados['periodo'])
            ->where('p.bimestre', $dados['bimestre'])
            ->whereIn('t.letra', $dados['turmas'])
            ->orderBy('p.idProva')
            ->orderBy('t.letra')
            ->get(['p.idProva', 't.letra']);

        if ($conflitos->isEmpty()) {
            return null;
        }

        $provas = $conflitos->groupBy('idProva')
            ->map(fn ($linhas, $id) => "prova {$id} (" . $linhas->pluck('letra')->implode(', ') . ')')
            ->implode('; ');

        return "Turmas já usadas em outra prova do mesmo ano, série, período e bimestre: {$provas}.";
    }

    /**
     * idProva da prova com exatamente esta identificação (mesmo ano, série, período, bimestre
     * e mesmo conjunto de turmas), ou null. É a prova que um reimport atualiza.
     */
    public static function idComMesmasTurmas(array $dados): ?int
    {
        $turmas = $dados['turmas'];
        sort($turmas);

        $idProva = DB::table('PROVA as p')
            ->join('PROVA_TURMA as t', 't.idProva', '=', 'p.idProva')
            ->where('p.anoAplicacao', $dados['anoAplicacao'])
            ->where('p.serie', (string) $dados['serie'])
            ->where('p.periodo', $dados['periodo'])
            ->where('p.bimestre', $dados['bimestre'])
            ->groupBy('p.idProva')
            ->havingRaw("GROUP_CONCAT(t.letra ORDER BY t.letra SEPARATOR '') = ?", [implode('', $turmas)])
            ->value('p.idProva');

        return $idProva === null ? null : (int) $idProva;
    }

    /**
     * Título no formato do import ('3 ano - matutino - 2B - HIJKLMN'). A coluna titulo ainda
     * é obrigatória; isto sai quando o Resource passar a montar o título a partir dos campos.
     */
    public static function tituloGerado(array $dados, array $turmas): string
    {
        sort($turmas);
        return "{$dados['serie']} ano - {$dados['periodo']} - {$dados['bimestre']} - " . implode('', $turmas);
    }

    public function realizacoes()
    {
        return $this->hasManyThrough(
            REALIZA_PROVA::class,
            APLICACAO_PROVA::class,
            'idProva',
            'idAplicacao',
            'idProva',
            'idAplicacao'
        );
    }

    public static function isFinalizadaByUser($idProva, $cpf)
    {
        return DB::table('realiza_prova')
            ->join('APLICACAO_PROVA', 'realiza_prova.idAplicacao', '=', 'APLICACAO_PROVA.idAplicacao')
            ->where('realiza_prova.cpf', '=', $cpf)
            ->where('APLICACAO_PROVA.idProva', '=', $idProva)
            ->where('realiza_prova.finalizada', '=', true)
            ->exists();
    }

    public static function contestEnded($idAplicacao, $cpf = null)
    {
        if (!$cpf) {
            /** @var \App\Models\User|null $user */
            $user = Auth::user();
            $cpf = $user ? $user->cpf : null;
        }

        if (!$cpf) {
            return false;
        }

        $idProva = DB::table('APLICACAO_PROVA')
            ->where('idAplicacao', $idAplicacao)
            ->value('idProva');

        $totalQuestions = DB::table('contem')
            ->where('idProva', $idProva)
            ->count();

        if ($totalQuestions == 0) {
            return false;
        }

        $answeredQuestions = DB::table('RESPOSTA')
            ->where('cpf', $cpf)
            ->where('idAplicacao', $idAplicacao)
            ->count();

        return $answeredQuestions >= $totalQuestions;
    }

    public static function getStatsFromExam($idAplicacao, $cpf = null)
    {
        if (!$cpf) {
            /** @var \App\Models\User|null $user */
            $user = Auth::user();
            $cpf = $user ? $user->cpf : null;
        }

        if (!$cpf) {
            return [
                'TotalQuestions' => 0,
                'correctQuestions' => 0,
                'wrongQuestions' => 0,
                'unansweredQuestions' => 0,
            ];
        }

        $idProva = DB::table('APLICACAO_PROVA')
            ->where('idAplicacao', $idAplicacao)
            ->value('idProva');

        $totalQuestions = DB::table('contem')
            ->where('idProva', $idProva)
            ->count();

        $correctQuestions = DB::table('RESPOSTA')
            ->join('ALTERNATIVA', function ($join) {
                $join->on('RESPOSTA.resposta', '=', 'ALTERNATIVA.idAlternativa')
                    ->where('ALTERNATIVA.alternativaCorreta', '=', true);
            })
            ->where('RESPOSTA.idAplicacao', $idAplicacao)
            ->where('RESPOSTA.cpf', $cpf)
            ->count();

        $wrongQuestions = DB::table('RESPOSTA')
            ->leftJoin('ALTERNATIVA', function ($join) {
                $join->on('RESPOSTA.resposta', '=', 'ALTERNATIVA.idAlternativa')
                    ->where('ALTERNATIVA.alternativaCorreta', '=', true);
            })
            ->where('RESPOSTA.idAplicacao', $idAplicacao)
            ->where('RESPOSTA.cpf', $cpf)
            ->whereNull('ALTERNATIVA.idAlternativa')
            ->count();

        $answeredQuestions = $correctQuestions + $wrongQuestions;
        $unansweredQuestions = $totalQuestions - $answeredQuestions;

        return [
            'TotalQuestions' => $totalQuestions,
            'correctQuestions' => $correctQuestions,
            'wrongQuestions' => $wrongQuestions,
            'unansweredQuestions' => $unansweredQuestions,
        ];
    }

}

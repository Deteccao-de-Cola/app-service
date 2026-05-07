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
        'idProva'            => 'int',
        'tempoMaximo'        => 'int',
        'createdBy'          => 'int',
        'salvarTempoResposta' => 'boolean',
        'last_analyses'      => 'string',
    ];

    protected $fillable = [
        'titulo',
        'tempoMaximo',
        'createdBy',
        'salvarTempoResposta',
        'last_analyses',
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

        $answeredQuestions = DB::table('RESPONDE')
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
                'TotalQuestions'     => 0,
                'correctQuestions'   => 0,
                'wrongQuestions'     => 0,
                'unansweredQuestions' => 0,
            ];
        }

        $idProva = DB::table('APLICACAO_PROVA')
            ->where('idAplicacao', $idAplicacao)
            ->value('idProva');

        $totalQuestions = DB::table('contem')
            ->where('idProva', $idProva)
            ->count();

        $correctQuestions = DB::table('RESPONDE')
            ->join('ALTERNATIVA', function ($join) {
                $join->on('RESPONDE.resposta', '=', 'ALTERNATIVA.idAlternativa')
                     ->where('ALTERNATIVA.alternativaCorreta', '=', true);
            })
            ->where('RESPONDE.idAplicacao', $idAplicacao)
            ->where('RESPONDE.cpf', $cpf)
            ->count();

        $wrongQuestions = DB::table('RESPONDE')
            ->leftJoin('ALTERNATIVA', function ($join) {
                $join->on('RESPONDE.resposta', '=', 'ALTERNATIVA.idAlternativa')
                     ->where('ALTERNATIVA.alternativaCorreta', '=', true);
            })
            ->where('RESPONDE.idAplicacao', $idAplicacao)
            ->where('RESPONDE.cpf', $cpf)
            ->whereNull('ALTERNATIVA.idAlternativa')
            ->count();

        $answeredQuestions = $correctQuestions + $wrongQuestions;
        $unansweredQuestions = $totalQuestions - $answeredQuestions;

        return [
            'TotalQuestions'     => $totalQuestions,
            'correctQuestions'   => $correctQuestions,
            'wrongQuestions'     => $wrongQuestions,
            'unansweredQuestions' => $unansweredQuestions,
        ];
    }

}

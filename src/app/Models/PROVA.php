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
 * @property Carbon|null $dataHoraAplicacao
 * @property Carbon|null $dataHoraInicio
 * @property Carbon|null $dataHoraFim
 * @property int|null $createdBy
 * @property Collection|object $questionList
 *
 * @property Collection|QUESTAO[] $questoes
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
        'tempoMaximo' => 'int',
        'dataHoraAplicacao' => 'date',
        'dataHoraInicio' => 'datetime',
        'dataHoraFim' => 'datetime',
        'createdBy' => 'int',
        'salvarTempoResposta' => 'boolean'
    ];

    protected $fillable = [
        'titulo',
        'tempoMaximo',
        'dataHoraAplicacao',
        'dataHoraInicio',
        'dataHoraFim',
        'createdBy',
        'salvarTempoResposta'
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

    public function realizacoes()
    {
        return $this->hasMany(realiza_prova::class, 'idProva', 'idProva');
    }

    public static function isFinalizadaByUser($idProva, $cpf)
    {
        $registro = DB::table('realiza_prova')
            ->where('cpf', '=', $cpf)
            ->where('idProva', '=', $idProva)
            ->first();

        return $registro && $registro->finalizada;
    }

    public static function contestEnded($idProva, $cpf = null)
    {
        if (!$cpf) {
            /** @var \App\Models\User|null $user */
            $user = Auth::user();
            $cpf = $user ? $user->cpf : null;
        }

        if (!$cpf) {
            return false;
        }

        $totalQuestions = DB::table('contem')
            ->where('idProva', $idProva)
            ->count();

        if ($totalQuestions == 0) {
            return false;
        }

        $answeredQuestions = DB::table('RESPONDE')
            ->where('cpf', $cpf)
            ->where('idProva', $idProva)
            ->count();

        return $answeredQuestions >= $totalQuestions;
    }


    public static function getStatsFromExam($idProva, $cpf = null)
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
                'unansweredQuestions' => 0
            ];
        }

        $totalQuestions = DB::table('contem')
            ->where('idProva', $idProva)
            ->count();

        $correctQuestions = DB::table('QUESTAO')
            ->join('RESPONDE', 'QUESTAO.idQuestao', '=', 'RESPONDE.idQuestao')
            ->where('RESPONDE.idProva', $idProva)
            ->where('RESPONDE.cpf', $cpf)
            ->whereColumn('QUESTAO.opcaoCorreta', '=', 'RESPONDE.resposta')
            ->count();

        $wrongQuestions = DB::table('QUESTAO')
            ->join('RESPONDE', 'QUESTAO.idQuestao', '=', 'RESPONDE.idQuestao')
            ->where('RESPONDE.idProva', $idProva)
            ->where('RESPONDE.cpf', $cpf)
            ->whereColumn('QUESTAO.opcaoCorreta', '!=', 'RESPONDE.resposta')
            ->count();

        $answeredQuestions = $correctQuestions + $wrongQuestions;
        $unansweredQuestions = $totalQuestions - $answeredQuestions;

        return [
            'TotalQuestions' => $totalQuestions,
            'correctQuestions' => $correctQuestions,
            'wrongQuestions' => $wrongQuestions,
            'unansweredQuestions' => $unansweredQuestions
        ];
    }

}

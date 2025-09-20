<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PROVA
 *
 * @property int $idProva
 * @property string $titulo
 * @property int|null $tempoMaximo
 * @property Carbon|null $dataHoraAplicacao
 * @property Carbon|null $dataHoraInicio
 * @property Carbon|null $dataHoraFim
 *
 * @property Collection|QUESTAO[] $q_u_e_s_t_a_o_s
 *
 * @package App\Models
 */
class PROVA extends Model
{
    protected $table = 'PROVA';
    protected $primaryKey = 'idProva';
    public $timestamps = false;

    protected $casts = [
        'tempoMaximo' => 'int',
        'dataHoraAplicacao' => 'datetime',
        'dataHoraInicio' => 'datetime',
        'dataHoraFim' => 'datetime'
    ];

    protected $fillable = [
        'titulo',
        'tempoMaximo',
        'dataHoraAplicacao',
        'dataHoraInicio',
        'dataHoraFim'
    ];

    public function questoes()
    {
        return $this->hasMany(QUESTAO::class, 'idProva');
    }
}

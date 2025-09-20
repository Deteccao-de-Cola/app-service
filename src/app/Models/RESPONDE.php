<?php

/**
* Created by Reliese Model.
*/

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class RESPONDE
 *
 * @property int $cpf
 * @property int $idQuestao
 * @property int|null $resposta
 * @property Carbon|null $dataHoraResposta
 *
 * @property QUESTAO $questao
 * @property User $user
 *
 * @package App\Models
 */
class RESPONDE extends Model
{
    protected $table = 'RESPONDE';
    public $incrementing = false;
    public $timestamps = false;

    protected $casts = [
        'cpf' => 'int',
        'idQuestao' => 'int',
        'resposta' => 'int',
        'dataHoraResposta' => 'datetime'
    ];

    protected $fillable = [
        'resposta',
        'dataHoraResposta'
    ];

    public function questao()
    {
        return $this->belongsTo(QUESTAO::class, 'idQuestao');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'cpf', 'cpf');
    }
}

<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ALTERNATIVA
 *
 * @property int $idAlternativa
 * @property string|null $descricao
 * @property int $idQuestao
 *
 * @property QUESTAO $q_u_e_s_t_a_o
 *
 * @package App\Models
 */
class ALTERNATIVA extends Model
{
    protected $table = 'ALTERNATIVA';
    protected $primaryKey = 'idAlternativa';
    public $timestamps = false;

    protected $casts = [
        'idQuestao' => 'int'
    ];

    protected $fillable = [
        'descricao',
        'idQuestao'
    ];

    public function q_u_e_s_t_a_o()
    {
        return $this->belongsTo(QUESTAO::class, 'idQuestao');
    }
}

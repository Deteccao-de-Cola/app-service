<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RESPONDE extends Model
{
    use HasFactory;

    protected $table = 'RESPONDE';
    protected $primaryKey = 'idResposta';
    public $incrementing = true;
    public $timestamps = false;

    protected $casts = [
        'idResposta'       => 'int',
        'cpf'              => 'int',
        'idQuestao'        => 'int',
        'idAplicacao'      => 'int',
        'resposta'         => 'int',
        'dataHoraResposta' => 'datetime',
    ];

    protected $fillable = [
        'cpf',
        'idQuestao',
        'idAplicacao',
        'resposta',
        'dataHoraResposta',
    ];

    public function questao()
    {
        return $this->belongsTo(QUESTAO::class, 'idQuestao', 'idQuestao');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'cpf', 'cpf');
    }

    public function aplicacao()
    {
        return $this->belongsTo(APLICACAO_PROVA::class, 'idAplicacao', 'idAplicacao');
    }

}

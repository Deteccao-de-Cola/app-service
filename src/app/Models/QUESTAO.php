<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class QUESTAO
 *
 * @property int $idQuestao
 * @property string|null $nome
 * @property string|null $descricao
 * @property int|null $opcaoCorreta
 * @property int|null $idProva
 *
 * @property PROVA|null $prova
 * @property Collection|ALTERNATIVA[] $alternativas
 * @property Collection|RESPONDE[] $respostas
 *
 * @package App\Models
 */
class QUESTAO extends Model
{
    use HasFactory;

    protected $table = 'QUESTAO';
    protected $primaryKey = 'idQuestao';
    public $incrementing = true;
    public $timestamps = false;
    protected $hidden = ['pivot'];

    protected $casts = [
        'idQuestao' => 'int',
        'opcaoCorreta' => 'int',
        'idProva' => 'int'
    ];

    protected $fillable = [
        'nome',
        'descricao',
        'opcaoCorreta',
        'idProva'
    ];

    public function prova()
    {
        return $this->belongsTo(PROVA::class, 'idProva', 'idProva');
    }

    public function alternativas()
    {
        return $this->hasMany(ALTERNATIVA::class, 'idQuestao', 'idQuestao');
    }

    public function respostas()
    {
        return $this->hasMany(RESPONDE::class, 'idQuestao', 'idQuestao');
    }

    public function responde()
    {
        return $this->hasMany(RESPONDE::class, 'idQuestao', 'idQuestao');
    }
}
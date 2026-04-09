<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class ALTERNATIVA
 *
 * @property int $idAlternativa
 * @property string|null $descricao
 * @property int $idQuestao
 *
 * @property QUESTAO $questao
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 *
 * @package App\Models
 */
class ALTERNATIVA extends Model
{
    use HasFactory;

    protected $table = 'ALTERNATIVA';
    protected $primaryKey = 'idAlternativa';
    public $incrementing = true;
    public $timestamps = false;

    protected $casts = [
        'idAlternativa'    => 'int',
        'idQuestao'        => 'int',
        'alternativaCorreta' => 'boolean',
    ];

    protected $fillable = [
        'descricao',
        'idQuestao',
        'alternativaCorreta',
    ];

    public function questao()
    {
        return $this->belongsTo(QUESTAO::class, 'idQuestao', 'idQuestao');
    }
}

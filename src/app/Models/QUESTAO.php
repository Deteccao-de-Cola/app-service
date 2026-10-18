<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class QUESTAO
 *
 * @property int $idQuestao
 * @property string|null $descricao
 * @property string|null $observacao
 * @property string|null $dificuldade
 * @property int|null $idArea
 * @property-read string|null $areaConhecimento Sigla da área (via AREA_CONHECIMENTO), mantida como atributo virtual para não quebrar a API existente.
 *
 * @property AREA_CONHECIMENTO|null $area
 * @property Collection|PROVA[] $provas
 * @property Collection|ALTERNATIVA[] $alternativas
 * @property Collection|RESPOSTA[] $respostas
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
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
        'idArea' => 'int',
    ];

    protected $fillable = [
        'descricao',
        'observacao',
        'dificuldade',
        'idArea',
        'areaConhecimento',
    ];

    public function area()
    {
        return $this->belongsTo(AREA_CONHECIMENTO::class, 'idArea', 'idArea');
    }

    /** Mantém a API aceitando/retornando a sigla (ex: "CN") em vez do idArea numérico. */
    public function getAreaConhecimentoAttribute(): ?string
    {
        return $this->area?->sigla;
    }

    public function setAreaConhecimentoAttribute($value): void
    {
        $this->attributes['idArea'] = $value
            ? AREA_CONHECIMENTO::where('sigla', $value)->value('idArea')
            : null;
    }

    public function provas()
    {
        return $this->belongsToMany(
            PROVA::class,
            'contem',
            'idQuestao',
            'idProva'
        );
    }

    public function alternativas()
    {
        return $this->hasMany(ALTERNATIVA::class, 'idQuestao', 'idQuestao');
    }

    public function respostas()
    {
        return $this->hasMany(RESPOSTA::class, 'idQuestao', 'idQuestao');
    }
}

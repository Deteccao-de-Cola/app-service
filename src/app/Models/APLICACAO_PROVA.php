<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class APLICACAO_PROVA
 *
 * @property int $idAplicacao
 * @property int $idProva
 * @property int $idArea
 * @property-read string|null $tipo  Sigla da área (CN | COD | HUM | MAT | GERAL), via AREA_CONHECIMENTO. Mantida como atributo virtual para não quebrar a API existente.
 * @property Carbon $dataHoraInicio
 * @property Carbon $dataHoraFim
 *
 * @property AREA_CONHECIMENTO|null $area
 * @property PROVA|null $prova
 * @property Collection|QUESTAO[] $questoes
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 *
 * @package App\Models
 */
class APLICACAO_PROVA extends Model
{
    use HasFactory;

    protected $table = 'APLICACAO_PROVA';
    protected $primaryKey = 'idAplicacao';
    public $incrementing = true;
    public $timestamps = false;

    protected $casts = [
        'idAplicacao'    => 'int',
        'idProva'        => 'int',
        'idArea'         => 'int',
        'dataHoraInicio' => 'datetime',
        'dataHoraFim'    => 'datetime',
    ];

    protected $fillable = [
        'idProva',
        'idArea',
        'tipo',
        'dataHoraInicio',
        'dataHoraFim',
    ];

    public function area()
    {
        return $this->belongsTo(AREA_CONHECIMENTO::class, 'idArea', 'idArea');
    }

    /** Mantém a API aceitando/retornando a sigla (ex: "CN") em vez do idArea numérico. */
    public function getTipoAttribute(): ?string
    {
        return $this->area?->sigla;
    }

    public function setTipoAttribute($value): void
    {
        $this->attributes['idArea'] = $value
            ? AREA_CONHECIMENTO::where('sigla', $value)->value('idArea')
            : null;
    }

    public function prova()
    {
        return $this->belongsTo(PROVA::class, 'idProva', 'idProva');
    }

    public function questoes()
    {
        return $this->belongsToMany(QUESTAO::class, 'contem', 'idAplicacao', 'idQuestao')
            ->orderByPivot('idQuestao');
    }

    public function realizacoes()
    {
        return $this->hasMany(REALIZA_PROVA::class, 'idAplicacao', 'idAplicacao');
    }

    public function respostas()
    {
        return $this->hasMany(RESPOSTA::class, 'idAplicacao', 'idAplicacao');
    }
}

<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class APLICACAO_PROVA
 *
 * @property int $idAplicacao
 * @property int $idProva
 * @property string $tipo  CN | COD | HUM | MAT | GERAL
 * @property Carbon $dataHoraInicio
 * @property Carbon $dataHoraFim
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
        'dataHoraInicio' => 'datetime',
        'dataHoraFim'    => 'datetime',
    ];

    protected $fillable = [
        'idProva',
        'tipo',
        'dataHoraInicio',
        'dataHoraFim',
    ];

    public function prova()
    {
        return $this->belongsTo(PROVA::class, 'idProva', 'idProva');
    }

    public function realizacoes()
    {
        return $this->hasMany(REALIZA_PROVA::class, 'idAplicacao', 'idAplicacao');
    }

    public function respostas()
    {
        return $this->hasMany(RESPONDE::class, 'idAplicacao', 'idAplicacao');
    }
}

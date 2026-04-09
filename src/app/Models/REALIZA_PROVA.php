<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class realiza_prova extends Model
{
    protected $table = 'realiza_prova';
    public $incrementing = false;
    public $timestamps = false;

    /** @phpstan-ignore-next-line */
    protected $primaryKey = ['cpf', 'idAplicacao'];

    protected $casts = [
        'cpf'            => 'integer',
        'idAplicacao'    => 'int',
        'dataHoraInicio' => 'datetime',
        'dataHoraFim'    => 'datetime',
        'finalizada'     => 'boolean',
    ];

    protected $fillable = [
        'cpf',
        'idAplicacao',
        'dataHoraInicio',
        'dataHoraFim',
        'finalizada',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'cpf', 'cpf');
    }

    public function aplicacao()
    {
        return $this->belongsTo(APLICACAO_PROVA::class, 'idAplicacao', 'idAplicacao');
    }

    protected function setKeysForSaveQuery($query)
    {
        $query->where('cpf', '=', $this->getAttribute('cpf'))
              ->where('idAplicacao', '=', $this->getAttribute('idAplicacao'));
        return $query;
    }

    public static function isProvaFinalizada($cpf, $idAplicacao)
    {
        $registro = self::where('cpf', $cpf)
            ->where('idAplicacao', $idAplicacao)
            ->first();

        return $registro && $registro->finalizada;
    }

    public static function getProvaStatus($cpf, $idAplicacao)
    {
        return self::where('cpf', $cpf)
            ->where('idAplicacao', $idAplicacao)
            ->first();
    }
}

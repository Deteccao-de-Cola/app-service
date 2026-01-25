<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class REALIZA_PROVA extends Model
{
    protected $table = 'realiza_prova';
    public $incrementing = false;
    public $timestamps = false;

    /** @phpstan-ignore-next-line */
    protected $primaryKey = ['cpf', 'idProva'];

    protected $casts = [
        'cpf' => 'integer',
        'idProva' => 'int',
        'dataHoraInicio' => 'datetime',
        'dataHoraFim' => 'datetime',
        'finalizada' => 'boolean'
    ];

    protected $fillable = [
        'cpf',
        'idProva',
        'dataHoraInicio',
        'dataHoraFim',
        'finalizada'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'cpf', 'cpf');
    }

    public function prova()
    {
        return $this->belongsTo(PROVA::class, 'idProva', 'idProva');
    }

    protected function setKeysForSaveQuery($query)
    {
        $query->where('cpf', '=', $this->getAttribute('cpf'))
              ->where('idProva', '=', $this->getAttribute('idProva'));
        return $query;
    }

    public static function isProvaFinalizada($cpf, $idProva)
    {
        $registro = self::where('cpf', $cpf)
            ->where('idProva', $idProva)
            ->first();

        return $registro && $registro->finalizada;
    }

    public static function getProvaStatus($cpf, $idProva)
    {
        return self::where('cpf', $cpf)
            ->where('idProva', $idProva)
            ->first();
    }
}

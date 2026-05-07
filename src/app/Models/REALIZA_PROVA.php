<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class REALIZA_PROVA extends Model
{
    use HasFactory;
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

    protected function cpf(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => str_pad((string) $value, 11, '0', STR_PAD_LEFT),
        );
    }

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

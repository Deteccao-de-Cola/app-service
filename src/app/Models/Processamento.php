<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Processamento
 *
 * @property int $id
 * @property int $idProva
 * @property string $status
 * @property string|null $erro
 * @property \Carbon\Carbon|null $iniciado_em
 * @property \Carbon\Carbon|null $concluido_em
 *
 * @property PROVA $prova
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Processamento extends Model
{
    protected $fillable = ['dados', 'status', 'erro', 'iniciado_em', 'concluido_em', 'idProva'];

    protected $attributes = [
        'status' => 'pendente',
    ];

    protected $casts = [
        'iniciado_em' => 'datetime',
        'concluido_em' => 'datetime',
    ];

    public function posicaoNaFila(): int
    {
        return static::where('status', 'pendente')
            ->where('id', '<', $this->id)
            ->count() + 1;
    }

    public function prova()
    {
        return $this->belongsTo(PROVA::class, 'idProva', 'idProva');
    }
}

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

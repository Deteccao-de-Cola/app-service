<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Turma (letra) em que uma prova foi aplicada.
 *
 * A chave da tabela é (idProva, letra). O Eloquent não lida com chave
 * composta, então o model só é usado pela relação PROVA::turmas(), para ler,
 * inserir e apagar em lote.
 */
class PROVA_TURMA extends Model
{
    protected $table = 'PROVA_TURMA';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'idProva',
        'letra',
    ];
}

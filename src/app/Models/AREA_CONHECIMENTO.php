<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AREA_CONHECIMENTO
 *
 * @property int $idArea
 * @property string $sigla
 * @property string $nome
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 *
 * @package App\Models
 */
class AREA_CONHECIMENTO extends Model
{
    protected $table = 'AREA_CONHECIMENTO';
    protected $primaryKey = 'idArea';
    public $incrementing = true;
    public $timestamps = false;

    protected $casts = [
        'idArea' => 'int',
    ];

    protected $fillable = [
        'sigla',
        'nome',
    ];
}

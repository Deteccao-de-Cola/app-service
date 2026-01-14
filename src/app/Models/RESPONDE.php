<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class RESPONDE
 *
 * @property int $cpf
 * @property int $idQuestao
 * @property int|null $resposta
 * @property Carbon|null $dataHoraResposta
 *
 * @property QUESTAO|null $questao
 * @property User|null $user
 *
 * @package App\Models
 */
class RESPONDE extends Model
{
    use HasFactory;

    protected $table = 'RESPONDE';
    public $incrementing = false;
    public $timestamps = false;
    /** @phpstan-ignore-next-line */
    protected $primaryKey = ['cpf', 'idQuestao'];

    protected $casts = [
        'cpf' => 'int',
        'idQuestao' => 'int',
        'resposta' => 'int',
        'dataHoraResposta' => 'datetime'
    ];

    protected $fillable = [
        'cpf',
        'idQuestao',
        'resposta',
        'dataHoraResposta'
    ];

    public function questao()
    {
        return $this->belongsTo(QUESTAO::class, 'idQuestao', 'idQuestao');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'cpf', 'cpf');
    }

    protected function setKeysForSaveQuery($query)
    {
        /** @var string|array<int, string> $keys */
        $keys = $this->getKeyName();
        if (!is_array($keys)) {
            return parent::setKeysForSaveQuery($query);
        }

        foreach ($keys as $keyName) {
            $query->where($keyName, '=', $this->getKeyForSaveQuery($keyName));
        }

        return $query;
    }

    protected function getKeyForSaveQuery($keyName = null)
    {
        if (is_null($keyName)) {
            $keyName = $this->getKeyName();
        }

        if (isset($this->original[$keyName])) {
            return $this->original[$keyName];
        }

        return $this->getAttribute($keyName);
    }
}

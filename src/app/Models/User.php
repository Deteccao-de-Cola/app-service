<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class User
 *
 * @property int $id
 * @property int $cpf
 * @property string $name
 * @property string $email
 *
 * @package App\Models
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use HasRoles;

    protected $table = 'users';

    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = 'updatedAt';

    protected $casts = [
        'emailVerifiedAt' => 'datetime',
        'cpf' => 'int',
        'dataNascimento' => 'datetime',
        'status' => 'float',
        'telefone' => 'int'
    ];

    protected $hidden = [
        'password',
        'emailVerifiedAt'
    ];

    protected $fillable = [
        'name',
        'email',
        'emailVerifiedAt',
        'password',
        'cpf',
        'cpf_fake',
        'dataNascimento',
        'status',
        'lastIpAddress',
        'fotoPerfil',
        'telefone',
    ];

    public function respostas()
    {
        return $this->hasMany(RESPOSTA::class, 'cpf', 'cpf');
    }
}

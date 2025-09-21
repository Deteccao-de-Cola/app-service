<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 *
 * @package App\Models
 */
class User extends Model
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use HasRoles;

    protected $table = 'users';

    protected $casts = [
        'email_verified_at' => 'datetime',
        'cpf' => 'int',
        'dataNascimento' => 'datetime',
        'status' => 'float',
        'telefone' => 'int'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected $fillable = [
        'name',
        'email',
        'email_verified_at',
        'password',
        'remember_token',
        'apelido',
        'cpf',
        'dataNascimento',
        'status',
        'lastIpAddress',
        'fotoPerfil',
        'telefone',
        'schoolSufix'
    ];

    public function responde()
    {
        return $this->hasMany(RESPONDE::class, 'cpf', 'cpf');
    }
}

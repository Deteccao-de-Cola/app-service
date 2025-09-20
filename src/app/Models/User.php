<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $apelido
 * @property int|null $cpf
 * @property Carbon|null $dataNascimento
 * @property float|null $status
 * @property string|null $lastIpAddress
 * @property string|null $fotoPerfil
 * @property int|null $telefone
 * @property string|null $schoolSufix
 *
 * @property Collection|RESPONDE[] $r_e_s_p_o_n_d_e_s
 *
 * @package App\Models
 */
class User extends Model
{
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

    public function r_e_s_p_o_n_d_e_s()
    {
        return $this->hasMany(RESPONDE::class, 'cpf', 'cpf');
    }
}

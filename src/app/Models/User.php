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

class User extends Authenticatable implements MustVerifyEmail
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

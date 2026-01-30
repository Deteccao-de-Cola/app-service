<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Session
 *
 * @property string $id
 * @property int|null $userId
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string $payload
 * @property int $last_activity
 *
 * @package App\Models
 */
class Session extends Model
{
    protected $table = 'sessions';
    public $incrementing = false;
    public $timestamps = false;

    protected $casts = [
        'userId' => 'int',
        'last_activity' => 'int'
    ];

    protected $fillable = [
        'userId',
        'ip_address',
        'user_agent',
        'payload',
        'last_activity'
    ];
}

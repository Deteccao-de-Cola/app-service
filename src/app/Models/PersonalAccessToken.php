<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

/**
 * Class PersonalAccessToken
 *
 * @property int $id
 * @property string $tokenable_type
 * @property int $tokenable_id
 * @property string $name
 * @property string $token
 * @property string|null $abilities
 * @property Carbon|null $last_used_at
 * @property Carbon|null $expires_at
 * @property Carbon|null $createdAt
 * @property Carbon|null $updatedAt
 *
 * @package App\Models
 */
class PersonalAccessToken extends SanctumPersonalAccessToken
{
    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = 'updatedAt';
}

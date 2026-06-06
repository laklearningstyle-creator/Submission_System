<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User
    as Authenticatable;

/**
 * @property int $user_id
 * @property int $role_id
 * @property string $full_name
 * @property string $email
 * @property string|null $phone
 * @property string|null $username
 * @property string $password
 * @property string $status
 * @property string $created_at
 * @property-read \App\Models\Role $role
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereFullName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUsername($value)
 * @mixin \Eloquent
 */
class User extends Authenticatable
{
    protected $table='users';

    protected $primaryKey='user_id';

    public $timestamps=false;

    protected $fillable=[

        'role_id',
        'full_name',
        'email',
        'phone',
        'username',
        'password',
        'status'

    ];

    protected $hidden=[

        'password'

    ];

    public function role()
    {
        return $this->belongsTo(
            Role::class,
            'role_id',
        );
    }
}
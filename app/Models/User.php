<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | Table
    |--------------------------------------------------------------------------
    */

    protected $table = 'users';

    /*
    |--------------------------------------------------------------------------
    | Fillable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'name',
        'email',
        'password',

        /*
        |--------------------------------------------------------------------------
        | SIMASBUK Architecture
        |--------------------------------------------------------------------------
        */

        'account_type', // super_admin, admin, staff, member
        'actor_type',   // employee, member

        'is_active',
    ];

    /*
    |--------------------------------------------------------------------------
    | Hidden
    |--------------------------------------------------------------------------
    */

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [

            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Accessor
    |--------------------------------------------------------------------------
    */

    public function getAccountLabelAttribute(): string
    {
        return match ($this->account_type) {

            'super_admin' => 'Super Admin',
            'admin'       => 'Admin',
            'staff'       => 'Staff',
            'member'      => 'Member',

            default       => 'Unknown',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Actor Label
    |--------------------------------------------------------------------------
    */

    public function getActorLabelAttribute(): string
    {
        return match ($this->actor_type) {

            'employee' => 'Employee',
            'member'   => 'Member',

            default    => 'Unknown',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    public function isSuperAdmin(): bool
    {
        return $this->account_type === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return $this->account_type === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->account_type === 'staff';
    }

    public function isMember(): bool
    {
        return $this->actor_type === 'member';
    }

    public function isEmployee(): bool
    {
        return $this->actor_type === 'employee';
    }

    /*
    |--------------------------------------------------------------------------
    | Future Relations
    |--------------------------------------------------------------------------
    |
    | SIMASBUK Unified Architecture
    |
    */

    // public function member()
    // {
    //     return $this->hasOne(Member::class);
    // }

    // public function employee()
    // {
    //     return $this->hasOne(Employee::class);
    // }

    // public function loginHistories()
    // {
    //     return $this->hasMany(LoginHistory::class);
    // }
}
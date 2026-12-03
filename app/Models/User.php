<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_admin',
        'permissions',
        'phone',
        'alt_phone',
        'gender',
        'date_of_birth',
        'birth_time',
        'birth_place',
        'zodiac_sign',
        'notes',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'date_of_birth' => 'date',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'permissions' => 'array',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->is_admin === true || $this->role === 'admin';
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->role === 'admin') {
            return true;
        }
        $perms = $this->permissions ?? [];
        return in_array($permission, $perms) || in_array('*', $perms);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function addresses()
    {
        return $this->hasMany(UserAddress::class)->orderByDesc('is_default')->orderByDesc('id');
    }

    public function defaultAddress()
    {
        return $this->hasOne(UserAddress::class)->where('is_default', true);
    }

    public function orderQueries()
    {
        return $this->hasMany(OrderQuery::class)->orderByDesc('id');
    }

    public function getProfileCompletionAttribute(): int
    {
        $fields = [
            !empty($this->name) && $this->name !== 'DIVINGEMS Patron',
            !empty($this->phone),
            !empty($this->email),
            !empty($this->zodiac_sign) || !empty($this->date_of_birth),
            $this->addresses()->exists(),
        ];
        $filled = count(array_filter($fields));
        return (int) round(($filled / count($fields)) * 100);
    }
}

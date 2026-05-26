<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'level',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin()
    {
        return $this->level === 'admin';
    }

    public function isOwner()
    {
        return $this->level === 'owner';
    }

    public function isKurir()
    {
        return $this->level === 'kurir';
    }

    public function isCustomer()
    {
        return $this->level === 'cust';
    }

    public function pengirimans()
    {
        return $this->hasMany(Pengiriman::class, 'id_user');
    }
}

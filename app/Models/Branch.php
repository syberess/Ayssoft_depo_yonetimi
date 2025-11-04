<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // 🔹 User yerine geçecek
use Tymon\JWTAuth\Contracts\JWTSubject; // 🔹 JWT için zorunlu interface
use Illuminate\Support\Facades\Hash;

class Branch extends Authenticatable implements JWTSubject
{
    protected $fillable = [
        'name',
        'type',
        'parent_id',
        'location',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    /*
    |--------------------------------------------------------------------------
    | JWT Gereklilikleri
    |--------------------------------------------------------------------------
    */

    // Token içinde hangi anahtar (id) kullanılacak
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // Token içine eklenecek özel bilgiler
    public function getJWTCustomClaims()
    {
        return [
            'branch_type' => $this->type,
            'branch_name' => $this->name,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | İlişkiler
    |--------------------------------------------------------------------------
    */

    public function parent()
    {
        return $this->belongsTo(Branch::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Branch::class, 'parent_id');
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Mutator (Şifre hashleme)
    |--------------------------------------------------------------------------
    */

    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }
}

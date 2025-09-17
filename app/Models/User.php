<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'active_company_id',
    ];

    // एक user के कई companies हो सकते हैं
    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    // user की active company
    public function activeCompany()
    {
        return $this->hasOne(UserActiveCompany::class);
    }
}

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'address',
        'industry',
    ];

    // Company belong करती है user को
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Active company relation
    public function activeUsers()
    {
        return $this->hasMany(UserActiveCompany::class);
    }
}

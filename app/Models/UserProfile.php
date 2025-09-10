<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'phone_number', 'image', 'bank_name', 
        'account_number', 'account_name', 'address',
        'name', 'email'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

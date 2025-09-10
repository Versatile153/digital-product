<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class User extends Authenticatable 
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'referral_code',
        'referrer_id',
        'referral_earning',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    
    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($user) {
            do {
                $user->referral_code = Str::random(10);
            } while (self::where('referral_code', $user->referral_code)->exists());
        });
    }

    public function depositProofs()
    {
        return $this->hasMany(DepositProof::class);
    }
    
    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }
    
    public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }

    public function investments()
    {
        return $this->hasMany(Investment::class);
    }

    public function dailyTaskSubmissions()
    {
        return $this->hasMany(DailyTaskSubmission::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'is_verified'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function schemeEnrollments()
    {
        return $this->hasMany(SchemeEnrollment::class);
    }

    public function activeEnrollments()
    {
        return $this->hasMany(SchemeEnrollment::class)
            ->where('status', 'active');
    }

    public function wallets()
    {
        return $this->hasMany(Wallet::class);
    }

    public function schemePayments()
    {
        return $this->hasMany(SchemePayment::class);
    }

    /**
     * Get total gold accumulated across all wallets
     */
    public function getTotalGoldAttribute()
    {
        return $this->wallets->sum('total_gold_weight');
    }

    /**
     * Get total amount accumulated across all wallets
     */
    public function getTotalAmountAttribute()
    {
        return $this->wallets->sum('total_amount');
    }
}

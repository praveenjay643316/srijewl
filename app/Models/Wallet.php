<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'scheme_enrollment_id',
        'metal_id',
        'total_gold_weight',
        'total_amount',
    ];

    protected $casts = [
        'total_gold_weight' => 'decimal:4',
        'total_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function enrollment()
    {
        return $this->belongsTo(SchemeEnrollment::class, 'scheme_enrollment_id');
    }

    public function metal()
    {
        return $this->belongsTo(MetalPrice::class, 'metal_id');
    }

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class, 'wallet_id');
    }
}

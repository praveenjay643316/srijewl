<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchemePayment extends Model
{
    protected $fillable = [
        'user_id',
        'scheme_enrollment_id',
        'payment_month',
        'paid_amount',
        'gold_price_per_gram',    // Price locked at payment time
        'gold_weight_added',
        'wallet_amount_added',
        'payment_status',
        'payment_method',
        'transaction_id',
        'razorpay_order_id',      // NEW
        'razorpay_payment_id',    // NEW
        'paid_at'
    ];

    protected $casts = [
        'paid_amount' => 'decimal:2',
        'gold_price_per_gram' => 'decimal:2',
        'gold_weight_added' => 'decimal:4',
        'wallet_amount_added' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function enrollment()
    {
        return $this->belongsTo(SchemeEnrollment::class, 'scheme_enrollment_id');
    }

    public function walletTransaction()
    {
        return $this->hasOne(WalletTransaction::class);
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'Y');
    }

    public function scopeForMonth($query, $month)
    {
        return $query->where('payment_month', $month);
    }
}
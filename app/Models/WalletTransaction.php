<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    protected $fillable = [
        'wallet_id',
        'scheme_payment_id',
        'transaction_type',
        'gold_weight',
        'amount',
        'description'
    ];

    protected $casts = [
        'gold_weight' => 'decimal:4',
        'amount' => 'decimal:2',
    ];

    public $timestamps = ['created_at'];
    const UPDATED_AT = null;

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function schemePayment()
    {
        return $this->belongsTo(SchemePayment::class);
    }
}
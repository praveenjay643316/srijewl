<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchemeEnrollment extends Model
{
    protected $fillable = [
        'user_id',
        'scheme_id',
        'enrollment_date',
        'maturity_date',
        'monthly_amount',
        'monthly_weight',
        'months_completed',
        'is_active',
        'status',
        // New fields
        'name',
        'relationship_name',
        'address',
        'date_of_birth',
        'date_of_anniversary',
        'phone',
        'aadhar_number',
        'pan_number',
        'referral_number',
        'gas_bill_photo',
        'live_photo',
    ];

    protected $casts = [
        'enrollment_date' => 'date',
        'maturity_date' => 'date',
        'date_of_birth' => 'date',
        'date_of_anniversary' => 'date',
        'is_active' => 'boolean',
        'monthly_amount' => 'decimal:2',
        'monthly_weight' => 'decimal:3',
        'months_completed' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scheme()
    {
        return $this->belongsTo(Scheme::class);
    }

    public function payments()
    {
        return $this->hasMany(SchemePayment::class, 'scheme_enrollment_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Total paid amount
     */
    public function getTotalPaidAttribute()
    {
        return $this->payments()
            ->where('payment_status', 'Y')
            ->sum('paid_amount');
    }

    /**
     * Total gold added (WEIGHT BASED / DIGI GOLD)
     */
    public function getTotalGoldAttribute()
    {
        return $this->payments()
            ->where('payment_status', 'Y')
            ->sum('gold_weight_added');
    }

    /**
     * Check payment for current month
     */
    public function hasPaymentForCurrentMonth()
    {
        $currentMonth = date('Y-m');
        return $this->payments()
            ->where('payment_month', $currentMonth)
            ->where('payment_status', 'Y')
            ->exists();
    }
}
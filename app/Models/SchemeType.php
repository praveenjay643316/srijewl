<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchemeType extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'behavior',
        'allow_multiple_monthly',
        'is_active'
    ];

    protected $casts = [
        'allow_multiple_monthly' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function schemes()
    {
        return $this->hasMany(Scheme::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function isWeightBased()
    {
        return $this->behavior === 'weight_conversion';
    }

    public function allowsMultipleMonthly()
    {
        return $this->allow_multiple_monthly;
    }
}
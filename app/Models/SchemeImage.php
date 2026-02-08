<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchemeImage extends Model
{
    use HasFactory;

    protected $table = 'schemes_image';
    
    // Changed primary key to scheme_image_id
    protected $primaryKey = 'scheme_image_id';

    protected $fillable = [
        'user_id',
        'scheme_id',           // Foreign key to schemes table
        'scheme_image_path',
        'scheme_title'
    ];

    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

 
    public function scheme()
    {
        return $this->belongsTo(Scheme::class, 'scheme_id');
    }
    
    public function image()
    {
        return $this->hasOne(SchemeImage::class, 'scheme_id');
    }
    

    
    public function scopeForScheme($query, $schemeId)
    {
        return $query->where('scheme_id', $schemeId);
    }

    
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
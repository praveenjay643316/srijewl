<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    use HasFactory;


// In Subcategory.php
protected $fillable = ['name', 'category_id', 'image'];

    // Subcategory.php
   public function category()
{
    return $this->belongsTo(Category::class, 'category_id');
}

    // Subcategory.php
    public function products()
    {
        return $this->hasMany(Product::class);
    }


}

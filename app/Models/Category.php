<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

// App\Models\Category.php
protected $fillable = ['name', 'image', 'status'];

    // Add relationships or additional model logic here

    // Category.php
public function subcategories()
{
    return $this->hasMany(Subcategory::class);
}
 public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }

}

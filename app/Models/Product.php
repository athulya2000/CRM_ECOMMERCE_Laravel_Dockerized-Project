<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Category;


class Product extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'sku', 'price', 'quantity', 'description', 'status', 'category_id', 'image_url', 'discount', 'tax_rate', 'featured', 'color', 'size'];

    // protected $casts = [
    //     'color' => 'array', // Store multiple colors
    //     'size' => 'array',   // Store multiple sizes
    //     'featured' => 'boolean',
    // ];

   

    

    public function category() {
        return $this->belongsTo(Category::class);
    }

    
}

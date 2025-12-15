<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\category;

class Service extends Model
{

    use HasFactory;
    //relationship to products
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    public function category()
    {
        return $this->hasMany(Category::class);
    } 
    
    protected $fillable = [
        'name', 
        'description', 
        'image_url',
        'public_id',
       
    ];
}

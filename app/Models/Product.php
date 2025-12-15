<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Service;

class Product extends Model
{
    //relaton to Categories and Services
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

     protected $fillable = [
        'name', 
        'description', 
        'price',
        'image_url',
        'public_id',
        'category_id',
        'grade',
        'brand',
        'color',
        'size',
    ];


}

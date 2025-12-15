<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\service;

class Category extends Model
{

    //relationship to products
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function service()
    {
        return $this->belongsTo(service::class);
    }
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;


      protected $fillable = [
        'name', 
        'description', 
        'service_id'
    ];
}

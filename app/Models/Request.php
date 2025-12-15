<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\Service;

class RequestModel extends Model
{
    //relationship to products
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function service()
    {
        return $this->hasMany(Service::class);
    }
    
    /** @use HasFactory<\Database\Factories\RequestFactory> */
    use HasFactory;

    protected $fillable=[
        'title',
        'message',
        'service_id',
        'product_id',   
        'contact',
        'fullName',
     
    ];
}

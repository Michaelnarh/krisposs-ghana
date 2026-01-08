<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Product;
use App\Models\Category;
use App\Models\Service;

class PageController extends Controller
{
    public function home()
    {
        return Inertia::render('Home');
    }

    public function about()
    {
        return Inertia::render('About');
    }

    public function services()
    {
        return Inertia::render('Services/Index');
    }


    public function products()
    {
        return Inertia::render('Products/Index',
    [
        'products' => Product::with('category', 'service')->get(),
        'categories' => Category::all(),
        'services' => Service::all(),
    ]);
    }

    public function serviceDetail($service)
    {
        return Inertia::render('Services/Detail', [
            'service' => $service
        ]);
    }

    public function schoolSupplies()
    {
        return Inertia::render('Services/SchoolSupplies',[
        'products' => Product::with('category', 'service') ->whereHas('category', function ($query) {
            $query->whereHas('service', function ($q) {
                $q->where('id', 2);
            });
        })
        ->paginate(10),
        'categories' => Category::all(),
        'services' => Service::all(),
        ]);
    }

    public function paralegalServices()
    {
        return Inertia::render('Services/Paralegal');
    }

    public function contact()
    {
        return Inertia::render('Contact');
    }

 
    public function privacy()
    {
        return Inertia::render('Privacy');
    }
    public function terms()
    {
        return Inertia::render('Terms');
    }
}

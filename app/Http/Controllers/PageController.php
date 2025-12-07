<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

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
        return Inertia::render('Products/Index');
    }

    public function serviceDetail($service)
    {
        return Inertia::render('Services/Detail', [
            'service' => $service
        ]);
    }

    public function schoolSupplies()
    {
        return Inertia::render('Services/SchoolSupplies');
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

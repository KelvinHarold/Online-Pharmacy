<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::active()->withCount('medicines')->take(8)->get();
        $featuredMedicines = Medicine::active()->inStock()->latest()->take(12)->get();
        $newArrivals = Medicine::active()->inStock()->latest()->take(8)->get();
        
        return view('home', compact('categories', 'featuredMedicines', 'newArrivals'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}
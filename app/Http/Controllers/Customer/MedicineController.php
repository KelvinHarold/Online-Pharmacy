<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicine::active()->inStock()->with('category');
        
        if ($request->has('search')) {
            $query->search($request->search);
        }
        
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->latest();
                    break;
                case 'name':
                    $query->orderBy('name', 'asc');
                    break;
            }
        } else {
            $query->latest();
        }
        
        $medicines = $query->paginate(12);
        $categories = Category::active()->get();
        
        return view('customer.medicines.index', compact('medicines', 'categories'));
    }

    public function show($slug)
    {
        $medicine = Medicine::active()->inStock()->where('slug', $slug)->firstOrFail();
        $relatedMedicines = Medicine::active()
            ->inStock()
            ->where('category_id', $medicine->category_id)
            ->where('id', '!=', $medicine->id)
            ->take(4)
            ->get();
            
        return view('customer.medicines.show', compact('medicine', 'relatedMedicines'));
    }

    public function category($slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();
        $medicines = $category->medicines()
            ->active()
            ->inStock()
            ->latest()
            ->paginate(12);
            
        return view('customer.medicines.category', compact('category', 'medicines'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Attraction;
use App\Models\Product;
use Illuminate\Http\Request;

class TourismController extends Controller
{
    public function home()
    {
        $attractions = Attraction::where('is_active', true)->latest()->take(6)->get();
        $products = Product::where('is_active', true)->latest()->take(4)->get();

        return view('home', compact('attractions', 'products'));
    }

    public function attractions()
    {
        $attractions = Attraction::where('is_active', true)->latest()->paginate(12);
        return view('attractions.index', compact('attractions'));
    }

    public function attractionShow($id)
    {
        $attraction = Attraction::findOrFail($id);
        return view('attractions.show', compact('attraction'));
    }

    public function aiGuide()
    {
        return view('ai-guide');
    }

    public function itinerary()
    {
        return view('itinerary');
    }

    public function products()
    {
        $products = Product::where('is_active', true)->latest()->paginate(12);
        return view('products.index', compact('products'));
    }

    public function accessibility()
    {
        $accessibleAttractions = Attraction::where('is_active', true)
            ->where('has_wheelchair_access', true)
            ->get();
        return view('accessibility', compact('accessibleAttractions'));
    }
}

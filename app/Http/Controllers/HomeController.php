<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Series;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $series = Series::with(['products' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $featured = Product::with('series')
            ->where('is_active', true)
            ->latest('id')
            ->take(4)
            ->get();

        $hero = Product::with('series')
            ->where('is_active', true)
            ->where('slug', 'blouse-ruffle-putih')
            ->first() ?? $featured->first();

        return view('home', compact('series', 'featured', 'hero'));
    }

    public function about(): View
    {
        return view('about');
    }
}

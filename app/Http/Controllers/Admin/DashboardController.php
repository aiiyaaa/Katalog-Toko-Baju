<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Series;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $outOfStock = Product::where('stock', 0)->count();
        $totalSeries = Series::count();

        $lowStock = Product::with('series')
            ->where('stock', '<=', 3)
            ->orderBy('stock')
            ->take(5)
            ->get();

        $latestProducts = Product::with('series')->latest('id')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'activeProducts',
            'outOfStock',
            'totalSeries',
            'lowStock',
            'latestProducts'
        ));
    }
}

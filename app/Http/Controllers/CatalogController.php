<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Series;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $seriesList = Series::orderBy('name')->get();

        $query = Product::with('series')->where('is_active', true);

        if ($request->filled('series')) {
            $query->where('series_id', $request->integer('series'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->latest('id')->paginate(9)->withQueryString();

        return view('katalog.index', compact('products', 'seriesList'));
    }

    public function bySeries(Series $series): View
    {
        $seriesList = Series::orderBy('name')->get();

        $products = Product::with('series')
            ->where('series_id', $series->id)
            ->where('is_active', true)
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('katalog.index', compact('products', 'seriesList', 'series'));
    }

    public function show(Product $product): View
    {
        if (! $product->is_active) {
            abort(404);
        }

        $product->load('series');

        $related = Product::with('series')
            ->where('series_id', $product->series_id)
            ->whereKeyNot($product->id)
            ->where('is_active', true)
            ->latest('id')
            ->take(4)
            ->get();

        return view('katalog.show', compact('product', 'related'));
    }
}

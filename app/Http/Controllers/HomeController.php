<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $featured = Product::where('is_featured', true)->latest()->take(4)->get();
        $counts = Product::selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $cuaca = Cache::remember('cuaca_kampus', 1800, function () {
            $res = Http::timeout(4)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => -6.2615,
                'longitude' => 106.8106,
                'current' => 'temperature_2m,weather_code',
            ]);

            return $res->successful() ? $res->json('current') : null;
        });

        return view('home', compact('totalProducts', 'featured', 'counts', 'cuaca'));
    }
}
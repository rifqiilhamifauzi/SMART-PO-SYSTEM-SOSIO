<?php

namespace App\Http\Controllers;

use App\Models\CampusLocation;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Store;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $canteenStores = Store::query()
            ->canteen()
            ->active()
            ->with(['campusLocation', 'category'])
            ->withCount('products')
            ->orderByDesc('rating_avg')
            ->take(6)
            ->get();

        $studentStores = Store::query()
            ->student()
            ->active()
            ->with(['category', 'verification'])
            ->withCount('products')
            ->orderByDesc('rating_avg')
            ->take(6)
            ->get();

        $featuredProducts = Product::query()
            ->available()
            ->with(['store.campusLocation', 'category'])
            ->orderByDesc('total_sold')
            ->take(8)
            ->get();

        $categories = ProductCategory::query()
            ->withCount('products')
            ->get();

        $locations = CampusLocation::query()
            ->where('is_active', true)
            ->withCount('stores')
            ->get();

        $stats = [
            'total_stores' => Store::active()->count(),
            'total_products' => Product::available()->count(),
            'canteen_stores' => Store::canteen()->active()->count(),
            'student_stores' => Store::student()->active()->count(),
        ];

        return Inertia::render('Home', [
            'canteenStores' => $canteenStores,
            'studentStores' => $studentStores,
            'featuredProducts' => $featuredProducts,
            'categories' => $categories,
            'locations' => $locations,
            'stats' => $stats,
        ]);
    }
}


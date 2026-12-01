<?php

namespace App\Http\Controllers;

use App\Models\CampusLocation;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Store;
use App\Models\StoreCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MarketplaceController extends Controller
{
    public function canteen(Request $request): Response
    {
        $search = $request->input('search');
        $locationId = $request->input('location_id');
        $categoryId = $request->input('category_id');

        $query = Store::query()
            ->canteen()
            ->active()
            ->with(['campusLocation', 'category'])
            ->withCount('products');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($locationId) {
            $query->where('campus_location_id', $locationId);
        }

        if ($categoryId) {
            $query->where('store_category_id', $categoryId);
        }

        $stores = $query->orderByDesc('is_open')
            ->orderByDesc('rating_avg')
            ->paginate(12)
            ->withQueryString();

        $locations = CampusLocation::where('is_active', true)->withCount('stores')->get();
        $categories = StoreCategory::all();

        return Inertia::render('Marketplace/Canteen', [
            'stores' => $stores,
            'locations' => $locations,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'location_id' => $locationId,
                'category_id' => $categoryId,
            ],
        ]);
    }

    public function student(Request $request): Response
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $query = Store::query()
            ->student()
            ->active()
            ->with(['category', 'verification'])
            ->withCount('products');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('store_category_id', $categoryId);
        }

        $stores = $query->orderByDesc('is_open')
            ->orderByDesc('rating_avg')
            ->paginate(12)
            ->withQueryString();

        $categories = StoreCategory::all();

        return Inertia::render('Marketplace/Student', [
            'stores' => $stores,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'category_id' => $categoryId,
            ],
        ]);
    }

    public function storeDetail(string $slug): Response
    {
        $store = Store::where('slug', $slug)
            ->with(['campusLocation', 'category', 'user'])
            ->withCount(['products', 'orders', 'reviews'])
            ->firstOrFail();

        $products = Product::where('store_id', $store->id)
            ->available()
            ->with('category')
            ->orderByDesc('total_sold')
            ->get();

        $reviews = $store->reviews()
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        $categories = ProductCategory::whereIn('id', $products->pluck('product_category_id')->unique())->get();

        return Inertia::render('Marketplace/StoreDetail', [
            'store' => $store,
            'products' => $products,
            'reviews' => $reviews,
            'categories' => $categories,
        ]);
    }

    public function products(Request $request): Response
    {
        $search = $request->input('search');
        $type = $request->input('type'); // 'canteen' or 'student'
        $categoryId = $request->input('category_id');
        $sort = $request->input('sort', 'popular'); // popular, price_asc, price_desc, rating

        $query = Product::query()
            ->available()
            ->with(['store.campusLocation', 'category']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($type) {
            $query->whereHas('store', function ($q) use ($type) {
                $q->where('type', $type)->where('status', 'active');
            });
        } else {
            $query->whereHas('store', function ($q) {
                $q->where('status', 'active');
            });
        }

        if ($categoryId) {
            $query->where('product_category_id', $categoryId);
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating' => $query->orderByDesc('rating_avg'),
            default => $query->orderByDesc('total_sold'),
        };

        $products = $query->paginate(16)->withQueryString();
        $categories = ProductCategory::all();

        return Inertia::render('Marketplace/Products', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'type' => $type,
                'category_id' => $categoryId,
                'sort' => $sort,
            ],
        ]);
    }

    public function productDetail(string $storeSlug, string $productSlug): Response
    {
        $store = Store::where('slug', $storeSlug)->firstOrFail();

        $product = Product::where('store_id', $store->id)
            ->where('slug', $productSlug)
            ->with(['store.campusLocation', 'category', 'images'])
            ->firstOrFail();

        $relatedProducts = Product::where('store_id', $store->id)
            ->where('id', '!=', $product->id)
            ->available()
            ->take(4)
            ->get();

        $reviews = $product->reviews()
            ->with('user')
            ->latest()
            ->take(8)
            ->get();

        return Inertia::render('Marketplace/ProductDetail', [
            'product' => $product,
            'store' => $store,
            'relatedProducts' => $relatedProducts,
            'reviews' => $reviews,
        ]);
    }
}


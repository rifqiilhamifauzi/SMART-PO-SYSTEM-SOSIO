<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\StoreCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AdminCategoryController extends Controller
{
    public function index(): Response
    {
        $productCategories = ProductCategory::withCount('products')->get();
        $storeCategories = StoreCategory::withCount('stores')->get();

        return Inertia::render('Admin/Categories/Index', [
            'productCategories' => $productCategories,
            'storeCategories' => $storeCategories,
        ]);
    }

    public function storeProductCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:product_categories,name',
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:500',
        ]);

        ProductCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'icon' => $validated['icon'] ?? 'Tag',
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Kategori produk berhasil ditambahkan.');
    }

    public function destroyProductCategory(ProductCategory $category): RedirectResponse
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk terkait.');
        }

        $category->delete();
        return back()->with('success', 'Kategori produk berhasil dihapus.');
    }

    public function storeStoreCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:store_categories,name',
            'description' => 'nullable|string|max:500',
        ]);

        StoreCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Kategori toko berhasil ditambahkan.');
    }

    public function destroyStoreCategory(StoreCategory $category): RedirectResponse
    {
        if ($category->stores()->count() > 0) {
            return back()->with('error', 'Kategori toko tidak dapat dihapus karena masih memiliki toko terkait.');
        }

        $category->delete();
        return back()->with('success', 'Kategori toko berhasil dihapus.');
    }
}


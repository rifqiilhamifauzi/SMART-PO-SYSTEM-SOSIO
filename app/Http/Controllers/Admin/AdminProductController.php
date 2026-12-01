<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminProductController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');
        $storeId = $request->input('store_id');
        $categoryId = $request->input('category_id');

        $query = Product::with(['store', 'category'])->latest();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($storeId) {
            $query->where('store_id', $storeId);
        }

        if ($categoryId) {
            $query->where('product_category_id', $categoryId);
        }

        $products = $query->paginate(15)->withQueryString();
        $stores = Store::select('id', 'name')->orderBy('name')->get();
        $categories = ProductCategory::all();

        return Inertia::render('Admin/Products/Index', [
            'products' => $products,
            'stores' => $stores,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'store_id' => $storeId,
                'category_id' => $categoryId,
            ],
        ]);
    }

    public function toggleAvailability(Product $product): RedirectResponse
    {
        $product->update([
            'is_available' => !$product->is_available,
        ]);

        return back()->with('success', 'Status ketersediaan produk berhasil diubah.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus dari platform.');
    }
}


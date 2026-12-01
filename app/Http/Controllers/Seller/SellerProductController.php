<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SellerProductController extends Controller
{
    public function index(Request $request): Response
    {
        $store = $request->user()->store;
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $query = Product::where('store_id', $store->id)
            ->with('category')
            ->latest();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($categoryId) {
            $query->where('product_category_id', $categoryId);
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = ProductCategory::all();

        return Inertia::render('Seller/Products/Index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'category_id' => $categoryId,
            ],
        ]);
    }

    public function create(): Response
    {
        $categories = ProductCategory::all();

        return Inertia::render('Seller/Products/Create', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $store = $request->user()->store;

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'product_category_id' => 'required|exists:product_categories,id',
            'description' => 'required|string|max:2000',
            'price' => 'required|numeric|min:100',
            'stock' => 'nullable|integer|min:0',
            'is_unlimited_stock' => 'boolean',
            'is_available' => 'boolean',
            'is_preorder' => 'boolean',
            'min_order' => 'required|integer|min:1',
            'max_order' => 'nullable|integer|min:1',
            'po_lead_time' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $slug = Str::slug($validated['name']) . '-' . Str::random(4);

        $product = Product::create([
            'store_id' => $store->id,
            'product_category_id' => $validated['product_category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['is_unlimited_stock'] ? 0 : ($validated['stock'] ?? 0),
            'is_unlimited_stock' => $validated['is_unlimited_stock'] ?? false,
            'is_available' => $validated['is_available'] ?? true,
            'is_preorder' => $validated['is_preorder'] ?? true,
            'min_order' => $validated['min_order'] ?? 1,
            'max_order' => $validated['max_order'] ?? null,
            'po_lead_time' => $validated['po_lead_time'] ?? '1 hari sebelumnya',
            'image' => $imagePath,
        ]);

        return redirect()->route('seller.products.index')->with('success', 'Produk Pre-Order berhasil ditambahkan!');
    }

    public function edit(Request $request, Product $product): Response
    {
        $store = $request->user()->store;
        if ($product->store_id !== $store->id) {
            abort(403);
        }

        $categories = ProductCategory::all();

        return Inertia::render('Seller/Products/Edit', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $store = $request->user()->store;
        if ($product->store_id !== $store->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'product_category_id' => 'required|exists:product_categories,id',
            'description' => 'required|string|max:2000',
            'price' => 'required|numeric|min:100',
            'stock' => 'nullable|integer|min:0',
            'is_unlimited_stock' => 'boolean',
            'is_available' => 'boolean',
            'is_preorder' => 'boolean',
            'min_order' => 'required|integer|min:1',
            'max_order' => 'nullable|integer|min:1',
            'po_lead_time' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        if ($validated['is_unlimited_stock']) {
            $validated['stock'] = 0;
        }

        $product->update($validated);

        return redirect()->route('seller.products.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $store = $request->user()->store;
        if ($product->store_id !== $store->id) {
            abort(403);
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function toggleAvailability(Request $request, Product $product): RedirectResponse
    {
        $store = $request->user()->store;
        if ($product->store_id !== $store->id) {
            abort(403);
        }

        $product->update([
            'is_available' => !$product->is_available,
        ]);

        $statusStr = $product->is_available ? 'aktif / tersedia' : 'nonaktif';
        return back()->with('success', "Status produk berhasil diubah menjadi {$statusStr}.");
    }

    public function updateStock(Request $request, Product $product): RedirectResponse
    {
        $store = $request->user()->store;
        if ($product->store_id !== $store->id) {
            abort(403);
        }

        $validated = $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return back()->with('success', 'Jumlah stok berhasil diperbarui.');
    }
}


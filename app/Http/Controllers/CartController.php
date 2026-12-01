<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    protected function getOrCreateCart(Request $request): Cart
    {
        return Cart::firstOrCreate(['user_id' => $request->user()->id]);
    }

    public function index(Request $request): Response
    {
        $cart = $this->getOrCreateCart($request);

        $items = $cart->items()
            ->with(['product.store.campusLocation', 'product.category'])
            ->get();

        // Group items by store for transparent multi-store Pre-Order management
        $groupedByStore = $items->groupBy(function ($item) {
            return $item->product->store_id;
        })->map(function ($storeItems) {
            $store = $storeItems->first()->product->store;
            $subtotal = $storeItems->sum('subtotal');
            return [
                'store' => $store,
                'items' => $storeItems,
                'subtotal' => $subtotal,
            ];
        })->values();

        $totalAmount = $items->sum('subtotal');

        return Inertia::render('Buyer/Cart', [
            'groupedItems' => $groupedByStore,
            'totalItems' => $items->sum('quantity'),
            'totalAmount' => $totalAmount,
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $product = Product::with('store')->findOrFail($validated['product_id']);

        if (!$product->store->is_open) {
            return back()->with('error', 'Toko sedang tutup dan tidak menerima pesanan saat ini.');
        }

        if (!$product->store->isPoOpen()) {
            return back()->with('error', 'Periode Pre-Order di toko ini sedang ditutup.');
        }

        if (!$product->is_unlimited_stock && $product->stock < $validated['quantity']) {
            return back()->with('error', "Stok produk tidak mencukupi (Tersisa: {$product->stock}).");
        }

        if ($product->min_order && $validated['quantity'] < $product->min_order) {
            return back()->with('error', "Minimal pemesanan untuk produk ini adalah {$product->min_order} item.");
        }

        $cart = $this->getOrCreateCart($request);

        $existingItem = $cart->items()->where('product_id', $product->id)->first();

        if ($existingItem) {
            $newQuantity = $existingItem->quantity + $validated['quantity'];
            if (!$product->is_unlimited_stock && $product->stock < $newQuantity) {
                return back()->with('error', "Total pesanan melebihi stok yang tersedia (Maks: {$product->stock}).");
            }
            $existingItem->update([
                'quantity' => $newQuantity,
                'notes' => $validated['notes'] ?? $existingItem->notes,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'notes' => $validated['notes'] ?? null,
            ]);
        }

        return back()->with('success', "{$product->name} berhasil ditambahkan ke keranjang.");
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        // Ensure user owns this cart item
        if ($cartItem->cart->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $product = $cartItem->product;
        if (!$product->is_unlimited_stock && $product->stock < $validated['quantity']) {
            return back()->with('error', "Stok tidak mencukupi (Tersisa: {$product->stock}).");
        }

        $cartItem->update($validated);

        return back()->with('success', 'Keranjang belanja berhasil diperbarui.');
    }

    public function remove(Request $request, CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->cart->user_id !== $request->user()->id) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $cart = $this->getOrCreateCart($request);
        $cart->items()->delete();

        return back()->with('success', 'Keranjang belanja telah dikosongkan.');
    }
}


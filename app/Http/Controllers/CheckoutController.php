<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function index(Request $request): Response|RedirectResponse
    {
        $cart = Cart::where('user_id', $request->user()->id)->first();

        if (!$cart || $cart->items()->count() === 0) {
            return redirect()->route('cart.index')->with('warning', 'Keranjang belanja Anda masih kosong.');
        }

        $items = $cart->items()
            ->with(['product.store.campusLocation', 'product.category'])
            ->get();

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

        return Inertia::render('Buyer/Checkout', [
            'groupedItems' => $groupedByStore,
            'totalItems' => $items->sum('quantity'),
            'totalAmount' => $totalAmount,
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)->first();

        if (!$cart || $cart->items()->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $validated = $request->validate([
            'orders' => 'required|array|min:1',
            'orders.*.store_id' => 'required|exists:stores,id',
            'orders.*.fulfillment_type' => 'required|in:pickup,delivery',
            'orders.*.pickup_location' => 'nullable|string|max:255',
            'orders.*.delivery_address' => 'nullable|string|max:500',
            'orders.*.buyer_notes' => 'nullable|string|max:500',
            'orders.*.pickup_time' => 'nullable|date',
        ]);

        $createdOrderIds = [];

        DB::beginTransaction();
        try {
            $items = $cart->items()->with('product.store')->get();
            $itemsByStore = $items->groupBy(fn ($item) => $item->product->store_id);

            foreach ($validated['orders'] as $orderInput) {
                $storeId = $orderInput['store_id'];

                if (!$itemsByStore->has($storeId)) {
                    continue;
                }

                $storeItems = $itemsByStore->get($storeId);
                $store = $storeItems->first()->product->store;

                if (!$store->is_open || !$store->isPoOpen()) {
                    throw new \Exception("Toko {$store->name} sedang tidak menerima pesanan.");
                }

                $subtotal = $storeItems->sum('subtotal');

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'user_id' => $user->id,
                    'store_id' => $store->id,
                    'status' => 'pending',
                    'fulfillment_type' => $orderInput['fulfillment_type'],
                    'pickup_location' => $orderInput['fulfillment_type'] === 'pickup'
                        ? ($orderInput['pickup_location'] ?? $store->booth_number ?? $store->campusLocation?->name ?? 'Kios Toko')
                        : null,
                    'delivery_address' => $orderInput['fulfillment_type'] === 'delivery'
                        ? $orderInput['delivery_address']
                        : null,
                    'total_amount' => $subtotal,
                    'buyer_notes' => $orderInput['buyer_notes'] ?? null,
                    'pickup_time' => !empty($orderInput['pickup_time']) ? $orderInput['pickup_time'] : null,
                ]);

                foreach ($storeItems as $item) {
                    $product = $item->product;

                    // Decrement stock if finite
                    if (!$product->is_unlimited_stock) {
                        if ($product->stock < $item->quantity) {
                            throw new \Exception("Stok {$product->name} tidak mencukupi saat proses checkout.");
                        }
                        $product->decrement('stock', $item->quantity);
                    }
                    $product->increment('total_sold', $item->quantity);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $item->quantity,
                        'subtotal' => $item->subtotal,
                        'notes' => $item->notes,
                        'product_image' => $product->image,
                    ]);
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => 'pending',
                    'notes' => 'Pesanan Pre-Order berhasil dibuat oleh pembeli.',
                    'changed_by_user_id' => $user->id,
                ]);

                // Notify store owner
                AppNotification::create([
                    'user_id' => $store->user_id,
                    'title' => 'Pesanan Pre-Order Baru Masuk!',
                    'message' => "{$user->name} membuat pesanan baru #{$order->order_number} senilai Rp " . number_format($subtotal, 0, ',', '.'),
                    'link' => "/seller/orders/{$order->id}",
                    'type' => 'order',
                ]);

                $createdOrderIds[] = $order->id;
            }

            // Clear processed items from cart
            $cart->items()->delete();

            DB::commit();

            return redirect()->route('checkout.confirmation', [
                'order_ids' => implode(',', $createdOrderIds),
            ])->with('success', 'Pesanan Pre-Order Anda berhasil dibuat dan telah diteruskan ke toko penjual!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }
    }

    public function confirmation(Request $request): Response
    {
        $orderIdsParam = $request->query('order_ids', '');
        $orderIds = array_filter(explode(',', $orderIdsParam));

        $orders = Order::whereIn('id', $orderIds)
            ->where('user_id', $request->user()->id)
            ->with(['store.campusLocation', 'items.product'])
            ->get();

        return Inertia::render('Buyer/OrderConfirmation', [
            'orders' => $orders,
        ]);
    }
}


<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PreOrderSystemTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        if (Store::count() === 0) {
            $this->seed();
        }
    }

    public function test_public_landing_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_public_canteen_marketplace_loads(): void
    {
        $response = $this->get('/canteen');
        $response->assertStatus(200);
    }

    public function test_public_student_marketplace_loads(): void
    {
        $response = $this->get('/student-market');
        $response->assertStatus(200);
    }

    public function test_public_products_catalog_loads(): void
    {
        $response = $this->get('/products');
        $response->assertStatus(200);
    }

    public function test_store_and_product_detail_page_loads(): void
    {
        $store = Store::first();
        $this->assertNotNull($store);

        $response = $this->get('/store/' . $store->slug);
        $response->assertStatus(200);

        $product = $store->products()->first();
        if ($product) {
            $prodResponse = $this->get('/store/' . $store->slug . '/product/' . $product->slug);
            $prodResponse->assertStatus(200);
        }
    }

    public function test_admin_can_access_admin_dashboard_and_panels(): void
    {
        $admin = User::whereIn('role', ['admin', 'super_admin'])->first() ?? User::factory()->create(['role' => 'super_admin']);
        $this->assertNotNull($admin);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get('/admin/stores')
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get('/admin/verifications')
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get('/admin/orders')
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get('/admin/reports')
            ->assertStatus(200);
    }

    public function test_seller_can_access_seller_dashboard(): void
    {
        $seller = User::whereIn('role', ['seller', 'seller_store', 'seller_student'])->has('store')->first();
        if (!$seller) {
            $seller = User::factory()->create(['role' => 'seller_store']);
            Store::factory()->create(['user_id' => $seller->id, 'status' => 'active']);
        }
        $this->assertNotNull($seller);

        $this->actingAs($seller)
            ->get('/seller/dashboard')
            ->assertStatus(200);

        $this->actingAs($seller)
            ->get('/seller/products')
            ->assertStatus(200);

        $this->actingAs($seller)
            ->get('/seller/orders')
            ->assertStatus(200);

        $this->actingAs($seller)
            ->get('/seller/reviews')
            ->assertStatus(200);

        $this->actingAs($seller)
            ->get('/seller/statistics')
            ->assertStatus(200);
    }

    public function test_buyer_cannot_access_admin_or_seller_panels(): void
    {
        $buyer = User::whereIn('role', ['buyer', 'user'])->doesntHave('store')->first() ?? User::factory()->create(['role' => 'user']);
        $this->assertNotNull($buyer);

        // Buyer to admin dashboard should return 403
        $this->actingAs($buyer)
            ->get('/admin/dashboard')
            ->assertStatus(403);

        // Buyer to seller dashboard without a store should redirect to register store (302) or 403
        $response = $this->actingAs($buyer)->get('/seller/dashboard');
        $this->assertTrue(in_array($response->status(), [302, 403]));
    }

    public function test_cart_and_checkout_flow(): void
    {
        $buyer = User::whereIn('role', ['buyer', 'user'])->first() ?? User::factory()->create(['role' => 'user']);
        $product = Product::where('is_available', true)
            ->where(function ($q) {
                $q->where('is_unlimited_stock', true)->orWhere('stock', '>=', 2);
            })
            ->first();

        $this->assertNotNull($buyer);
        $this->assertNotNull($product);

        // Add to cart
        $response = $this->actingAs($buyer)->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
            'special_instructions' => 'Sedikit pedas ya',
        ]);

        $response->assertRedirect();

        // View Cart
        $cartResponse = $this->actingAs($buyer)->get('/cart');
        $cartResponse->assertStatus(200);

        $store = $product->store;
        $store->update(['is_open' => true, 'po_status' => 'open', 'po_end_time' => now()->addDays(1)]);

        // Checkout
        $checkoutData = [
            'orders' => [
                [
                    'store_id' => $store->id,
                    'fulfillment_type' => 'pickup',
                    'pickup_location' => 'Kios Kantin GSG Lt. 1',
                    'buyer_notes' => 'Tolong siapkan tepat waktu jam 12:00',
                    'pickup_time' => now()->addHours(2)->format('Y-m-d H:i:s'),
                ]
            ]
        ];

        $orderSubmit = $this->actingAs($buyer)->post('/checkout', $checkoutData);
        $orderSubmit->assertRedirect();

        // Check that order exists
        $this->assertDatabaseHas('orders', [
            'user_id' => $buyer->id,
            'store_id' => $product->store_id,
            'fulfillment_type' => 'pickup',
        ]);
    }

    public function test_seller_can_update_order_status_progression(): void
    {
        $order = Order::with('store.user')->first();
        $this->assertNotNull($order);

        $seller = $order->store->user;
        $this->assertNotNull($seller);

        // Seller confirms order
        $response = $this->actingAs($seller)->post("/seller/orders/{$order->id}/status", [
            'status' => 'confirmed',
            'notes' => 'Pesanan diterima, mulai disiapkan.',
            'estimated_ready_at' => now()->addMinutes(45)->format('Y-m-d H:i:s'),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed',
        ]);

        // Seller sets ready for pickup
        $responseReady = $this->actingAs($seller)->post("/seller/orders/{$order->id}/status", [
            'status' => 'ready_for_pickup',
            'notes' => 'Pesanan sudah siap diambil di kios!',
        ]);

        $responseReady->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'ready_for_pickup',
        ]);
    }

    public function test_chat_conversation_and_messaging_flow(): void
    {
        $buyer = User::whereIn('role', ['buyer', 'user'])->first() ?? User::factory()->create(['role' => 'user']);
        $store = Store::first();

        $this->assertNotNull($buyer);
        $this->assertNotNull($store);

        // Buyer starts conversation with store
        $startResponse = $this->actingAs($buyer)->get("/chat/store/{$store->id}");
        $startResponse->assertRedirect();

        $conversation = Conversation::where('buyer_id', $buyer->id)
            ->where('store_id', $store->id)
            ->first();

        $this->assertNotNull($conversation);

        // Buyer sends a message
        $sendResponse = $this->actingAs($buyer)->postJson("/chat/{$conversation->id}/send", [
            'message' => 'Halo apakah menu ini masih ada stok untuk besok?',
        ]);

        $sendResponse->assertJson(['success' => true]);

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'sender_id' => $buyer->id,
            'message' => 'Halo apakah menu ini masih ada stok untuk besok?',
        ]);
    }
}

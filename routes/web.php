<?php

use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminSellerApplicationController;
use App\Http\Controllers\Admin\AdminStoreController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminVerificationController;
use App\Http\Controllers\BuyerOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\SellerDashboardController;
use App\Http\Controllers\Seller\SellerOrderController;
use App\Http\Controllers\Seller\SellerProductController;
use App\Http\Controllers\Seller\SellerStoreController;
use App\Http\Controllers\SellerApplicationController;
use App\Http\Controllers\StoreRegistrationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Marketplace & Landing Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/canteen', [MarketplaceController::class, 'canteen'])->name('marketplace.canteen');
Route::get('/student-market', [MarketplaceController::class, 'student'])->name('marketplace.student');
Route::get('/products', [MarketplaceController::class, 'products'])->name('marketplace.products');

// Open Store / Buka Toko entry points (guests redirect cleanly to /register)
Route::get('/open-store', [SellerApplicationController::class, 'create'])->name('open-store.create');
Route::get('/store/register', [SellerApplicationController::class, 'create'])->name('store.register');

// Store & Product Detail Routes (specific routes declared before wildcard {slug})
Route::get('/store/{storeSlug}/product/{productSlug}', [MarketplaceController::class, 'productDetail'])->name('marketplace.product');
Route::get('/store/{slug}', [MarketplaceController::class, 'storeDetail'])
    ->where('slug', '^(?!register$|status$)[^/]+$')
    ->name('marketplace.store');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Cart Management
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

    // Multi-store Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/confirmation', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

    // Buyer Orders
    Route::get('/orders', [BuyerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [BuyerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [BuyerOrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/complete', [BuyerOrderController::class, 'complete'])->name('orders.complete');
    Route::post('/orders/{order}/review', [BuyerOrderController::class, 'review'])->name('orders.review');

    // Real-Time Chat
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/store/{store}', [ChatController::class, 'start'])->name('chat.start');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/chat/{conversation}/poll', [ChatController::class, 'poll'])->name('chat.poll');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');

    // Open Store / Buka Toko (Khusus role User/Pembeli yang sudah login)
    Route::post('/open-store', [SellerApplicationController::class, 'store'])->name('open-store.store');
    Route::get('/open-store/status', [SellerApplicationController::class, 'status'])->name('open-store.status');

    // Backward compatible aliases
    Route::post('/store/register', [SellerApplicationController::class, 'store'])->name('store.register.post');
    Route::get('/store/status', [SellerApplicationController::class, 'status'])->name('store.status');

    // Generic dashboard redirect based on 4 User Roles
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->isSellerStore() || $user->isSellerStudent() || $user->isSeller()) {
            return redirect()->route('seller.dashboard');
        }
        return redirect()->route('home');
    })->name('dashboard');
});

// Seller Management Routes
Route::middleware(['auth', 'seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/', fn() => redirect()->route('seller.dashboard'));
    Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
    Route::post('/toggle-store-status', [SellerDashboardController::class, 'toggleStoreStatus'])->name('toggleStoreStatus');
    Route::post('/toggle-po-status', [SellerDashboardController::class, 'togglePoStatus'])->name('togglePoStatus');

    // Store profile & settings
    Route::get('/store/edit', [SellerStoreController::class, 'edit'])->name('store.edit');
    Route::post('/store/update', [SellerStoreController::class, 'update'])->name('store.update');
    Route::get('/reviews', [SellerStoreController::class, 'reviews'])->name('reviews.index');
    Route::post('/reviews/{review}/reply', [SellerStoreController::class, 'replyReview'])->name('reviews.reply');
    Route::get('/statistics', [SellerStoreController::class, 'statistics'])->name('statistics');

    // Products Management
    Route::get('/products', [SellerProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [SellerProductController::class, 'create'])->name('products.create');
    Route::post('/products', [SellerProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [SellerProductController::class, 'edit'])->name('products.edit');
    Route::post('/products/{product}', [SellerProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [SellerProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/toggle', [SellerProductController::class, 'toggleAvailability'])->name('products.toggle');
    Route::post('/products/{product}/stock', [SellerProductController::class, 'updateStock'])->name('products.stock');

    // Orders Management
    Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [SellerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [SellerOrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

// Administrator Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // User Management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Store Management
    Route::get('/stores', [AdminStoreController::class, 'index'])->name('stores.index');
    Route::post('/stores/{store}/status', [AdminStoreController::class, 'updateStatus'])->name('stores.status');
    Route::delete('/stores/{store}', [AdminStoreController::class, 'destroy'])->name('stores.destroy');

    // Seller Applications Verification (Toko Umum Kantin & Toko Mahasiswa)
    Route::get('/seller-applications', [AdminSellerApplicationController::class, 'index'])->name('seller-applications.index');
    Route::post('/seller-applications/{application}/approve', [AdminSellerApplicationController::class, 'approve'])->name('seller-applications.approve');
    Route::post('/seller-applications/{application}/reject', [AdminSellerApplicationController::class, 'reject'])->name('seller-applications.reject');

    // Legacy Store Verifications Queue (redirect to seller-applications)
    Route::get('/verifications', [AdminSellerApplicationController::class, 'index'])->name('verifications.index');
    Route::post('/verifications/{verification}/approve', [AdminVerificationController::class, 'approve'])->name('verifications.approve');
    Route::post('/verifications/{verification}/reject', [AdminVerificationController::class, 'reject'])->name('verifications.reject');

    // Categories Management
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories/product', [AdminCategoryController::class, 'storeProductCategory'])->name('categories.product.store');
    Route::delete('/categories/product/{category}', [AdminCategoryController::class, 'destroyProductCategory'])->name('categories.product.destroy');
    Route::post('/categories/store', [AdminCategoryController::class, 'storeStoreCategory'])->name('categories.store.store');
    Route::delete('/categories/store/{category}', [AdminCategoryController::class, 'destroyStoreCategory'])->name('categories.store.destroy');

    // Product Oversight
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::post('/products/{product}/toggle', [AdminProductController::class, 'toggleAvailability'])->name('products.toggle');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    // Order & Transaction Oversight
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');

    // Reports & Analytics
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
});

require __DIR__.'/auth.php';

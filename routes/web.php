<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ShopController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\FlashSaleController as AdminFlashSaleController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FlashSaleController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\SellersController;

// Authentication Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
});

// Logout Route (Authenticated users only)
Route::middleware('auth')->post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard Routes (Authenticated users with role checks)
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/seller/dashboard', [DashboardController::class, 'seller'])->name('seller.dashboard');
    Route::get('/customer/dashboard', [DashboardController::class, 'customer'])->name('customer.dashboard');
});

// Admin Routes (Admin users only)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/toggle', [ProductController::class, 'toggleStatus'])->name('products.toggle');

    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');
    Route::post('/categories/{category}/toggle', [AdminCategoryController::class, 'toggleStatus'])->name('categories.toggle');

    Route::get('/shops', [ShopController::class, 'index'])->name('shops.index');
    Route::get('/shops/create', [ShopController::class, 'create'])->name('shops.create');
    Route::post('/shops', [ShopController::class, 'store'])->name('shops.store');
    Route::get('/shops/{shop}/edit', [ShopController::class, 'edit'])->name('shops.edit');
    Route::put('/shops/{shop}', [ShopController::class, 'update'])->name('shops.update');
    Route::delete('/shops/{shop}', [ShopController::class, 'destroy'])->name('shops.destroy');
    Route::post('/shops/{shop}/toggle', [ShopController::class, 'toggleStatus'])->name('shops.toggle');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/users', [ReportController::class, 'users'])->name('reports.users');
    Route::get('/reports/orders', [ReportController::class, 'orders'])->name('reports.orders');
    Route::get('/reports/products', [ReportController::class, 'products'])->name('reports.products');
    Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/logo', [SettingController::class, 'updateLogo'])->name('settings.update.logo');
    Route::post('/settings/backup', [SettingController::class, 'backup'])->name('settings.backup');
    Route::post('/settings/clear-cache', [SettingController::class, 'clearCache'])->name('settings.clear-cache');
    Route::post('/settings/banners', [SettingController::class, 'storeBanner'])->name('settings.banners.store');
    Route::put('/settings/banners/{banner}', [SettingController::class, 'updateBanner'])->name('settings.banners.update');
    Route::delete('/settings/banners/{banner}', [SettingController::class, 'deleteBanner'])->name('settings.banners.delete');
    Route::post('/settings/banners/reorder', [SettingController::class, 'reorderBanners'])->name('settings.banners.reorder');

    // Flash Sale Routes
    Route::get('/flash-sale', [AdminFlashSaleController::class, 'index'])->name('flash-sale.index');
    Route::get('/flash-sale/create', [AdminFlashSaleController::class, 'create'])->name('flash-sale.create');
    Route::post('/flash-sale', [AdminFlashSaleController::class, 'store'])->name('flash-sale.store');
    Route::get('/flash-sale/{product}/edit', [AdminFlashSaleController::class, 'edit'])->name('flash-sale.edit');
    Route::put('/flash-sale/{product}', [AdminFlashSaleController::class, 'update'])->name('flash-sale.update');
    Route::delete('/flash-sale/{product}', [AdminFlashSaleController::class, 'destroy'])->name('flash-sale.destroy');
    Route::post('/flash-sale/{product}/toggle', [AdminFlashSaleController::class, 'toggleStatus'])->name('flash-sale.toggle');
});

// Home Route
Route::get('/', [HomeController::class, 'index'])->name('home');

// Flash Sale Routes
Route::get('/flash-sale', [FlashSaleController::class, 'index'])->name('flash-sale.index');

// Categories Routes
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

// Products Routes
Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
Route::get('/products/search', [ProductsController::class, 'search'])->name('products.search');
Route::get('/products/{product}', [ProductsController::class, 'show'])->name('products.show');

// Cart Routes
Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

// Checkout Routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/payment/{order}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/payment/{order}', [CheckoutController::class, 'processPayment'])->name('checkout.payment.process');
});

// Wishlist Routes
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add/{product}', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::delete('/wishlist/remove/{product}', [WishlistController::class, 'remove'])->name('wishlist.remove');
    Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/wishlist/count', [WishlistController::class, 'count'])->name('wishlist.count');
    Route::delete('/wishlist/clear', [WishlistController::class, 'clear'])->name('wishlist.clear');
});

// Customer Dashboard Routes
Route::middleware('auth')->group(function () {
    Route::get('/customer/orders', function () {
        return view('dashboard.customer.orders');
    })->name('orders.index');
    
    Route::get('/customer/profile', function () {
        return view('dashboard.customer.profile');
    })->name('profile.show');
    
    Route::get('/customer/addresses', function () {
        return view('dashboard.customer.addresses');
    })->name('addresses.index');
    
    Route::get('/customer/payments', function () {
        return view('dashboard.customer.payments');
    })->name('payments.index');
    
    Route::get('/customer/reviews', function () {
        return view('dashboard.customer.reviews');
    })->name('reviews.index');
    
    Route::get('/customer/notifications', function () {
        return view('dashboard.customer.notifications');
    })->name('notifications.index');
    
    Route::get('/customer/settings', function () {
        return view('dashboard.customer.settings');
    })->name('settings.index');
});

// Sellers Routes
Route::get('/sellers', [SellersController::class, 'index'])->name('sellers.index');
Route::get('/sellers/{seller}', [SellersController::class, 'show'])->name('sellers.show');

// Temporary route to test settings
Route::get('/test-settings', function () {
    $headerLogo = App\Models\Setting::getValue('header_logo');
    $footerLogo = App\Models\Setting::getValue('footer_logo');
    
    return response()->json([
        'header_logo' => $headerLogo,
        'footer_logo' => $footerLogo,
        'header_exists' => $headerLogo ? true : false,
        'footer_exists' => $footerLogo ? true : false,
        'header_path' => $headerLogo ? asset('storage/' . $headerLogo) : null,
        'footer_path' => $footerLogo ? asset('storage/' . $footerLogo) : null,
    ]);
});

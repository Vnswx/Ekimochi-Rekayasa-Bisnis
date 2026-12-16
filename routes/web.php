<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [DashboardController::class, 'index'])->name('home');

// Health check endpoint (Railway healthcheckPath in railway.json)
Route::get('/up', fn () => response('ok', 200))->name('health');

// Guest routes (only accessible when not authenticated)
Route::middleware('guest')->group(function () {
    // Register
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Google OAuth
    Route::get('/auth/google', [App\Http\Controllers\Auth\GoogleController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [App\Http\Controllers\Auth\GoogleController::class, 'handleGoogleCallback'])->name('auth.google.callback');

    // Forgot Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// Public Catalog Routes
Route::get('/products', [App\Http\Controllers\ProductCatalogController::class, 'index'])->name('catalog.index');
Route::get('/products/{product}', [App\Http\Controllers\ProductCatalogController::class, 'show'])->name('catalog.show');

// Public Dashboard (Landing Page)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// FAQ Page
Route::view('/faq', 'faq')->name('faq');

// Ulasan produk (pelanggan login, validasi pembelian di controller)
Route::post('/products/{product}/testimoni', [App\Http\Controllers\TestimonialController::class, 'store'])
    ->middleware('auth')->name('catalog.testimonial.store');

// Halaman legal
Route::view('/syarat-ketentuan', 'legal.terms')->name('terms');
Route::view('/kebijakan-privasi', 'legal.privacy')->name('privacy');

// About Page
Route::view('/about', 'about')->name('about');

// Halaman statis legal & kontak
Route::get('/kontak', function () {
    $outlets = \App\Models\Outlet::active()->take(3)->get();
    return view('contact', compact('outlets'));
})->name('contact');

// Outlets Page
Route::get('/outlets', function() {
    $outlets = \App\Models\Outlet::active()->with('tables')->get();
    return view('outlets.index', compact('outlets'));
})->name('outlets.index');

// Blog Page
Route::get('/blog', function () {
    $promos = \App\Models\Promo::active()->orderBy('created_at', 'desc')->get();
    return view('blog.blog', compact('promos'));
})->name('blog');

// Testimoni Pelanggan (publik)
Route::get('/testimonials', [App\Http\Controllers\TestimonialController::class, 'index'])->name('testimonials.index');

// Lacak Pesanan (publik, tanpa login)
Route::get('/lacak-pesanan', [App\Http\Controllers\OrderTrackController::class, 'index'])->name('tracking.index');
Route::post('/lacak-pesanan', [App\Http\Controllers\OrderTrackController::class, 'search'])->name('tracking.search');

// Cart Routes (public)
Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update/{product}', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{product}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
Route::delete('/cart/custom/{index}', [App\Http\Controllers\CartController::class, 'removeCustomPackage'])->name('cart.removeCustom');

// Package Routes (public)
Route::get('/packages', [App\Http\Controllers\PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/custom/builder', [App\Http\Controllers\PackageController::class, 'customBuilder'])->name('packages.custom');
Route::post('/packages/custom/add-to-cart', [App\Http\Controllers\PackageController::class, 'addCustomToCart'])->name('packages.addCustomToCart');
Route::get('/packages/{package}', [App\Http\Controllers\PackageController::class, 'show'])->name('packages.show');
Route::post('/packages/{package}/add-to-cart', [App\Http\Controllers\PackageController::class, 'addToCart'])->name('packages.addToCart');
// Order detail, Checkout & Pembayaran (publik - tamu boleh pesan; akses order
// tamu dikunci session token yang dibuat saat checkout)
Route::get('/orders/{order}', [App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');
Route::get('/checkout', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [App\Http\Controllers\CheckoutController::class, 'store'])->name('checkout.store');

// QR Scan for Dine In
Route::get('/scan/{qrToken}', function($qrToken) {
    $table = App\Models\OutletTable::where('qr_token', $qrToken)
        ->where('is_active', true)
        ->with('outlet')
        ->first();
    
    if (!$table) {
        return redirect()->route('home')->with('error', 'QR Code tidak valid');
    }
    
    // Redirect ke checkout dengan QR token
    return redirect()->route('checkout.index', ['qr' => $qrToken]);
})->name('scan.table');

// Payment
Route::get('/payment/{order}', [App\Http\Controllers\PaymentController::class, 'create'])->name('payment.create');
Route::get('/payment/{payment}/show', [App\Http\Controllers\PaymentController::class, 'show'])->name('payment.show');
Route::get('/payment/{payment}/status', [App\Http\Controllers\PaymentController::class, 'checkStatus'])->name('payment.status');
Route::post('/payment/{payment}/method', [App\Http\Controllers\PaymentController::class, 'chooseMethod'])->name('payment.method');


// Authenticated routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/email', [ProfileController::class, 'updateEmail'])->name('profile.email');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto'])->name('profile.photo.upload');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');

    // Kirim ulasan produk (hanya pembeli produk tsb)
    Route::post('/testimonials', [App\Http\Controllers\TestimonialController::class, 'store'])->name('testimonials.store');

    // Wishlist
    Route::get('/wishlist', [App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [App\Http\Controllers\WishlistController::class, 'store'])->name('wishlist.store');
    Route::post('/wishlist/{product}/move-to-cart', [App\Http\Controllers\WishlistController::class, 'moveToCart'])->name('wishlist.moveToCart');
    Route::delete('/wishlist/{product}', [App\Http\Controllers\WishlistController::class, 'destroy'])->name('wishlist.destroy');

    // Preferensi & Riwayat Notifikasi
    Route::get('/notification', [NotificationController::class, 'index'])->name('notification.index');
    Route::put('/notification', [NotificationController::class, 'update'])->name('notification.update');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notification.readAll');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notification.read');

    // RMA (retur/tukar) - khusus pelanggan terdaftar
    Route::get('/orders/{order}/retur', [App\Http\Controllers\ReturnController::class, 'create'])->name('orders.retur.create');
    Route::post('/orders/{order}/retur', [App\Http\Controllers\ReturnController::class, 'store'])->name('orders.retur.store');

    // Admin routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
        
        // Products
        Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
        
        // Categories
        Route::get('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.destroy');
        
        // Sales / Orders
        Route::get('/sales', [\App\Http\Controllers\Admin\SalesController::class, 'index'])->name('sales.index');
        Route::get('/sales/{order}', [\App\Http\Controllers\Admin\SalesController::class, 'show'])->name('sales.show');
        Route::put('/sales/{order}/status', [\App\Http\Controllers\Admin\SalesController::class, 'updateStatus'])->name('sales.updateStatus');
        
        // Retur & Tukar (RMA)
        Route::get('/returns', [\App\Http\Controllers\Admin\ReturnController::class, 'index'])->name('returns.index');
        Route::get('/returns/{return}', [\App\Http\Controllers\Admin\ReturnController::class, 'show'])->name('returns.show');
        Route::patch('/returns/{return}', [\App\Http\Controllers\Admin\ReturnController::class, 'update'])->name('returns.update');

        // Outlets & Tables
        Route::get('/outlets', function() {
            $outlets = App\Models\Outlet::with('tables')->get();
            return view('admin.outlets.index', compact('outlets'));
        })->name('outlets.index');
        
        // Users Management
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except(['show']);
        
        // CRM
        Route::get('/crm', [\App\Http\Controllers\Admin\CrmController::class, 'index'])->name('crm.index');
        
        // User Settings (Manajemen Pengguna)
        Route::get('/user-settings', [\App\Http\Controllers\Admin\UserSettingsController::class, 'index'])->name('userSettings.index');
        
        // Order Settings (Manajemen Pesanan & Pengiriman)
        Route::get('/order-settings', [\App\Http\Controllers\Admin\OrderSettingsController::class, 'index'])->name('orderSettings.index');
        Route::put('/order-settings/{order}/status', [\App\Http\Controllers\Admin\OrderSettingsController::class, 'updateStatus'])->name('orderSettings.updateStatus');
        Route::put('/order-settings/{order}/tracking', [\App\Http\Controllers\Admin\OrderSettingsController::class, 'updateTracking'])->name('orderSettings.updateTracking');

        // Laporan Keuangan (laba/rugi + pengeluaran)
        Route::get('/financial', [\App\Http\Controllers\Admin\FinanceController::class, 'index'])->name('financial.index');
        Route::post('/financial/expenses', [\App\Http\Controllers\Admin\FinanceController::class, 'storeExpense'])->name('financial.expenses.store');
        Route::delete('/financial/expenses/{expense}', [\App\Http\Controllers\Admin\FinanceController::class, 'destroyExpense'])->name('financial.expenses.destroy');

        // Kurir & tarif ongkir
        Route::get('/couriers', [\App\Http\Controllers\Admin\ShippingCourierController::class, 'index'])->name('couriers.index');
        Route::post('/couriers', [\App\Http\Controllers\Admin\ShippingCourierController::class, 'store'])->name('couriers.store');
        Route::put('/couriers/{courier}', [\App\Http\Controllers\Admin\ShippingCourierController::class, 'update'])->name('couriers.update');
        Route::delete('/couriers/{courier}', [\App\Http\Controllers\Admin\ShippingCourierController::class, 'destroy'])->name('couriers.destroy');
        Route::post('/couriers/{courier}/toggle', [\App\Http\Controllers\Admin\ShippingCourierController::class, 'toggle'])->name('couriers.toggle');
        
        // Analitik & Statistik
        Route::get('/analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('analytics.index');

        // Pengaturan Website (logo, favicon, nama toko, kontak)
        Route::get('/settings', [\App\Http\Controllers\Admin\WebsiteSettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [\App\Http\Controllers\Admin\WebsiteSettingsController::class, 'update'])->name('settings.update');
        
        // Promo & Diskon
        Route::get('/promo', [\App\Http\Controllers\Admin\PromoController::class, 'index'])->name('promo.index');
        Route::get('/promo/create', [\App\Http\Controllers\Admin\PromoController::class, 'create'])->name('promo.create');
        Route::post('/promo', [\App\Http\Controllers\Admin\PromoController::class, 'store'])->name('promo.store');
        Route::get('/promo/{promo}/edit', [\App\Http\Controllers\Admin\PromoController::class, 'edit'])->name('promo.edit');
        Route::put('/promo/{promo}', [\App\Http\Controllers\Admin\PromoController::class, 'update'])->name('promo.update');
        Route::delete('/promo/{promo}', [\App\Http\Controllers\Admin\PromoController::class, 'destroy'])->name('promo.destroy');
        Route::post('/promo/{promo}/toggle', [\App\Http\Controllers\Admin\PromoController::class, 'toggle'])->name('promo.toggle');
        
        // Outlet & QR Management
        Route::get('/outlet', [\App\Http\Controllers\Admin\OutletController::class, 'index'])->name('outlet.index');
        Route::get('/outlet/create', [\App\Http\Controllers\Admin\OutletController::class, 'create'])->name('outlet.create');
        Route::post('/outlet', [\App\Http\Controllers\Admin\OutletController::class, 'store'])->name('outlet.store');
        Route::get('/outlet/{outlet}/edit', [\App\Http\Controllers\Admin\OutletController::class, 'edit'])->name('outlet.edit');
        Route::put('/outlet/{outlet}', [\App\Http\Controllers\Admin\OutletController::class, 'update'])->name('outlet.update');
        Route::delete('/outlet/{outlet}', [\App\Http\Controllers\Admin\OutletController::class, 'destroy'])->name('outlet.destroy');
        Route::post('/outlet/{outlet}/toggle', [\App\Http\Controllers\Admin\OutletController::class, 'toggleOutlet'])->name('outlet.toggle');
        Route::post('/outlet/{outlet}/tables', [\App\Http\Controllers\Admin\OutletController::class, 'storeTable'])->name('outlet.tables.store');
        Route::post('/outlet/tables/{table}/toggle', [\App\Http\Controllers\Admin\OutletController::class, 'toggleTable'])->name('outlet.tables.toggle');
        Route::delete('/outlet/tables/{table}', [\App\Http\Controllers\Admin\OutletController::class, 'destroyTable'])->name('outlet.tables.destroy');
    });
});

// Midtrans Webhook (public, no CSRF)
Route::post('/payment/notification', [App\Http\Controllers\PaymentController::class, 'notification'])->name('payment.notification');

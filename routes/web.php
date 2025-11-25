<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\ValidationController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return redirect('/admin/dashboard');
        } elseif ($user->isSeller()) {
            return redirect()->route('seller.overview');
        }
        // Buyers stay on home
    }

    $products = \App\Models\Produk::with(['penjual', 'kategori'])->latest()->take(15)->get();
    return view('home', compact('products'));
})->name('home');

// Registration Success Page
Route::middleware(['auth'])->get('/registration-success', function () {
    return view('auth.registration-success');
})->name('registration.success');

// Seller Verification Routes (accessible without middleware for new registrations)
Route::get('/seller/verification', [VerificationController::class, 'show'])->name('seller.verification.show');
Route::post('/seller/verification', [VerificationController::class, 'store'])->name('seller.verification.store');

// Product Routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{id}', function ($id) {
    $product = \App\Models\Produk::with(['penjual', 'kategori'])->findOrFail($id);
    return view('product.show', compact('product'));
})->name('product.show');
Route::get('/search', [ProductController::class, 'search'])->name('products.search');

// Cart Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/cart', function () {
        return view('cart.index');
    })->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::get('/checkout', function () {
        return view('checkout.index');
    })->name('checkout');
});

Route::get('admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'admin'])
    ->name('admin.dashboard');

// Admin Routes
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers');
    Route::patch('/customers/{id}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');

    Route::get('/products', [AdminProductController::class, 'index'])->name('products');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}/edit', [AdminOrderController::class, 'edit'])->name('orders.edit');
    Route::patch('/orders/{id}', [AdminOrderController::class, 'update'])->name('orders.update');
    Route::patch('/orders/{id}/payment', [AdminOrderController::class, 'updatePayment'])->name('orders.update-payment');

    // Order Activity Routes
    Route::post('/orders/{id}/activities', [AdminOrderController::class, 'storeActivity'])->name('orders.activities.store');
    Route::patch('/orders/{id}/activities/{activityId}', [AdminOrderController::class, 'updateActivity'])->name('orders.activities.update');
    Route::delete('/orders/{id}/activities/{activityId}', [AdminOrderController::class, 'deleteActivity'])->name('orders.activities.delete');

    // Seller Validation Routes
    Route::get('/validation', [ValidationController::class, 'index'])->name('validation.index');
    Route::get('/validation/{id}', [ValidationController::class, 'show'])->name('validation.show');
    Route::patch('/validation/{id}/approve', [ValidationController::class, 'approve'])->name('validation.approve');
    Route::patch('/validation/{id}/reject', [ValidationController::class, 'reject'])->name('validation.reject');
});

// Seller Routes - Protected by seller.approved middleware
Route::middleware(['auth', 'verified', 'seller.approved'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/', [SellerController::class, 'overview'])->name('index');
    Route::get('/overview', [SellerController::class, 'overview'])->name('overview');
    Route::get('/add-listing', [SellerController::class, 'addListing'])->name('add-listing');
    Route::get('/my-listing', [SellerController::class, 'myListing'])->name('my-listing');
    Route::post('/listing', [SellerController::class, 'storeListing'])->name('store-listing');
    Route::get('/listing/{id}/edit', [SellerController::class, 'editListing'])->name('edit-listing');
    Route::put('/listing/{id}', [SellerController::class, 'updateListing'])->name('update-listing');
    Route::delete('/listing/{id}', [SellerController::class, 'deleteListing'])->name('delete-listing');
});

Route::middleware(['auth'])->group(function () {
    Route::get('profile', [ProfileController::class, 'index'])->name('profile.index');

    Route::get('profile/edit', [ProfileController::class, 'index'])->name('profile.edit');

    Route::get('profile/orders', [ProfileController::class, 'orders'])->name('profile.orders');

    Route::get('profile/notifications', [ProfileController::class, 'notifications'])->name('profile.notifications');

    // Order details
    Route::get('orders/{id}', [OrderController::class, 'show'])->name('orders.show');

    Route::patch('profile', function () {
        // Handle profile update logic here
        return redirect()->route('profile.index')->with('success', 'Profile updated successfully!');
    })->name('profile.update');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\MedicineController as CustomerMedicineController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MedicineController;
use App\Http\Controllers\Admin\OrderController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Customer Medicine Browsing Routes
Route::get('/medicines', [CustomerMedicineController::class, 'index'])->name('customer.medicines.index');
Route::get('/medicines/{slug}', [CustomerMedicineController::class, 'show'])->name('customer.medicines.show');
Route::get('/categories/{slug}', [CustomerMedicineController::class, 'category'])->name('customer.medicines.category');

// Customer Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('customer.cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('customer.cart.add');
Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('customer.cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('customer.cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('customer.cart.clear');

// Authenticated Customer Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Profile Routes
    Route::prefix('profile')->name('customer.profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [ProfileController::class, 'update'])->name('update');
    });

    // Order Routes
    Route::prefix('orders')->name('customer.orders.')->group(function () {
        Route::get('/', [CustomerOrderController::class, 'index'])->name('index');
        Route::get('/create', [CustomerOrderController::class, 'create'])->name('create');
        Route::post('/', [CustomerOrderController::class, 'store'])->name('store');
        Route::get('/{order}', [CustomerOrderController::class, 'show'])->name('show');
        Route::post('/{order}/cancel', [CustomerOrderController::class, 'cancel'])->name('cancel');
    });
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Users Management
    Route::resource('users', UserController::class);
    
    // Roles Management
    Route::resource('roles', RoleController::class);
    
    // Categories Management
    Route::resource('categories', CategoryController::class);
    
    // Medicines Management
    Route::resource('medicines', MedicineController::class);
    
    // Orders Management
    Route::resource('orders', OrderController::class)->except(['create', 'store']);
    Route::post('/orders/{order}/approve', [OrderController::class, 'approve'])->name('orders.approve');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});
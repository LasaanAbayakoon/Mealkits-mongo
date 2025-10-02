<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

// Home page for authenticated users
Route::middleware(['auth'])->group(function () {
    Route::get('/home', function () {
        return view('index');
    })->name('home');
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Livewire Demo Route
    Route::get('/livewire-demo', function () {
        return view('livewire-demo');
    })->name('livewire.demo');
    
    // Debug route to check meals
    Route::get('/debug-meals', function () {
        $meals = \App\Models\Meal::all();
        return response()->json([
            'count' => $meals->count(),
            'meals' => $meals->toArray()
        ]);
    })->name('debug.meals');
    
    // Dedicated pages for each section
    Route::get('/about', function () {
        return view('about');
    })->name('about');
    
    Route::get('/meals', [App\Http\Controllers\MealController::class, 'index'])->name('meals');
    
    Route::get('/recipes', [App\Http\Controllers\RecipeController::class, 'index'])->name('recipes');
    
    // Cart routes
    Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{id}', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
    Route::get('/cart/count', [App\Http\Controllers\CartController::class, 'getCartCount'])->name('cart.count');
    
    // Checkout routes
    Route::get('/checkout', [App\Http\Controllers\OrderController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout/process', [App\Http\Controllers\OrderController::class, 'processOrder'])->name('checkout.process');
    Route::get('/order/confirmation/{orderId}', [App\Http\Controllers\OrderController::class, 'confirmation'])->name('order.confirmation');
    Route::get('/my-orders', [App\Http\Controllers\OrderController::class, 'myOrders'])->name('orders.index');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // User management
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])->name('admin.users');
    Route::delete('/users/{id}', [App\Http\Controllers\AdminController::class, 'deleteUser'])->name('admin.users.delete');
    
    // Meal management
    Route::get('/meals', [App\Http\Controllers\AdminController::class, 'meals'])->name('admin.meals');
    Route::get('/meals/create', [App\Http\Controllers\AdminController::class, 'createMeal'])->name('admin.create-meal');
    Route::post('/meals', [App\Http\Controllers\AdminController::class, 'storeMeal'])->name('admin.store-meal');
    Route::get('/meals/{id}/edit', [App\Http\Controllers\AdminController::class, 'editMeal'])->name('admin.edit-meal');
    Route::put('/meals/{id}', [App\Http\Controllers\AdminController::class, 'updateMeal'])->name('admin.update-meal');
    Route::delete('/meals/{id}', [App\Http\Controllers\AdminController::class, 'deleteMeal'])->name('admin.meals.delete');
    
    // Order management
    Route::get('/orders', [App\Http\Controllers\AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{id}/view', [App\Http\Controllers\AdminController::class, 'viewOrder'])->name('admin.orders.view');
});

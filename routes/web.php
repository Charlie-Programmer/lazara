<?php

use App\Http\Controllers\ReceiptController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Staff;
use App\Http\Controllers\Customer;
use App\Http\Controllers\DashboardRedirectController;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')
    ->get('/dashboard', DashboardRedirectController::class)
    ->name('dashboard');

Route::middleware('auth')->get('receipts/{order}', [ReceiptController::class, 'show'])->name('receipt');


Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [Admin\DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('products', Admin\ProductController::class);


        Route::get('inventory', [Admin\InventoryController::class, 'index'])
            ->name('inventory');

        Route::post('inventory/stock-in', [Admin\InventoryController::class, 'stockIn'])
            ->name('inventory.stock-in');

  
        Route::get('transactions/export', [Admin\TransactionController::class, 'export'])
            ->name('transactions.export');

        Route::get('transactions', [Admin\TransactionController::class, 'index'])
            ->name('transactions');

        Route::get('reports/export', [Admin\ReportController::class, 'export'])
            ->name('reports.export');

        Route::get('reports', [Admin\ReportController::class, 'index'])
            ->name('reports');

  
        Route::resource('staff', Admin\StaffController::class)
            ->except(['show', 'destroy', 'create']);

        Route::patch('staff/{staff}/toggle', [Admin\StaffController::class, 'toggle'])
            ->name('staff.toggle');

        Route::resource('categories', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    });




Route::middleware(['auth', 'role:staff,admin'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {

        Route::get('/', [Staff\DashboardController::class, 'index'])
            ->name('dashboard');

    
        Route::get('orders', [Staff\OrderController::class, 'index'])
            ->name('orders');

        Route::patch('orders/{order}/status', [Staff\OrderController::class, 'updateStatus'])
            ->name('orders.status');

  
        Route::get('inventory', [Staff\InventoryController::class, 'index'])
            ->name('inventory');

        Route::post('inventory/stock-in', [Staff\InventoryController::class, 'stockIn'])
            ->name('inventory.stock-in');

        Route::get('products', [Staff\ProductController::class, 'index'])
            ->name('products');
    });



Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        Route::get('/home', [Customer\DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/shop', [Customer\ShopController::class, 'index'])
            ->name('shop');

        Route::get('/cart', [Customer\CartController::class, 'index'])
            ->name('cart');

        Route::post('/cart', [Customer\CartController::class, 'store'])
            ->name('cart.store');

        Route::patch('/cart/{item}', [Customer\CartController::class, 'update'])
            ->name('cart.update');

        Route::delete('/cart/{item}', [Customer\CartController::class, 'destroy'])
            ->name('cart.destroy');

        Route::delete('/cart', [Customer\CartController::class, 'clear'])
            ->name('cart.clear');

        Route::get('/checkout', [Customer\CheckoutController::class, 'show'])
            ->name('checkout');

        Route::post('/checkout', [Customer\CheckoutController::class, 'place'])
            ->name('checkout.place');

        Route::get('/my-orders', [Customer\OrderController::class, 'index'])
            ->name('orders');
    });

require __DIR__.'/auth.php';

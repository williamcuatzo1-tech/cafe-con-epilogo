<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CoffeeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExchangeController as AdminExchangeController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PromotionController as AdminPromotionController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ExchangeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'index'])->name('catalog');
Route::get('/promociones', [PromotionController::class, 'index'])->name('promotions.index');
Route::get('/legal/{page?}', [LegalController::class, 'show'])->name('legal');

Route::get('/dashboard', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('catalog');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrito', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/carrito/{key}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/carrito/{key}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pago/{order}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/pago/{order}', [CheckoutController::class, 'pay'])->name('checkout.pay');
    Route::post('/pago/{order}/tienda', [CheckoutController::class, 'payInStore'])->name('checkout.in-store');
    Route::get('/pago/{order}/aprobado', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('/mis-pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/mis-pedidos/{order}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('/intercambios', [ExchangeController::class, 'index'])->name('exchanges.index');
    Route::get('/intercambios/nuevo', [ExchangeController::class, 'create'])->name('exchanges.create');
    Route::post('/intercambios', [ExchangeController::class, 'store'])->name('exchanges.store');
    Route::get('/intercambios/{exchange}', [ExchangeController::class, 'show'])->name('exchanges.show');
    Route::patch('/intercambios/{exchange}/cancelar', [ExchangeController::class, 'cancel'])->name('exchanges.cancel');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('usuarios', UserController::class)
        ->parameters(['usuarios' => 'user'])->names('users')->except('show');

    Route::resource('promociones', AdminPromotionController::class)
        ->parameters(['promociones' => 'promotion'])->names('promotions')->except('show');

    Route::get('inventario', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('inventario/ajuste', [InventoryController::class, 'adjust'])->name('inventory.adjust');

    Route::resource('libros', BookController::class)
        ->parameters(['libros' => 'book'])->names('books')->except('show');

    Route::resource('cafes', CoffeeController::class)
        ->parameters(['cafes' => 'coffee'])->names('coffees')->except('show');

    Route::get('pedidos/buscar', [AdminOrderController::class, 'search'])->name('orders.search');
    Route::get('pedidos', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('pedidos/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('pedidos/{order}/estado', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('intercambios/buscar', [AdminExchangeController::class, 'search'])->name('exchanges.search');
    Route::get('intercambios', [AdminExchangeController::class, 'index'])->name('exchanges.index');
    Route::get('intercambios/{exchange}', [AdminExchangeController::class, 'show'])->name('exchanges.show');
    Route::patch('intercambios/{exchange}/estado', [AdminExchangeController::class, 'updateStatus'])->name('exchanges.status');
});

require __DIR__.'/auth.php';
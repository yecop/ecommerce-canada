<?php

use Illuminate\Support\Facades\Route;

// Controladores y Livewire - Panel de Administración
use App\Livewire\Admin\ProductTypeManager;
use App\Livewire\Admin\ProductManager;
use App\Livewire\Admin\CouponManager;
use App\Livewire\Admin\ProductImporter;
use App\Livewire\Admin\OrderManager;
use App\Livewire\Admin\ReportManager; // Agregado para que funcionen los reportes

// Controladores y Livewire - Tienda Pública y Cliente
use App\Livewire\Public\Catalog;
use App\Livewire\Public\Cart;
use App\Http\Controllers\StripeController;
use App\Livewire\Public\CustomerDashboard;
use App\Http\Controllers\CustomerReceiptController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


// =========================================================
// 1. TIENDA PÚBLICA (Catálogo y Carrito)
// =========================================================
Route::get('/', Catalog::class)->name('home');
Route::get('/cart', Cart::class)->name('cart');


// =========================================================
// 2. PASARELA DE PAGOS (Stripe)
// =========================================================
Route::get('/checkout', \App\Livewire\Public\Checkout::class)->name('checkout');
Route::get('/checkout/success', [StripeController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [StripeController::class, 'cancel'])->name('checkout.cancel');

// El Webhook de Stripe va sin protección CSRF
Route::post('/stripe/webhook', [StripeController::class, 'webhook'])
    ->name('stripe.webhook')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);


// =========================================================
// 3. PANEL DE CLIENTE (Historial de Compras)
// =========================================================
Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('/profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::middleware(['auth'])->group(function () {
    Route::get('/my-orders', CustomerDashboard::class)->name('customer.orders');
    Route::get('/my-orders/{order}/receipt', [CustomerReceiptController::class, 'downloadReceipt'])->name('customer.receipt.pdf');
});


// =========================================================
// 4. PANEL DE ADMINISTRACIÓN (Protegido por Rol: Admin)
// =========================================================
// Nota: Quité el ->name('admin.') global para evitar conflictos con tu sidebar actual.
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->group(function () {
    
    // Vista base del dashboard admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); // Asegúrate de crear este archivo blade si no lo tienes
    })->name('admin.dashboard');

    // Módulos de Catálogo
    Route::get('/product-types', ProductTypeManager::class)->name('admin.product-types');
    Route::get('/products', ProductManager::class)->name('admin.products');
    
    // Módulos de Ventas y Marketing
    Route::get('/coupons', CouponManager::class)->name('admin.coupons');
    Route::get('/orders', OrderManager::class)->name('orders');
    
    // Herramientas y Reportes
    Route::get('/import-products', ProductImporter::class)->name('import-products');
    Route::get('/reports', ReportManager::class)->name('reports');
});

require __DIR__.'/auth.php';

Route::post('/logout', function (Request $request) {
    // 1. Cerramos la sesión del usuario en el guard principal
    Auth::guard('web')->logout();

    // 2. Invalidamos la sesión actual para prevenir secuestros de sesión (Session Hijacking)
    $request->session()->invalidate();

    // 3. Regeneramos el token CSRF por seguridad
    $request->session()->regenerateToken();

    // 4. Redirigimos al usuario a la tienda pública
    return redirect('/');
})->name('logout')->middleware('auth');
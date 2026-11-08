<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\Admin\AdminPedidoController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Tienda principal / Catálogo
Route::get('/', function () {
    return view('welcome');
})->name('inicio');

// Flujo de compra del cliente
Route::get('/checkout', [PedidoController::class, 'checkout'])->name('pedidos.checkout');
Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
Route::get('/pedidos/{numeroPedido}/confirmacion', [PedidoController::class, 'confirmacion'])->name('pedidos.confirmacion');
Route::get('/pedidos/{numeroPedido}/boleta-pdf', [PedidoController::class, 'descargarBoleta'])->name('pedidos.boleta.pdf');
Route::get('/pedidos/{numeroPedido}/comprobante', [PedidoController::class, 'verComprobante'])->name('pedidos.comprobante');

// Autenticación de Administrador
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Panel de Administración (Protegido con auth)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.pedidos.index');
    })->name('dashboard');

    Route::get('/pedidos', [AdminPedidoController::class, 'index'])->name('pedidos.index');
    Route::get('/pedidos/{pedido}', [AdminPedidoController::class, 'show'])->name('pedidos.show');
    Route::patch('/pedidos/{pedido}/estado', [AdminPedidoController::class, 'actualizarEstado'])->name('pedidos.estado');
    Route::get('/pedidos/{pedido}/pdf', [AdminPedidoController::class, 'descargarPdf'])->name('pedidos.pdf');
});

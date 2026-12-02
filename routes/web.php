<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\GestaoPedidoVeiculoController;
use App\Http\Controllers\PedidoVeiculoController;
use App\Http\Controllers\VeiculoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [VeiculoController::class, 'index'])->name('veiculos.index');
Route::get('/veiculos', [VeiculoController::class, 'index']);
Route::get('/veiculos/{veiculo}', [VeiculoController::class, 'show'])->name('veiculos.show');
Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])->name('categorias.show');
Route::get('/contactos', [ContactoController::class, 'index'])->name('contactos.index');
Route::post('/contactos', [ContactoController::class, 'store'])->middleware('throttle:5,1')->name('contactos.store');

Route::get('/conta', [AccountController::class, 'show'])->middleware('auth')->name('conta');
Route::middleware('auth')->group(function () {
    Route::get('/veiculos/{veiculo}/pedido', [PedidoVeiculoController::class, 'create'])->name('pedidos.create');
    Route::post('/veiculos/{veiculo}/pedido', [PedidoVeiculoController::class, 'store'])->middleware('throttle:5,1')->name('pedidos.store');
});

Route::middleware(['auth', 'admin'])->prefix('gestao')->name('gestao.')->group(function () {
    Route::redirect('/', '/gestao/veiculos')->name('index');

    Route::get('/veiculos', [VeiculoController::class, 'adminIndex'])->name('veiculos.index');
    Route::get('/veiculos/create', [VeiculoController::class, 'create'])->name('veiculos.create');
    Route::post('/veiculos', [VeiculoController::class, 'store'])->name('veiculos.store');
    Route::get('/veiculos/{veiculo}/edit', [VeiculoController::class, 'edit'])->name('veiculos.edit');
    Route::put('/veiculos/{veiculo}', [VeiculoController::class, 'update'])->name('veiculos.update');
    Route::delete('/veiculos/{veiculo}', [VeiculoController::class, 'destroy'])->name('veiculos.destroy');

    Route::get('/categorias', [CategoriaController::class, 'adminIndex'])->name('categorias.index');
    Route::get('/categorias/create', [CategoriaController::class, 'create'])->name('categorias.create');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
    Route::get('/categorias/{categoria}/edit', [CategoriaController::class, 'edit'])->name('categorias.edit');
    Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])->name('categorias.update');
    Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');

    Route::get('/contactos', [ContactoController::class, 'adminIndex'])->name('contactos.index');
    Route::get('/pedidos', [GestaoPedidoVeiculoController::class, 'index'])->name('pedidos.index');
    Route::patch('/pedidos/{pedido}', [GestaoPedidoVeiculoController::class, 'update'])->name('pedidos.update');
});

require __DIR__.'/auth.php';

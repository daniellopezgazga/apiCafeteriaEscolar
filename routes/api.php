<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PromocionController;
use Illuminate\Support\Facades\Route;

Route::apiResource('/promocion', PromocionController::class);
Route::apiResource('/cliente', ClienteController::class);
Route::apiResource('/producto', ProductoController::class);
Route::apiResource('/pedido', PedidoController::class);
Route::post('pedido/{pedido}/entrega', [PedidoController::class, 'entrega']);

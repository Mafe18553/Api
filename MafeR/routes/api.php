<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoriaController;
use App\Http\Controllers\Api\V1\ClienteController;
use App\Http\Controllers\Api\V1\ClimaController;
use App\Http\Controllers\Api\V1\IntegracionController;
use App\Http\Controllers\Api\V1\PedidoController;
use App\Http\Controllers\Api\V1\ProductoController;
use App\Http\Controllers\Api\V1\ReporteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas de la API
|--------------------------------------------------------------------------
| Las mismas rutas se publican en dos prefijos:
|   /api/...      -> los endpoints tal como los pide la guía del taller.
|   /api/v1/...   -> versión explícita (reto de nivel avanzado).
| Todas llevan límite de peticiones (throttle:60,1).
*/
$endpoints = function () {
    Route::get('/estado', fn () => response()->json(['ok' => true, 'fecha' => now()->toISOString()]));
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    // Consumo de APIs externas (selectores de dirección y TRM). El clima está más abajo, bajo token.
    Route::get('/departamentos', [IntegracionController::class, 'departamentos']);
    Route::get('/departamentos/{departamento}/ciudades', [IntegracionController::class, 'ciudades'])->whereNumber('departamento');
    Route::get('/trm', [IntegracionController::class, 'trm']);

    // Todo lo demás exige token de Sanctum.
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::apiResource('categorias', CategoriaController::class);
        Route::apiResource('productos', ProductoController::class);
        Route::apiResource('clientes', ClienteController::class);
        Route::get('/reportes/inventario', [ReporteController::class, 'inventario']);
        Route::get('/clima', ClimaController::class);   // API externa Open-Meteo + recomendación de productos
        Route::get('/pedidos', [PedidoController::class, 'index']);
        Route::post('/pedidos', [PedidoController::class, 'store']);
        Route::get('/pedidos/{pedido}', [PedidoController::class, 'show'])->whereNumber('pedido');
        Route::patch('/pedidos/{pedido}/estado', [PedidoController::class, 'actualizarEstado'])->whereNumber('pedido');
    });
};

Route::middleware('throttle:60,1')->group($endpoints);
Route::prefix('v1')->name('v1.')->middleware('throttle:60,1')->group($endpoints);

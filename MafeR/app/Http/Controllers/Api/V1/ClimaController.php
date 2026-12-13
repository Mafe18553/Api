<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use App\Services\ClimaService;
use Illuminate\Http\Request;

class ClimaController extends Controller
{
    /** GET /api/clima?ciudad=Bogotá → clima actual + productos recomendados para ese clima. */
    public function __invoke(Request $request, ClimaService $clima)
    {
        $datos = $request->validate(['ciudad' => ['required', 'string', 'max:80']]);

        $resultado = $clima->porCiudad($datos['ciudad']);
        if ($resultado === null) return response()->json(['mensaje' => 'El servicio del clima no está disponible. Intenta más tarde.'], 503);
        if ($resultado === []) return response()->json(['mensaje' => 'No encontramos esa ciudad en Colombia.'], 404);

        $recomendados = Producto::query()->with('categoria')
            ->where('activo', true)->where('stock', '>', 0)
            ->whereHas('categoria', fn ($q) => $q->where('activa', true)->where('clima_ideal', $resultado['condicion']))
            ->orderBy('nombre')->limit(6)->get();

        return response()->json(['data' => $resultado + [
            'recomendados' => ProductoResource::collection($recomendados)->resolve(),
        ]]);
    }
}

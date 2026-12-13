<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    /** Resumen del inventario: totales, valor en COP, productos con poco stock y unidades por categoría. */
    public function inventario(Request $request)
    {
        $umbral = max(0, (int) $request->input('umbral', 10));
        $activos = Producto::query()->where('activo', true);

        return response()->json(['data' => [
            'productos_activos' => (clone $activos)->count(),
            'unidades_en_stock' => (int) (clone $activos)->sum('stock'),
            'valor_inventario_cop' => (float) (clone $activos)->selectRaw('COALESCE(SUM(precio_cop * stock), 0) as total')->value('total'),
            'umbral_bajo_stock' => $umbral,
            'bajo_stock' => (clone $activos)->where('stock', '<=', $umbral)->orderBy('stock')
                ->get(['id', 'nombre', 'sku', 'talla', 'color', 'stock']),
            'por_categoria' => Categoria::query()->withCount('productos')->withSum('productos as unidades', 'stock')
                ->orderBy('nombre')->get()->map(fn ($c) => [
                    'categoria' => $c->nombre, 'productos' => $c->productos_count, 'unidades' => (int) ($c->unidades ?? 0),
                ]),
        ]]);
    }
}

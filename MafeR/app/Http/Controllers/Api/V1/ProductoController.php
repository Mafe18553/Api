<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Producto::query()->with('categoria');
        if (!$request->user()->esAdministrador()) $consulta->where('activo', true);
        if ($request->filled('buscar')) {
            $buscar = trim($request->string('buscar')->toString());
            $consulta->where(fn ($q) => $q->where('nombre', 'like', "%{$buscar}%")->orWhere('sku', 'like', "%{$buscar}%"));
        }
        if ($request->filled('categoria_id')) $consulta->where('categoria_id', $request->integer('categoria_id'));
        if ($request->filled('talla')) $consulta->where('talla', $request->string('talla')->toString());
        if ($request->filled('color')) $consulta->where('color', 'like', '%'.$request->string('color')->toString().'%');
        if ($request->filled('precio_max')) $consulta->where('precio_cop', '<=', $request->input('precio_max'));
        return ProductoResource::collection($consulta->orderBy('nombre')->paginate(10)->withQueryString());
    }

    public function store(StoreProductoRequest $request)
    {
        $producto = Producto::create($request->validated());
        return (new ProductoResource($producto->load('categoria')))->response()->setStatusCode(201);
    }

    public function show(Producto $producto) { return new ProductoResource($producto->load('categoria')); }

    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $producto->update($request->validated());
        return new ProductoResource($producto->refresh()->load('categoria'));
    }

    public function destroy(Producto $producto)
    {
        if ($producto->detallesPedido()->exists()) {
            return response()->json(['mensaje' => 'No se puede eliminar: el producto ya aparece en pedidos. Desactívalo en su lugar.'], 409);
        }
        $producto->delete();
        return response()->noContent();
    }
}

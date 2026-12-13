<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Http\Resources\CategoriaResource;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Categoria::query()->withCount('productos');
        if ($request->filled('clima_ideal')) $consulta->where('clima_ideal', $request->string('clima_ideal')->toString());
        if ($request->filled('buscar')) $consulta->where('nombre', 'like', '%'.trim($request->string('buscar')->toString()).'%');
        return CategoriaResource::collection($consulta->orderBy('nombre')->paginate(10)->withQueryString());
    }

    public function store(StoreCategoriaRequest $request)
    {
        $categoria = Categoria::create($request->validated());
        return (new CategoriaResource($categoria))->response()->setStatusCode(201);
    }

    public function show(Categoria $categoria) { return new CategoriaResource($categoria->loadCount('productos')); }

    public function update(UpdateCategoriaRequest $request, Categoria $categoria)
    {
        $categoria->update($request->validated());
        return new CategoriaResource($categoria->refresh()->loadCount('productos'));
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->productos()->exists()) {
            return response()->json(['mensaje' => 'No se puede eliminar: la categoría tiene productos. Desactívala en su lugar.'], 409);
        }
        $categoria->delete();
        return response()->noContent();
    }
}

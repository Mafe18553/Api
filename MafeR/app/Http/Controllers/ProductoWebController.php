<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Services\TrmService;
use Illuminate\Http\Request;

class ProductoWebController extends Controller
{
    public function index(Request $request, TrmService $trm)
    {
        $query = Producto::query()->with('categoria')->orderBy('nombre');
        if ($request->filled('buscar')) $query->where(fn ($q) => $q->where('nombre', 'like', '%'.$request->buscar.'%')->orWhere('sku', 'like', '%'.$request->buscar.'%'));
        return view('productos.index', ['productos' => $query->paginate(12)->withQueryString(), 'trm' => $trm->actual()]);
    }
    public function create() { return view('productos.form', ['producto' => new Producto(), 'categorias' => Categoria::orderBy('nombre')->get()]); }
    public function store(Request $request)
    {
        $data = $request->validate(['nombre' => 'required|string|max:120', 'sku' => 'required|string|max:40|unique:productos,sku', 'descripcion' => 'nullable|string|max:2000', 'categoria_id' => 'nullable|exists:categorias,id', 'talla' => 'nullable|string|max:10', 'color' => 'nullable|string|max:30', 'precio_cop' => 'required|numeric|min:0.01', 'stock' => 'required|integer|min:0']);
        $data['activo'] = $request->boolean('activo'); Producto::create($data);
        return redirect()->route('productos.index')->with('success', 'Producto creado correctamente.');
    }
    public function edit(Producto $producto) { return view('productos.form', ['producto' => $producto, 'categorias' => Categoria::orderBy('nombre')->get()]); }
    public function update(Request $request, Producto $producto)
    {
        $data = $request->validate(['nombre' => 'required|string|max:120', 'sku' => 'required|string|max:40|unique:productos,sku,'.$producto->id, 'descripcion' => 'nullable|string|max:2000', 'categoria_id' => 'nullable|exists:categorias,id', 'talla' => 'nullable|string|max:10', 'color' => 'nullable|string|max:30', 'precio_cop' => 'required|numeric|min:0.01', 'stock' => 'required|integer|min:0']);
        $data['activo'] = $request->boolean('activo'); $producto->update($data);
        return redirect()->route('productos.index')->with('success', 'Producto actualizado.');
    }
    public function destroy(Producto $producto)
    {
        if ($producto->detallesPedido()->exists()) return back()->with('error', 'Este producto ya está en pedidos; puedes desactivarlo, pero no eliminarlo.');
        $producto->delete(); return back()->with('success', 'Producto eliminado.');
    }
}

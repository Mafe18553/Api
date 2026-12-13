<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePedidoEstadoRequest;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;
use App\Services\PedidoService;
use Illuminate\Http\Request;

class PedidoWebController extends Controller
{
    private function pedidosVisibles(Request $request)
    {
        $query = Pedido::with(['cliente', 'vendedor'])->latest();
        if (!$request->user()->esAdministrador()) $query->where('user_id', $request->user()->id);
        return $query;
    }
    public function index(Request $request) { return view('pedidos.index', ['pedidos' => $this->pedidosVisibles($request)->paginate(12)]); }
    public function create() { return view('pedidos.create', ['clientes' => Cliente::orderBy('nombre')->get(), 'productos' => Producto::where('activo', true)->where('stock', '>', 0)->orderBy('nombre')->get()]); }
    public function store(Request $request, PedidoService $servicio)
    {
        $data = $request->validate(['cliente_id' => 'required|exists:clientes,id', 'items' => 'required|array|min:1', 'items.*.producto_id' => 'required|distinct|exists:productos,id', 'items.*.cantidad' => 'required|integer|min:1']);
        $pedido = $servicio->crear($request->user(), (int) $data['cliente_id'], $data['items']);
        return redirect()->route('pedidos.show', $pedido)->with('success', 'Pedido registrado y stock actualizado.');
    }
    public function show(Request $request, Pedido $pedido)
    {
        if (!$request->user()->esAdministrador() && $pedido->user_id !== $request->user()->id) abort(404);
        $pedido->load(['cliente', 'vendedor', 'detalles.producto']); return view('pedidos.show', compact('pedido'));
    }
    public function estado(UpdatePedidoEstadoRequest $request, Pedido $pedido, PedidoService $servicio)
    {
        if (!$request->user()->esAdministrador() && $pedido->user_id !== $request->user()->id) abort(404);
        $servicio->cambiarEstado($pedido, $request->validated('estado')); return back()->with('success', 'Estado del pedido actualizado.');
    }
}

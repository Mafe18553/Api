<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePedidoRequest;
use App\Http\Requests\UpdatePedidoEstadoRequest;
use App\Http\Resources\PedidoResource;
use App\Models\Pedido;
use App\Services\PedidoService;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    private function consultaDelUsuario(Request $request)
    {
        $query = Pedido::with(['cliente', 'vendedor', 'detalles.producto'])->latest();
        if (!$request->user()->esAdministrador()) $query->where('user_id', $request->user()->id);
        return $query;
    }

    public function index(Request $request)
    {
        $pedidos = $this->consultaDelUsuario($request)->paginate(10);
        return PedidoResource::collection($pedidos);
    }

    public function store(StorePedidoRequest $request, PedidoService $servicio)
    {
        $pedido = $servicio->crear($request->user(), (int) $request->validated('cliente_id'), $request->validated('items'));
        return (new PedidoResource($pedido))->response()->setStatusCode(201);
    }

    public function show(Request $request, int $pedido)
    {
        $registro = $this->consultaDelUsuario($request)->findOrFail($pedido);
        return new PedidoResource($registro);
    }

    public function actualizarEstado(UpdatePedidoEstadoRequest $request, int $pedido, PedidoService $servicio)
    {
        $consulta = Pedido::query();
        if (!$request->user()->esAdministrador()) $consulta->where('user_id', $request->user()->id);
        $registro = $consulta->findOrFail($pedido);
        return new PedidoResource($servicio->cambiarEstado($registro, $request->validated('estado')));
    }
}

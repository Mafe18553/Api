<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Http\Resources\ClienteResource;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function index() { return ClienteResource::collection(Cliente::orderBy('nombre')->paginate(10)); }
    public function store(StoreClienteRequest $request) { return (new ClienteResource(Cliente::create($request->validated())))->response()->setStatusCode(201); }
    public function show(Cliente $cliente) { return new ClienteResource($cliente); }
    public function update(UpdateClienteRequest $request, Cliente $cliente) { $cliente->update($request->validated()); return new ClienteResource($cliente->refresh()); }
    public function destroy(Cliente $cliente)
    {
        if ($cliente->pedidos()->exists()) return response()->json(['mensaje' => 'No se puede eliminar un cliente que tiene pedidos asociados.'], 409);
        $cliente->delete(); return response()->noContent();
    }
}

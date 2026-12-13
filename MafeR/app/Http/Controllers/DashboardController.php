<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $pedidos = Pedido::query();
        if (!$request->user()->esAdministrador()) $pedidos->where('user_id', $request->user()->id);
        return view('dashboard', [
            'productos' => Producto::count(),
            'clientes' => Cliente::count(),
            'pedidos' => (clone $pedidos)->count(),
            'pendientes' => (clone $pedidos)->where('estado', 'pendiente')->count(),
            'ultimosPedidos' => (clone $pedidos)->with('cliente')->latest()->take(6)->get(),
        ]);
    }
}

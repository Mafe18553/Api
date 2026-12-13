<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Services\ColombiaService;
use Illuminate\Http\Request;

class ClienteWebController extends Controller
{
    public function index() { return view('clientes.index', ['clientes' => Cliente::orderBy('nombre')->paginate(12)]); }
    public function create(ColombiaService $colombia) { return view('clientes.form', ['departamentos' => $colombia->departamentos() ?? []]); }
    public function store(Request $request)
    {
        $data = $request->validate(['nombre' => 'required|string|max:120', 'nit_o_cedula' => 'required|string|max:30|unique:clientes,nit_o_cedula', 'telefono' => 'required|string|max:30', 'departamento' => 'required|string|max:100', 'ciudad' => 'required|string|max:100', 'direccion' => 'required|string|max:180']);
        Cliente::create($data); return redirect()->route('clientes.index')->with('success', 'Cliente registrado correctamente.');
    }
}

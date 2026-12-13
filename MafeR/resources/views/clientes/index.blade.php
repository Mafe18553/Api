@extends('layouts.app')
@section('title', 'Clientes')
@section('heading', 'Clientes')
@section('content')
<div class="toolbar"><div><p class="muted">Directorio de tiendas y comercios registrados.</p></div><a href="{{ route('clientes.create') }}" class="btn primary">＋ Registrar cliente</a></div>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>Cliente</th><th>NIT / Cédula</th><th>Teléfono</th><th>Ubicación</th><th>Dirección</th></tr></thead><tbody>
@forelse($clientes as $cliente)<tr><td><b>{{ $cliente->nombre }}</b></td><td class="mono">{{ $cliente->nit_o_cedula }}</td><td>{{ $cliente->telefono }}</td><td>{{ $cliente->ciudad }}, {{ $cliente->departamento }}</td><td>{{ $cliente->direccion }}</td></tr>@empty<tr><td colspan="5"><div class="empty-state">Aún no hay clientes registrados.</div></td></tr>@endforelse</tbody></table></div><div class="pagination-wrap">{{ $clientes->links() }}</div></section>
@endsection

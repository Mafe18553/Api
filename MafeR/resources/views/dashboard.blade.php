@extends('layouts.app')
@section('title', 'Resumen')
@section('heading', 'Resumen general')
@section('content')
<div class="welcome-row"><div><h2>Hola, {{ auth()->user()->name }}.</h2><p class="muted">Este es el estado actual de la operación.</p></div><a class="btn primary" href="{{ route('pedidos.create') }}">＋ Crear pedido</a></div>
<div class="stats-grid">
    <article class="stat-card"><span class="stat-icon gold">▦</span><div><small>Productos</small><strong>{{ number_format($productos) }}</strong><em>En el catálogo</em></div></article>
    <article class="stat-card"><span class="stat-icon blue">♙</span><div><small>Clientes</small><strong>{{ number_format($clientes) }}</strong><em>Registrados</em></div></article>
    <article class="stat-card"><span class="stat-icon violet">▤</span><div><small>Pedidos</small><strong>{{ number_format($pedidos) }}</strong><em>En el sistema</em></div></article>
    <article class="stat-card"><span class="stat-icon orange">◷</span><div><small>Pendientes</small><strong>{{ number_format($pendientes) }}</strong><em>Por gestionar</em></div></article>
</div>
<section class="panel"><div class="panel-heading"><div><h3>Pedidos recientes</h3><p class="muted">Actividad más reciente registrada.</p></div><a class="text-link" href="{{ route('pedidos.index') }}">Ver todos →</a></div>
@if($ultimosPedidos->isEmpty())<div class="empty-state">Todavía no hay pedidos registrados. Crea el primero para comenzar.</div>@else
<div class="table-wrap"><table><thead><tr><th>Pedido</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Estado</th><th></th></tr></thead><tbody>@foreach($ultimosPedidos as $pedido)<tr><td class="mono">#{{ str_pad($pedido->id, 5, '0', STR_PAD_LEFT) }}</td><td>{{ $pedido->cliente->nombre }}</td><td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td><td class="money">${{ number_format($pedido->total_cop, 0, ',', '.') }}</td><td><span class="status {{ $pedido->estado }}">{{ ucfirst($pedido->estado) }}</span></td><td><a class="icon-link" href="{{ route('pedidos.show', $pedido) }}">Ver →</a></td></tr>@endforeach</tbody></table></div>@endif
</section>
@endsection

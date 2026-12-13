@extends('layouts.app')
@section('title', 'Pedidos')
@section('heading', 'Pedidos')
@section('content')
<div class="toolbar"><p class="muted">Seguimiento de pedidos y estados de despacho.</p><a href="{{ route('pedidos.create') }}" class="btn primary">＋ Crear pedido</a></div>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>Pedido</th><th>Cliente</th><th>Vendedor</th><th>Fecha</th><th>Total</th><th>Estado</th><th></th></tr></thead><tbody>
@forelse($pedidos as $pedido)<tr><td class="mono">#{{ str_pad($pedido->id, 5, '0', STR_PAD_LEFT) }}</td><td><b>{{ $pedido->cliente->nombre }}</b></td><td>{{ $pedido->vendedor->name }}</td><td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td><td class="money">${{ number_format($pedido->total_cop, 0, ',', '.') }}</td><td><span class="status {{ $pedido->estado }}">{{ ucfirst($pedido->estado) }}</span></td><td><a class="icon-link" href="{{ route('pedidos.show', $pedido) }}">Detalle →</a></td></tr>@empty<tr><td colspan="7"><div class="empty-state">No hay pedidos registrados.</div></td></tr>@endforelse</tbody></table></div><div class="pagination-wrap">{{ $pedidos->links() }}</div></section>
@endsection

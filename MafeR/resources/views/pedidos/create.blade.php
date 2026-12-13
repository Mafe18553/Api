@extends('layouts.app')
@section('title', 'Crear pedido')
@section('heading', 'Crear pedido')
@section('content')
@if($clientes->isEmpty() || $productos->isEmpty())<div class="alert error">Para crear un pedido necesitas al menos un cliente y un producto activo con stock. Registra esos datos primero.</div>@endif
<div class="form-panel panel"><form method="POST" action="{{ route('pedidos.store') }}" id="order-form">@csrf
<label>Cliente<select name="cliente_id" required><option value="">Selecciona un cliente</option>@foreach($clientes as $cliente)<option value="{{ $cliente->id }}" @selected(old('cliente_id') == $cliente->id)>{{ $cliente->nombre }} · {{ $cliente->ciudad }}</option>@endforeach</select></label>
<div class="panel-heading inner-heading"><div><h3>Productos del pedido</h3><p class="muted">Indica la cantidad de cada producto. El stock se descuenta al guardar.</p></div></div>
<div class="order-products">@foreach($productos as $producto)<label class="order-product"><span class="product-check"><input type="checkbox" class="product-toggle" data-target="qty-{{ $producto->id }}"></span><span class="product-info"><b>{{ $producto->nombre }}</b><small>{{ $producto->sku }} · Stock: {{ $producto->stock }}</small></span><span class="product-price">${{ number_format($producto->precio_cop, 0, ',', '.') }}</span><input class="quantity" id="qty-{{ $producto->id }}" type="number" name="items[{{ $producto->id }}][cantidad]" value="1" min="1" max="{{ $producto->stock }}" disabled><input type="hidden" name="items[{{ $producto->id }}][producto_id]" value="{{ $producto->id }}" disabled></label>@endforeach</div>
<div class="form-actions"><a class="btn secondary" href="{{ route('pedidos.index') }}">Cancelar</a><button class="btn primary" type="submit" @disabled($clientes->isEmpty() || $productos->isEmpty())>Registrar pedido</button></div></form></div>
@endsection

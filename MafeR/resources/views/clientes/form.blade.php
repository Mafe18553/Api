@extends('layouts.app')
@section('title', 'Registrar cliente')
@section('heading', 'Registrar cliente')
@section('content')
<div class="form-panel panel"><p class="muted">Completa los datos del comercio. Los departamentos y municipios se consultan desde API Colombia.</p>
<form method="POST" action="{{ route('clientes.store') }}">@csrf
<div class="form-grid"><label>Nombre del cliente<input name="nombre" value="{{ old('nombre') }}" required></label><label>NIT o cédula<input name="nit_o_cedula" value="{{ old('nit_o_cedula') }}" required></label><label>Teléfono<input name="telefono" value="{{ old('telefono') }}" required></label>
<label>Departamento
@if(is_array($departamentos) && count($departamentos))<select name="departamento" id="departamento" required><option value="">Selecciona un departamento</option>@foreach($departamentos as $dep)<option value="{{ $dep['name'] ?? $dep['nombre'] ?? '' }}" data-id="{{ $dep['id'] ?? '' }}" @selected(old('departamento') === ($dep['name'] ?? $dep['nombre'] ?? ''))>{{ $dep['name'] ?? $dep['nombre'] ?? 'Departamento' }}</option>@endforeach</select><small id="geo-message" class="subline">Selecciona el departamento para cargar sus ciudades.</small>
@else<input name="departamento" value="{{ old('departamento') }}" placeholder="Ej. Cundinamarca" required><small class="subline">Servicio externo no disponible; puedes escribirlo manualmente.</small>@endif</label>
<label>Ciudad @if(is_array($departamentos) && count($departamentos))<select name="ciudad" id="ciudad" required><option value="">Primero selecciona un departamento</option></select>@else<input name="ciudad" value="{{ old('ciudad') }}" placeholder="Ej. Soacha" required>@endif</label>
<label class="span-2">Dirección<input name="direccion" value="{{ old('direccion') }}" placeholder="Calle, carrera, número y complemento" required></label></div>
<div class="form-actions"><a class="btn secondary" href="{{ route('clientes.index') }}">Cancelar</a><button class="btn primary">Guardar cliente</button></div></form></div>
@endsection

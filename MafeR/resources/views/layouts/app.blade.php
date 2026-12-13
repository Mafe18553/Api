<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') · MafeR Ropa Deportiva</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script defer src="{{ asset('js/app.js') }}"></script>
</head>
<body>
@if(auth()->check())
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">M</span><span>Mafe<b>R</b></span></a>
        <div class="side-caption">GESTIÓN</div>
        <nav class="nav-menu">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">◫ <span>Resumen</span></a>
            <a href="{{ route('productos.index') }}" class="{{ request()->routeIs('productos.*') ? 'active' : '' }}">▦ <span>Productos</span></a>
            <a href="{{ route('clientes.index') }}" class="{{ request()->routeIs('clientes.*') ? 'active' : '' }}">♙ <span>Clientes</span></a>
            <a href="{{ route('pedidos.index') }}" class="{{ request()->routeIs('pedidos.*') ? 'active' : '' }}">▤ <span>Pedidos</span></a>
        </nav>
        <div class="side-caption">HERRAMIENTAS</div>
        <nav class="nav-menu"><a href="{{ route('integraciones.index') }}" class="{{ request()->routeIs('integraciones.*') ? 'active' : '' }}">↗ <span>Integraciones API</span></a></nav>
        <div class="sidebar-bottom"><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><div class="user-meta"><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->role === 'admin' ? 'Administrador' : 'Vendedor' }}</small></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout" title="Cerrar sesión">⇥</button></form></div>
    </aside>
    <main class="main-content">
        <header class="topbar"><div><span class="eyebrow">MAFER ROPA DEPORTIVA</span><h1>@yield('heading', 'Panel de gestión')</h1></div><div class="topbar-date">{{ now()->translatedFormat('l, d F Y') }}</div></header>
        @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert error">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="alert error"><b>Revisa los datos:</b><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
        <footer class="footer">MafeR Ropa Deportiva · Sistema de pedidos e inventario · ADSO</footer>
    </main>
</div>
@else
    @yield('guest')
@endif
</body>
</html>

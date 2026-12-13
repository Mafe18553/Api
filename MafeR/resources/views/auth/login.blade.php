@extends('layouts.app')
@section('title', 'Iniciar sesión')
@section('guest')
<div class="login-page"><div class="login-decoration"><div class="login-orbit orbit-one"></div><div class="login-orbit orbit-two"></div><div class="login-brand"><span class="brand-mark large">M</span><h1>MafeR<br><b>Ropa Deportiva</b></h1><p>Ropa deportiva con inventario claro y pedidos en orden.</p></div><div class="login-footer">Plataforma de gestión comercial · ADSO</div></div>
<div class="login-panel"><div class="login-card"><span class="eyebrow">BIENVENIDO DE NUEVO</span><h2>Iniciar sesión</h2><p class="muted">Ingresa tus credenciales para acceder al panel.</p>
<form method="POST" action="{{ route('login.store') }}" class="form-stack">@csrf
<label>Correo electrónico<input type="email" name="email" value="{{ old('email') }}" placeholder="nombre@empresa.com" required autofocus></label>
<label>Contraseña<input type="password" name="password" placeholder="Tu contraseña" required></label>
<label class="check-line"><input type="checkbox" name="remember" value="1"> Recordarme</label>
@if($errors->any())<div class="field-error">{{ $errors->first() }}</div>@endif
<button class="btn primary full" type="submit">Entrar al sistema <span>→</span></button></form>
<div class="demo-login"><b>Acceso de demostración</b><br>admin@mafer.local<br>Contraseña: MafeR123!</div></div></div></div>
@endsection

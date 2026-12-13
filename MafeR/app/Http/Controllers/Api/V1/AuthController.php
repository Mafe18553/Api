<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $datos = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $user = User::where('email', $datos['email'])->first();

        if (!$user || !$user->activo || !Hash::check($datos['password'], $user->password)) {
            return response()->json(['mensaje' => 'Credenciales inválidas.'], 401);
        }

        $token = $user->createToken('app-vendedores')->plainTextToken;
        return response()->json(['mensaje' => 'Inicio de sesión correcto.', 'token' => $token, 'tipo' => 'Bearer', 'usuario' => ['id' => $user->id, 'nombre' => $user->name, 'email' => $user->email, 'rol' => $user->role]], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['mensaje' => 'Sesión de API cerrada.']);
    }
}

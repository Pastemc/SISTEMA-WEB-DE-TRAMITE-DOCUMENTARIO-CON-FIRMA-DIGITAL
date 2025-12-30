<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        // Buscar usuario por email
        $user = AdminUser::where('email', $request->email)->first();

        // Verificar si el usuario existe
        if (!$user) {
            return response()->json([
                'success' => false,
                'error_type' => 'email',
                'message' => 'Correo electrónico incorrecto'
            ], 401);
        }

        // Verificar si el usuario está activo
        if ($user->status !== 'active') {
            return response()->json([
                'success' => false,
                'error_type' => 'account',
                'message' => 'Cuenta desactivada. Contacte al administrador'
            ], 401);
        }

        // Verificar contraseña
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'error_type' => 'password',
                'message' => 'Contraseña incorrecta'
            ], 401);
        }

        // Login exitoso
        return response()->json([
            'success' => true,
            'message' => 'Login exitoso',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'role_text' => $user->role_text
            ]
        ]);
    }

    public function verify(Request $request)
    {
        $userId = $request->input('user_id');
        
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'ID de usuario requerido'
            ], 400);
        }

        $user = AdminUser::where('id', $userId)
                         ->where('status', 'active')
                         ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no válido o inactivo'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'role_text' => $user->role_text
            ]
        ]);
    }
}
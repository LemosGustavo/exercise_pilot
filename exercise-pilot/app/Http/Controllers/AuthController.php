<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller {

    public function login(Request $request): JsonResponse {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'success' => false,
                'error'   => 'INVALID_CREDENTIALS',
                'message' => 'El correo electrónico o la contraseña son incorrectos.'
            ], 401);
        }

        $user = User::find(Auth::id());

        if ($user->status !== 'activo') {
            return response()->json([
                'success' => false,
                'error'   => 'USER_INACTIVE',
                'message' => 'Su cuenta se encuentra inactiva. Contacte al administrador.'
            ], 403);
        }

        $token = $user->createToken('cms-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Autenticación exitosa.',
            'data'    => [
                'token' => $token,
                'user'  => [
                    'id'     => $user->id,
                    'name'   => $user->name,
                    'email'  => $user->email,
                    'role'   => $user->role,
                    'status' => $user->status,
                ]
            ]
        ], 200);
    }

    public function logout(Request $request): JsonResponse {
        $user = $request->user();

        if ($user) {
            $user->tokens()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Sesión cerrada con éxito. Todos los tokens han sido revocados.'
        ], 200);
    }
}

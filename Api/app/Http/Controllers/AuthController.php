<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:4|max:100',
        ]);
        User::create($validate);
        if (! Auth::attempt($validate)) {
            return response()->json('Erro ao Autenticar', 500);
        }

        return response()->json([
            'message' => 'Usuário Criado com Sucesso!',
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validate = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|',
        ]);
        if (! Auth::attempt($validate)) {
            return response()->json([
                'error' => 'Credenciais Incorretas!',
            ], 422);
        }
        $request->session()->regenerate();

        return response()->json([
            'message' => 'Logado Com Sucesso!',
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Domain\Services\AuthService;
use App\Domain\Exceptions\InvalidCredentialsException;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private AuthService $authService;


    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        try {
            $user = $this->authService->login(
                $request->input('email'),
                $request->input('password')
            );

            Auth::loginUsingId($user->id());

            $request->session()->regenerate();

            return response()->json([
                'message' => 'Login realizado com sucesso',
                'user' => [
                    'id' => $user->id(),
                    'name' => $user->name()->value(),
                    'email' => $user->email()->value(),
                ],
            ]);
        } catch (InvalidCredentialsException $e) {
            return response()->json(['error' => $e->getMessage()], 401);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Logout realizado com sucesso']);
    }
}

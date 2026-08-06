<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController
{
    public function login(Request $request)
    {
        if ($request->isMethod('get')) {
            return response()->json([
                'success' => false,
                'message' => 'Gunakan metode POST untuk login. Kirim email atau username dan password dalam body JSON.',
                'usage' => [
                    'method' => 'POST',
                    'url' => '/api/login',
                    'headers' => ['Accept' => 'application/json', 'Content-Type' => 'application/json'],
                    'body' => ['email' => 'user@example.com', 'username' => 'user_1', 'password' => 'secret', 'device_name' => 'opsional'],
                ],
            ]);
        }

        $validated = $request->validate([
            'email' => 'nullable|string|max:255',
            'username' => 'nullable|string|max:255',
            'password' => 'required',
            'device_name' => 'nullable|string|max:255',
        ]);

        $identifier = $validated['email'] ?? $validated['username'];

        if (! $identifier) {
            throw ValidationException::withMessages([
                'login' => ['Email atau username wajib diisi.'],
            ]);
        }

        $user = User::where('username', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'login' => ['Email, username, atau password salah.'],
            ]);
        }

        $token = $user->createToken($validated['device_name'] ?? 'api-token');

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
                'token' => $token->plainTextToken,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }

    public function user(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'user' => $request->user(),
            ],
        ]);
    }
}

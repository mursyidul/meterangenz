<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'                  => 'required|string|max:100',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // login langsung setelah register
        $token = auth()->login($user);

        return $this->respondWithToken($token);
    }

    public function login(Request $request)
    {
        $creds = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            // return response()->json(['message' => 'Email tidak ditemukan'], 404);
            return $this->sendError('Email tidak ditemukan');
        }

        // cek status user
        if ($user->status !== 'aktif') {
            // return response()->json(['message' => 'Akun tidak aktif, hubungi admin'], 403);
            return $this->sendError('Akun tidak aktif, hubungi admin');
        }

        if (! $token = auth()->attempt($creds)) {
            return $this->sendError('Email atau password salah');
        }

        return $this->sendResponseWithToken($token, auth()->user(), 'Login berhasil');
    }

    public function me()
    {
        return response()->json(auth()->user());
    }

    public function logout()
    {
        auth()->logout(); // blacklist token saat ini (jika diaktifkan)
        return response()->json(['message' => 'Logout berhasil']);
    }

    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    protected function respondWithToken(string $token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth()->factory()->getTTL() * 6000, // detik
        ]);
    }
}

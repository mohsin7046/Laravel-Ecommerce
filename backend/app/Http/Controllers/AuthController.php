<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);

        return response()->json(['message' => 'User registered successfully', 'user' => $user]);
    }

    
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // 🔒 Create token and store in HttpOnly cookie
        $token = $user->createToken('auth_token')->plainTextToken;

        $cookie = cookie(
            'auth_token',
            $token,
            60 * 24, // 1 day expiry
            '/',     // path
            null,    // domain (auto)
            false,   // secure (true if using HTTPS)
            true     // httpOnly ✅
        );

        return response()
            ->json(['message' => 'Login successful', 'user' => $user])
            ->withCookie($cookie);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        // remove cookie
        $cookie = Cookie::forget('auth_token');

        return response()
            ->json(['message' => 'Logged out successfully'])
            ->withCookie($cookie);
    }
}

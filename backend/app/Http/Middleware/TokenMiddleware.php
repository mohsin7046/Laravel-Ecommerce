<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

class TokenMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = null;
        $authorizationHeader = $request->header('Authorization');
        if ($authorizationHeader && str_starts_with($authorizationHeader, 'Bearer ')) {
            $token = substr($authorizationHeader, 7);
        }
        if (! $token) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        $accessToken = PersonalAccessToken::findToken($token);
        if (! $accessToken || ! $accessToken->tokenable) {
            return response()->json(['message' => 'Invalid or expired token'], 401);
        }
        auth()->setUser($accessToken->tokenable);
        return $next($request);
    }
}






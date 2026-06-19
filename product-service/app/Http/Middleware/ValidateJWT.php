<?php

namespace App\Http\Middleware;

use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;
use Illuminate\Http\Request;

class ValidateJWT
{
    public function handle(Request $request, Closure $next)
    {
        $authHeader = $request->header('Authorization');

        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            return response()->json(['error' => 'Unauthorized: No token provided'], 401);
        }

        $token = substr($authHeader, 7);

        try {
            // Decode menggunakan shared JWT_SECRET — tidak perlu call ke User Service
            $decoded = JWT::decode($token, new Key(env('JWT_SECRET'), 'HS256'));

            // Inject payload ke request agar bisa diakses controller jika perlu
            $request->merge(['auth_user' => (array) $decoded]);
        } catch (Exception $e) {
            return response()->json(['error' => 'Unauthorized: ' . $e->getMessage()], 401);
        }

        return $next($request);
    }
}

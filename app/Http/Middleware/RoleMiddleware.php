<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        Log::info('RoleMiddleware check', [
            'user_id' => $user ? $user->id : null,
            'user_role' => $user ? $user->role : null,
            'required_role' => $role,
            'url' => $request->url()
        ]);

        if (!$user || $user->role !== $role){
            Log::warning('RoleMiddleware: Access denied', [
                'user_id' => $user ? $user->id : null,
                'user_role' => $user ? $user->role : null,
                'required_role' => $role
            ]);
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return $next($request);
    }
}

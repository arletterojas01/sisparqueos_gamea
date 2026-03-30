<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckActiveUser
{
    /**
     * Verificar que el usuario autenticado esté activo
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && !Auth::user()->estado) {
            Auth::logout();
            
            return redirect()->route('login')->withErrors([
                'email' => 'Tu cuenta está desactivada. Contacta al administrador.',
            ]);
        }

        return $next($request);
    }
}
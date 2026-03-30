<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Verificar que el usuario tenga el rol permitido
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Verificar si el usuario tiene rol asignado
        if (!$user->rol) {
            abort(403, 'Usuario sin rol asignado. Contacta al administrador.');
        }

        // Verificar si el rol del usuario está en los roles permitidos
        if (!in_array($user->rol->nombre, $roles)) {
            abort(403, 'No tienes permisos para acceder a esta página.');
        }

        return $next($request);
    }
}
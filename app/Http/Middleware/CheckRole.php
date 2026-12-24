<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Vérifier si l'utilisateur est connecté
        if (!$request->user()) {
            return redirect('/login');
        }

        // Vérifier son rôle
        if ($request->user()->role !== $role) {
            abort(403, 'Accès interdit : vous n’avez pas l’autorisation.');
        }

        return $next($request);
    }
}

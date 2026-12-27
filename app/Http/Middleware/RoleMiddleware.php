<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Vérifier si l'utilisateur est connecté
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Récupérer le rôle de l'utilisateur
        $userRole = auth()->user()->role?->name;

        // Vérifier si le rôle existe
        if (!$userRole) {
            abort(403, 'Aucun rôle associé à cet utilisateur.');
        }

        // Normaliser le nom du rôle de l'utilisateur
        $userRole = strtolower(trim($userRole));

        // Normaliser les rôles autorisés
        $allowedRoles = array_map(function ($role) {
            return strtolower(trim($role));
        }, $roles);

        // Vérifier les permissions
        if (!in_array($userRole, $allowedRoles, true)) {
            abort(403, 'Vous n\'avez pas la permission d\'accéder à cette page.');
        }

        return $next($request);
    }
}

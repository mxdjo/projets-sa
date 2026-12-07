<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Déconnecte immédiatement un compte désactivé par l'administrateur. */
class CompteActif
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && ! $request->user()->actif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.connexion')->withErrors(['identifiant' => 'Ce compte est désactivé.']);
        }

        return $next($request);
    }
}

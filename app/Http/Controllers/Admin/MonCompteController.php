<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class MonCompteController extends Controller
{
    public function edit(): View
    {
        return view('admin.mon-compte');
    }

    public function update(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'mot_de_passe_actuel' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [], [
            'mot_de_passe_actuel' => 'mot de passe actuel',
            'password' => 'nouveau mot de passe',
        ]);

        $request->user()->update(['password' => $donnees['password']]);

        return back()->with('statut', 'Mot de passe mis à jour.');
    }
}

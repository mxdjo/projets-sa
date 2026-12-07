<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

/** Comptes du back office, gérés par l'administrateur. */
class ComptesController extends Controller
{
    private const LIBELLES = ['nom' => 'nom', 'role' => 'rôle', 'password' => 'mot de passe'];

    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'identifiant' => ['required', 'string', 'max:60', 'alpha_dash', 'unique:users'],
            'nom' => ['required', 'string', 'max:120'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['required', Password::min(8)],
        ], [], self::LIBELLES);

        $compte = User::query()->create($donnees);

        return back()->with('statut', "Compte « {$compte->identifiant} » créé. Transmettez-lui son mot de passe.");
    }

    public function update(Request $request, User $compte): RedirectResponse
    {
        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:120'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'actif' => ['boolean'],
            'password' => ['nullable', Password::min(8)],
        ], [], self::LIBELLES);
        $donnees['actif'] = $request->boolean('actif');

        if ($compte->is($request->user()) && ($donnees['role'] !== User::ADMIN || ! $donnees['actif'])) {
            throw ValidationException::withMessages(['role' => 'Vous ne pouvez pas retirer vos propres droits ni désactiver votre compte.']);
        }
        if (blank($donnees['password'] ?? null)) {
            unset($donnees['password']);
        }

        $compte->update($donnees);

        return back()->with('statut', "Compte « {$compte->identifiant} » mis à jour.");
    }

    public function destroy(Request $request, User $compte): RedirectResponse
    {
        if ($compte->is($request->user())) {
            throw ValidationException::withMessages(['role' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }

        $compte->delete(); // ses articles restent, sans auteur

        return back()->with('statut', "Compte « {$compte->identifiant} » supprimé. Ses articles restent en ligne.");
    }
}

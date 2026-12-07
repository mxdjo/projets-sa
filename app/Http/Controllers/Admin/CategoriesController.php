<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Categorie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Catégories du catalogue, gérées par l'administrateur depuis le tableau de bord. */
class CategoriesController extends Controller
{
    private const LIBELLES = ['nom' => 'nom de la catégorie', 'emoji' => 'emoji'];

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['nom' => trim((string) $request->input('nom'))]);
        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:60', 'unique:categories,nom'],
            'emoji' => ['nullable', 'string', 'max:16'],
        ], [], self::LIBELLES);

        Categorie::query()->create($donnees + ['position' => Categorie::prochainePosition()]);

        return $this->retour("Catégorie « {$donnees['nom']} » ajoutée.");
    }

    public function update(Request $request, Categorie $categorie): RedirectResponse
    {
        $request->merge(['nom' => trim((string) $request->input('nom'))]);
        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:60', Rule::unique('categories', 'nom')->ignore($categorie)],
            'emoji' => ['nullable', 'string', 'max:16'],
        ], [], self::LIBELLES);

        DB::transaction(function () use ($categorie, $donnees) {
            if ($donnees['nom'] !== $categorie->nom) {
                Article::query()->where('categorie', $categorie->nom)->update(['categorie' => $donnees['nom']]);
            }
            $categorie->update($donnees);
        });

        return $this->retour("Catégorie « {$categorie->nom} » mise à jour.");
    }

    public function destroy(Categorie $categorie): RedirectResponse
    {
        $nombre = $categorie->articles()->count();
        if ($nombre > 0) {
            throw ValidationException::withMessages([
                'nom' => "Impossible de supprimer « {$categorie->nom} » : {$nombre} article(s) l'utilisent. Changez d'abord leur catégorie.",
            ]);
        }

        $categorie->delete();

        return $this->retour("Catégorie « {$categorie->nom} » supprimée.");
    }

    private function retour(string $message): RedirectResponse
    {
        return redirect()->to(route('admin.tableau-de-bord').'#categories')->with('statut', $message);
    }
}

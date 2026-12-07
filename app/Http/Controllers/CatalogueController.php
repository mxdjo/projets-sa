<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogueController extends Controller
{
    public function show(Article $article): View
    {
        return view('article', ['article' => $article]);
    }

    public function __invoke(Request $request): View
    {
        // Seules les catégories qui ont des articles, dans l'ordre défini par l'administrateur.
        $utilisees = Article::query()->distinct()->pluck('categorie');
        $categories = Categorie::noms()->intersect($utilisees)->merge($utilisees->diff(Categorie::noms()))->values();
        $active = $categories->contains($request->query('categorie')) ? $request->query('categorie') : null;

        return view('catalogue', [
            'categories' => $categories,
            'active' => $active,
            'articles' => Article::query()->ordonnes()
                ->when($active, fn ($q) => $q->where('categorie', $active))->get(),
        ]);
    }
}

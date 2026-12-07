<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Support\Categories;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogueController extends Controller
{
    public function __invoke(Request $request): View
    {
        $categories = collect(Categories::ordonner(Article::query()->distinct()->pluck('categorie')));
        $active = $categories->contains($request->query('categorie')) ? $request->query('categorie') : null;

        return view('catalogue', [
            'categories' => $categories,
            'active' => $active,
            'articles' => Article::query()->ordonnes()
                ->when($active, fn ($q) => $q->where('categorie', $active))->get(),
        ]);
    }
}

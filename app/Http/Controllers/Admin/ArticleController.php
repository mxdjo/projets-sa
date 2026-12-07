<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use App\Services\Photos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(private Photos $photos) {}

    public function index(Request $request): View
    {
        return $this->formulaire($request, new Article);
    }

    public function edit(Request $request, Article $article): View
    {
        Gate::authorize('update', $article);

        return $this->formulaire($request, $article);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $article = new Article($request->safe()->except(['photo', 'rotation']));
        $article->photo = $this->photos->enregistrer($request->file('photo'), $request->integer('rotation'));
        $article->position = (int) Article::query()->max('position') + 1;
        $article->auteur()->associate($request->user());
        $article->save();

        return redirect()->route('admin.articles.index')->with('statut', "« {$article->nom} » a été ajouté avec succès au catalogue.");
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        Gate::authorize('update', $article);

        $donnees = $request->safe()->except(['photo', 'rotation']);
        $rotation = $request->integer('rotation');
        $ancienne = null;
        if ($request->hasFile('photo')) {
            $ancienne = $article->photo;
            $donnees['photo'] = $this->photos->enregistrer($request->file('photo'), $rotation);
        } elseif ($rotation && $article->photo) {
            $ancienne = $article->photo;
            $donnees['photo'] = $this->photos->pivoter($article->photo, $rotation);
        }
        $article->update($donnees);
        $this->photos->supprimer($ancienne);

        return redirect()->route('admin.articles.index')->with('statut', "« {$article->nom} » a été modifié avec succès.");
    }

    public function destroy(Article $article): RedirectResponse
    {
        Gate::authorize('delete', $article);

        $article->delete();
        $this->photos->supprimer($article->photo);

        return redirect()->route('admin.articles.index')->with('statut', "« {$article->nom} » a été supprimé.");
    }

    private function formulaire(Request $request, Article $article): View
    {
        $user = $request->user();

        return view('admin.articles', [
            'article' => $article,
            'articles' => Article::query()->with('auteur')->ordonnes()
                ->unless($user->estAdmin(), fn ($q) => $q->whereBelongsTo($user, 'auteur'))->get(),
            'admin' => $user->estAdmin(),
        ]);
    }
}

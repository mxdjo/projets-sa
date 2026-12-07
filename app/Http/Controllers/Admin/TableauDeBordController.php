<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Categorie;
use App\Models\Parametre;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TableauDeBordController extends Controller
{
    public function __invoke(Request $request): View
    {
        $comptes = User::query()->withCount('articles')->orderByDesc('role')->orderBy('nom')->get();

        // Filtre « Ajouté par » : un compte, « aucun » (compte supprimé) ou tous.
        $membre = $request->query('membre');
        $membre = $membre === 'aucun' || $comptes->contains('id', (int) $membre) ? $membre : null;

        return view('admin.tableau-de-bord', [
            'stats' => [
                'Articles' => Article::query()->count(),
                'En stock' => Article::query()->where('stock', '>', 0)->count(),
                'En rupture' => Article::query()->where('stock', 0)->count(),
                'Pièces disponibles' => (int) Article::query()->sum('stock'),
                'Comptes actifs' => User::query()->where('actif', true)->count(),
            ],
            'whatsapp' => Parametre::whatsappResponsable(),
            'comptes' => $comptes,
            'categories' => Categorie::query()->ordonnees()->withCount('articles')->get(),
            'membre' => $membre,
            'articles' => Article::query()->with('auteur')->latest()->latest('id')
                ->when($membre === 'aucun', fn ($q) => $q->whereNull('user_id'))
                ->when($membre && $membre !== 'aucun', fn ($q) => $q->where('user_id', (int) $membre))
                ->get(),
        ]);
    }
}

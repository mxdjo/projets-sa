<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Parametre;
use App\Models\User;
use Illuminate\View\View;

class TableauDeBordController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.tableau-de-bord', [
            'stats' => [
                'Articles' => Article::query()->count(),
                'En stock' => Article::query()->where('stock', '>', 0)->count(),
                'En rupture' => Article::query()->where('stock', 0)->count(),
                'Pièces disponibles' => (int) Article::query()->sum('stock'),
                'Comptes actifs' => User::query()->where('actif', true)->count(),
            ],
            'whatsapp' => Parametre::whatsappResponsable(),
            'comptes' => User::query()->withCount('articles')->orderByDesc('role')->orderBy('nom')->get(),
            'derniers' => Article::query()->with('auteur')->latest()->limit(5)->get(),
        ]);
    }
}

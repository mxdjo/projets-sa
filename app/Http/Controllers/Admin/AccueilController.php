<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Point d'entrée du back office : tableau de bord pour l'admin, articles pour les contributeurs. */
class AccueilController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        return redirect()->route($request->user()->estAdmin() ? 'admin.tableau-de-bord' : 'admin.articles.index');
    }
}

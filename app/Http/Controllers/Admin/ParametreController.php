<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parametre;
use App\Support\Whatsapp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ParametreController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $request->merge(['whatsapp' => Whatsapp::normaliser($request->input('whatsapp'))]);
        $request->validate(['whatsapp' => ['required', 'digits_between:8,15']], [], ['whatsapp' => 'numéro WhatsApp']);

        Parametre::ecrire(Parametre::WHATSAPP, $request->input('whatsapp'));

        return back()->with('statut', 'Le numéro WhatsApp de la responsable a été enregistré.');
    }
}

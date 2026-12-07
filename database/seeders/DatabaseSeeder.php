<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Parametre;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Catalogue initial repris de la maquette (photos à ajouter depuis le back office). */
    public function run(): void
    {
        if (Parametre::whatsappResponsable() === '') {
            Parametre::ecrire(Parametre::WHATSAPP, '2250700000000');
        }

        $pagnes = ['Pagne HU bleu nuit', 'Pagne HU bordeaux', 'Pagne HU & EK fuchsia',
            'Pagne HU orange', 'Pagne HU turquoise', 'Pagne HU bleu roi'];

        foreach ($pagnes as $i => $nom) {
            Article::query()->firstOrCreate(['nom' => $nom], [
                'categorie' => 'Pagnes', 'prix' => 10000, 'stock' => 10, 'position' => $i + 1,
            ]);
        }
    }
}

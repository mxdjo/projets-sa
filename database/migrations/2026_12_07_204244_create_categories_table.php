<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Les catégories deviennent modifiables par l'administrateur.
 * Les articles gardent le nom de leur catégorie (colonne « categorie ») ;
 * un renommage met les articles à jour.
 */
return new class extends Migration
{
    private const INITIALES = [
        ['Pagnes', '🧵'], ['Sacs', '👜'], ['Nappes de table', '🍽️'], ['Verres', '🥛'], ['Tasses', '☕'],
        ['Chaînes', '📿'], ['Bracelets', '💫'], ['Parapluies', '☂️'],
    ];

    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 60)->unique();
            $table->string('emoji', 16)->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        $maintenant = now();
        $lignes = [];
        foreach (self::INITIALES as $i => [$nom, $emoji]) {
            $lignes[] = ['nom' => $nom, 'emoji' => $emoji, 'position' => $i + 1, 'created_at' => $maintenant, 'updated_at' => $maintenant];
        }
        // « Autres » reste en dernier, même après l'ajout de nouvelles catégories.
        $lignes[] = ['nom' => 'Autres', 'emoji' => '🛍️', 'position' => 1000, 'created_at' => $maintenant, 'updated_at' => $maintenant];

        // Catégories déjà utilisées par des articles mais absentes de la liste (sécurité).
        $connues = array_column($lignes, 'nom');
        $position = count(self::INITIALES);
        foreach (DB::table('articles')->distinct()->pluck('categorie') as $nom) {
            if (! in_array($nom, $connues, true)) {
                $lignes[] = ['nom' => $nom, 'emoji' => null, 'position' => ++$position, 'created_at' => $maintenant, 'updated_at' => $maintenant];
            }
        }

        DB::table('categories')->insert($lignes);
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

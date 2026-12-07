<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // auteur
            $table->string('nom', 120);
            $table->string('categorie', 60)->index(); // nom d'une catégorie (table categories)
            $table->unsignedInteger('prix'); // en FCFA
            $table->unsignedInteger('stock')->default(0);
            $table->string('whatsapp', 20)->nullable(); // vide : numéro de la responsable
            $table->string('photo')->nullable(); // chemin sur le disque « public »
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};

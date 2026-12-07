<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Article> */
class ArticleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => 'Article '.fake()->unique()->colorName(),
            'categorie' => fake()->randomElement(Categorie::noms()->all()),
            'prix' => 10000,
            'stock' => 10,
            'whatsapp' => null,
            'photo' => null,
        ];
    }
}

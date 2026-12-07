<?php

namespace App\Support;

/** Catégories du catalogue, dans l'ordre d'affichage, avec l'emoji utilisé quand l'article n'a pas de photo. */
class Categories
{
    public const LISTE = [
        'Pagnes' => '🧵',
        'Sacs' => '👜',
        'Nappes de table' => '🍽️',
        'Verres' => '🥛',
        'Tasses' => '☕',
        'Chaînes' => '📿',
        'Bracelets' => '💫',
        'Parapluies' => '☂️',
        'Autres' => '🛍️',
    ];

    /** @return list<string> */
    public static function noms(): array
    {
        return array_keys(self::LISTE);
    }

    public static function emoji(?string $categorie): string
    {
        return self::LISTE[$categorie] ?? '🛍️';
    }

    /** Trie une liste de catégories selon l'ordre ci-dessus (les inconnues à la fin). */
    public static function ordonner(iterable $categories): array
    {
        $ordre = array_flip(self::noms());
        $liste = collect($categories)->unique()->values()->all();
        usort($liste, fn ($a, $b) => ($ordre[$a] ?? PHP_INT_MAX) <=> ($ordre[$b] ?? PHP_INT_MAX) ?: strcmp($a, $b));

        return $liste;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

#[Fillable(['nom', 'emoji', 'position'])]
class Categorie extends Model
{
    public const AUTRES = 'Autres';

    public const POSITION_AUTRES = 1000;

    public const EMOJI_DEFAUT = '🛍️';

    /** Emojis par nom, mémorisés le temps d'une requête. */
    private static ?array $emojis = null;

    /** @return HasMany<Article, $this> */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'categorie', 'nom');
    }

    public function scopeOrdonnees(Builder $query): void
    {
        $query->orderBy('position')->orderBy('nom');
    }

    /** @return Collection<int, string> */
    public static function noms(): Collection
    {
        return static::query()->ordonnees()->pluck('nom');
    }

    public static function emojiDe(?string $nom): string
    {
        self::$emojis ??= static::query()->pluck('emoji', 'nom')->all();

        return (self::$emojis[$nom] ?? null) ?: self::EMOJI_DEFAUT;
    }

    /** Position d'une nouvelle catégorie : juste avant « Autres ». */
    public static function prochainePosition(): int
    {
        return (int) static::query()->where('position', '<', self::POSITION_AUTRES)->max('position') + 1;
    }

    protected static function booted(): void
    {
        static::saved(fn () => self::$emojis = null);
        static::deleted(fn () => self::$emojis = null);
    }
}

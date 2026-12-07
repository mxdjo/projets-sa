<?php

namespace App\Models;

use App\Support\Whatsapp;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['nom', 'categorie', 'prix', 'stock', 'whatsapp', 'photo', 'position'])]
class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'prix' => 'integer',
            'stock' => 'integer',
            'position' => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeOrdonnes(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    public function enStock(): bool
    {
        return $this->stock > 0;
    }

    /** Numéro à contacter : celui de l'article, sinon celui de la responsable. */
    public function numeroWhatsapp(): string
    {
        return $this->whatsapp ?: Parametre::whatsappResponsable();
    }

    /** Page publique de l'article : son lien dans le message WhatsApp affiche un aperçu avec la photo. */
    public function url(): string
    {
        return route('article', $this);
    }

    public function messageCommande(int $quantite): string
    {
        return sprintf(
            "Bonjour, je souhaite commander %d × « %s » (%s l'unité). Total : %s.\nRéf. %d : %s",
            $quantite,
            $this->nom,
            Whatsapp::formaterPrix($this->prix),
            Whatsapp::formaterPrix($this->prix * $quantite),
            $this->id,
            $this->url(),
        );
    }

    public function lienWhatsapp(int $quantite = 1): string
    {
        return 'https://wa.me/'.$this->numeroWhatsapp().'?text='.rawurlencode($this->messageCommande($quantite));
    }

    public function urlPhoto(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }
}

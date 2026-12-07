{{-- Prix, stock, quantité et bouton WhatsApp d'un article (catalogue et page de l'article). --}}
@props(['article'])
@php($fcfa = fn (int $n) => \App\Support\Whatsapp::formaterPrix($n))
<span class="price">{{ $fcfa($article->prix) }}</span>
@if ($article->enStock())
    <span class="stock">{{ $article->stock }} disponible{{ $article->stock > 1 ? 's' : '' }}</span>
    <div class="qty">
        <div class="stepper">
            <button type="button" data-d="-1" aria-label="Moins" disabled>−</button>
            <span class="q" aria-live="polite">1</span>
            <button type="button" data-d="1" aria-label="Plus" @disabled($article->stock <= 1)>+</button>
        </div>
        <div class="total">Total<b class="tv">{{ $fcfa($article->prix) }}</b></div>
    </div>
    <a class="wa" href="{{ $article->lienWhatsapp() }}" target="_blank" rel="noopener">💬 Commander sur WhatsApp</a>
@else
    <span class="stock">Rupture de stock</span>
    <span class="wa off">Indisponible pour le moment</span>
@endif

{{-- Données lues par resources/js/app.js pour mettre à jour la quantité et le lien WhatsApp. --}}
@if ($article->enStock())
    data-nom="{{ $article->nom }}" data-prix="{{ $article->prix }}" data-stock="{{ $article->stock }}"
    data-wa="{{ $article->numeroWhatsapp() }}" data-ref="{{ $article->id }}" data-url="{{ $article->url() }}"
@endif

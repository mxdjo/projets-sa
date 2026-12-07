@php
    $prix = \App\Support\Whatsapp::formaterPrix($article->prix);
    $description = $article->categorie.' · '.$prix.' · '.($article->enStock() ? $article->stock.' disponible'.($article->stock > 1 ? 's' : '') : 'Rupture de stock');
@endphp
@push('meta')
    {{-- Aperçu affiché par WhatsApp (et Facebook…) sous le lien de l'article. --}}
    <meta name="description" content="{{ $description }}">
    <meta property="og:type" content="product">
    <meta property="og:site_name" content="Projet Satsang">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:title" content="{{ $article->nom }} · {{ $prix }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $article->url() }}">
    @if ($article->urlPhoto())
        <meta property="og:image" content="{{ $article->urlPhoto() }}">
        <meta property="og:image:alt" content="{{ $article->nom }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    <link rel="canonical" href="{{ $article->url() }}">
@endpush
<x-layouts.app :titre="$article->nom">
    <main class="wrap">
        <p><a class="chip" href="{{ route('catalogue') }}">← Tous les articles</a></p>
        <article class="card fiche {{ $article->enStock() ? '' : 'out' }}" @include('partials.attributs-commande')>
            <x-photo :article="$article" />
            <div class="info">
                <span class="cat">{{ $article->categorie }} · Réf. {{ $article->id }}</span>
                <h1 class="name">{{ $article->nom }}</h1>
                <x-commande :article="$article" />
            </div>
        </article>
    </main>
</x-layouts.app>

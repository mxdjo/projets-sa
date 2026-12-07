@php($fcfa = fn (int $n) => \App\Support\Whatsapp::formaterPrix($n))
<x-layouts.app>
    <section class="hero">
        <h1>Nos articles</h1>
        <p>Pagnes, sacs, nappes, verres, tasses, bijoux, parapluies… Choisissez votre article et la quantité,
            puis écrivez-nous directement sur WhatsApp pour commander.</p>
    </section>

    <main class="wrap">
        @if ($categories->count() > 1)
            <nav class="filters" aria-label="Catégories">
                <a class="chip {{ $active ? '' : 'on' }}" href="{{ route('catalogue') }}">Tous</a>
                @foreach ($categories as $categorie)
                    <a class="chip {{ $active === $categorie ? 'on' : '' }}" href="{{ route('catalogue', ['categorie' => $categorie]) }}">{{ $categorie }}</a>
                @endforeach
            </nav>
        @endif

        <div class="grid">
            @forelse ($articles as $article)
                <article class="card {{ $article->enStock() ? '' : 'out' }}"
                    @if ($article->enStock())
                        data-nom="{{ $article->nom }}" data-prix="{{ $article->prix }}"
                        data-stock="{{ $article->stock }}" data-wa="{{ $article->numeroWhatsapp() }}"
                    @endif>
                    <x-photo :article="$article" />
                    <div class="info">
                        <span class="cat">{{ $article->categorie }}</span>
                        <span class="name">{{ $article->nom }}</span>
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
                    </div>
                </article>
            @empty
                <p class="vide">Aucun article pour le moment.</p>
            @endforelse
        </div>
    </main>
</x-layouts.app>

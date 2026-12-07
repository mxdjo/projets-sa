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
                <article class="card {{ $article->enStock() ? '' : 'out' }}" @include('partials.attributs-commande')>
                    <a href="{{ $article->url() }}" class="lien-photo"><x-photo :article="$article" /></a>
                    <div class="info">
                        <span class="cat">{{ $article->categorie }}</span>
                        <a class="name" href="{{ $article->url() }}">{{ $article->nom }}</a>
                        <x-commande :article="$article" />
                    </div>
                </article>
            @empty
                <p class="vide">Aucun article pour le moment.</p>
            @endforelse
        </div>
    </main>
</x-layouts.app>

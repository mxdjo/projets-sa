@php($fcfa = fn (int $n) => \App\Support\Whatsapp::formaterPrix($n))
<x-layouts.app titre="Articles">
    <section class="admin">
        <h2>🧺 {{ $admin ? 'Tous les articles' : 'Mes articles' }}</h2>
        <x-messages />

        <h3>{{ $article->exists ? 'Modifier « '.$article->nom.' »' : 'Ajouter un article' }}</h3>
        <form method="post" enctype="multipart/form-data" class="form"
              action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}">
            @csrf
            @if ($article->exists) @method('put') @endif
            <div class="photo-zone" data-photo>
                <label>Photo{{ $article->exists ? ' (vide = garder l’actuelle)' : '' }}<input name="photo" type="file" accept="image/*" @required(! $article->exists)></label>
                <img class="prev" alt="Aperçu de la photo" src="{{ $article->urlPhoto() }}" @if (! $article->urlPhoto()) hidden @endif>
                <input type="hidden" name="rotation" value="0">
                <div class="pivots" @if (! $article->urlPhoto()) hidden @endif>
                    <button type="button" class="btn alt petit" data-pivot="90">↻ ¼ de tour</button>
                    <button type="button" class="btn alt petit" data-pivot="180">↻ 180°</button>
                </div>
            </div>
            <label>Nom de l'article<input name="nom" value="{{ old('nom', $article->nom) }}" placeholder="Ex : Pagne HU bleu" required maxlength="120"></label>
            <label>Catégorie<select name="categorie" required>
                <option value="" disabled @selected(! old('categorie', $article->categorie))>— Choisir —</option>
                @foreach (\App\Support\Categories::noms() as $c)
                    <option value="{{ $c }}" @selected(old('categorie', $article->categorie) === $c)>{{ $c }}</option>
                @endforeach
            </select></label>
            <label>Prix (FCFA)<input name="prix" type="number" min="1" step="1" inputmode="numeric" value="{{ old('prix', $article->prix) }}" placeholder="10000" required></label>
            <label>Quantité disponible<input name="stock" type="number" min="0" step="1" inputmode="numeric" value="{{ old('stock', $article->stock) }}" placeholder="10" required></label>
            @if ($admin)
                <label>WhatsApp spécifique (facultatif)<input name="whatsapp" value="{{ old('whatsapp', $article->whatsapp) }}" placeholder="Vide = numéro de la responsable"></label>
            @endif
            <button class="btn">{{ $article->exists ? 'Enregistrer les modifications' : "Ajouter l'article" }}</button>
            @if ($article->exists) <a class="btn alt" href="{{ route('admin.articles.index') }}">Annuler</a> @endif
        </form>

        <div class="list">
            @forelse ($articles as $a)
                <div class="row">
                    <x-photo :article="$a" />
                    <div class="t"><b>{{ $a->nom }}</b><br>
                        <small>{{ $fcfa($a->prix) }} · Stock : {{ $a->stock }}· {{ $a->categorie }}@if ($admin) · par {{ $a->auteur?->nom ?? '—' }}{{ $a->whatsapp ? ' · +'.$a->whatsapp : '' }}@endif</small></div>
                    <a class="btn edit" href="{{ route('admin.articles.edit', $a) }}">Modifier</a>
                    <form method="post" action="{{ route('admin.articles.destroy', $a) }}"
                          onsubmit="return confirm(@js('Supprimer « '.$a->nom.' » ?'))">
                        @csrf @method('delete')<button class="btn del">Supprimer</button>
                    </form>
                </div>
            @empty
                <i>{{ $admin ? 'Aucun article.' : "Vous n'avez encore ajouté aucun article." }}</i>
            @endforelse
        </div>
    </section>
</x-layouts.app>

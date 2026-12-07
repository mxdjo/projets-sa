@php($fcfa = fn (int $n) => \App\Support\Whatsapp::formaterPrix($n))
<x-layouts.app titre="Tableau de bord">
    <section class="admin">
        <h2>📊 Tableau de bord</h2>
        <x-messages />

        <div class="stats">
            @foreach ($stats as $libelle => $valeur)
                <div class="stat"><b>{{ number_format($valeur, 0, ',', ' ') }}</b><span>{{ $libelle }}</span></div>
            @endforeach
        </div>

        <h3>📱 Numéro WhatsApp de la responsable</h3>
        <p class="aide">Les commandes du catalogue arrivent sur ce numéro, sauf pour un article qui a son propre numéro.</p>
        <form method="post" action="{{ route('admin.parametres.update') }}" class="form">
            @csrf @method('put')
            <label>Numéro (avec indicatif, ex. 225…)<input name="whatsapp" value="{{ $whatsapp }}" placeholder="225 07 00 00 00 00" required></label>
            <button class="btn">Enregistrer le numéro</button>
        </form>

        <h3>👥 Comptes</h3>
        <p class="aide">Un <b>membre de l'équipe</b> ajoute ses articles (photo, nom, catégorie, prix, quantité) et ne voit que les siens.
            Un <b>administrateur</b> a accès à tout. Transmettez le mot de passe initial à la personne : elle pourra le changer dans « Mon compte ».</p>
        <form method="post" action="{{ route('admin.comptes.store') }}" class="form">
            @csrf
            <label>Identifiant de connexion<input name="identifiant" value="{{ old('identifiant') }}" placeholder="ex. awa" required maxlength="60" autocomplete="off"></label>
            <label>Nom affiché<input name="nom" value="{{ old('nom') }}" placeholder="ex. Awa Koné" required maxlength="120"></label>
            <label>Rôle<select name="role">@foreach (\App\Models\User::ROLES as $code => $libelle)<option value="{{ $code }}" @selected(old('role', 'contributeur') === $code)>{{ $libelle }}</option>@endforeach</select></label>
            <label>Mot de passe initial (8 car. min.)<input name="password" type="text" required minlength="8" autocomplete="off"></label>
            <button class="btn">Créer le compte</button>
        </form>

        <div class="tableau" style="margin-top:14px">
            <table>
                <thead><tr><th>Identifiant</th><th>Articles</th><th>Nom · rôle · actif · nouveau mot de passe</th><th></th></tr></thead>
                <tbody>
                @foreach ($comptes as $compte)
                    <tr>
                        <td><b>{{ $compte->identifiant }}</b><br>
                            <span class="badge {{ $compte->actif ? '' : 'off' }}">{{ $compte->actif ? $compte->libelleRole() : 'Désactivé' }}</span></td>
                        <td><a href="{{ route('admin.tableau-de-bord', ['membre' => $compte->id]) }}#articles">{{ $compte->articles_count }}</a></td>
                        <td>
                            <form method="post" action="{{ route('admin.comptes.update', $compte) }}">
                                @csrf @method('put')
                                <input name="nom" value="{{ $compte->nom }}" required aria-label="Nom de {{ $compte->identifiant }}">
                                <select name="role" aria-label="Rôle de {{ $compte->identifiant }}">@foreach (\App\Models\User::ROLES as $code => $libelle)<option value="{{ $code }}" @selected($compte->role === $code)>{{ $libelle }}</option>@endforeach</select>
                                <label><input type="checkbox" name="actif" value="1" @checked($compte->actif)> actif</label>
                                <input name="password" type="text" placeholder="nouveau mot de passe" minlength="8" autocomplete="off" aria-label="Nouveau mot de passe de {{ $compte->identifiant }}">
                                <button class="btn edit">Enregistrer</button>
                            </form>
                        </td>
                        <td>
                            @unless ($compte->is(auth()->user()))
                                <form method="post" action="{{ route('admin.comptes.destroy', $compte) }}"
                                      onsubmit="return confirm(@js('Supprimer le compte « '.$compte->identifiant.' » ? Ses articles resteront en ligne.'))">
                                    @csrf @method('delete')<button class="btn del">Supprimer</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <h3 id="categories">🏷️ Catégories</h3>
        <p class="aide">Les membres choisissent la catégorie de leurs articles dans cette liste. L'emoji s'affiche quand un article n'a pas de photo.
            Renommer une catégorie met à jour ses articles ; une catégorie ne peut être supprimée que si aucun article ne l'utilise.</p>
        <form method="post" action="{{ route('admin.categories.store') }}" class="form">
            @csrf
            <label>Nouvelle catégorie<input name="nom" placeholder="ex. Porte-clés" required maxlength="60"></label>
            <label>Emoji (facultatif)<input name="emoji" placeholder="ex. 🔑" maxlength="16"></label>
            <button class="btn">Ajouter la catégorie</button>
        </form>
        <div class="tableau" style="margin-top:14px">
            <table>
                <thead><tr><th>Catégorie</th><th>Articles</th><th></th></tr></thead>
                <tbody>
                @foreach ($categories as $categorie)
                    <tr>
                        <td>
                            <form method="post" action="{{ route('admin.categories.update', $categorie) }}">
                                @csrf @method('put')
                                <input name="emoji" value="{{ $categorie->emoji }}" maxlength="16" style="width:56px" aria-label="Emoji de {{ $categorie->nom }}">
                                <input name="nom" value="{{ $categorie->nom }}" required maxlength="60" aria-label="Nom de la catégorie {{ $categorie->nom }}">
                                <button class="btn edit">Enregistrer</button>
                            </form>
                        </td>
                        <td>{{ $categorie->articles_count }}</td>
                        <td>
                            @if ($categorie->articles_count === 0)
                                <form method="post" action="{{ route('admin.categories.destroy', $categorie) }}"
                                      onsubmit="return confirm(@js('Supprimer la catégorie « '.$categorie->nom.' » ?'))">
                                    @csrf @method('delete')<button class="btn del">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <h3 id="articles">🧺 Articles et membres qui les ont ajoutés</h3>
        <form method="get" action="{{ route('admin.tableau-de-bord') }}#articles" class="form" style="grid-template-columns:minmax(200px,320px) auto">
            <label>Ajouté par<select name="membre" onchange="this.form.submit()">
                <option value="">Tous les membres</option>
                @foreach ($comptes as $compte)
                    <option value="{{ $compte->id }}" @selected((string) $membre === (string) $compte->id)>{{ $compte->nom }} ({{ $compte->identifiant }})</option>
                @endforeach
                <option value="aucun" @selected($membre === 'aucun')>Compte supprimé</option>
            </select></label>
            <noscript><button class="btn">Filtrer</button></noscript>
        </form>
        <div class="tableau">
            <table>
                <thead><tr><th></th><th>Article</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Ajouté par</th><th>Le</th><th></th></tr></thead>
                <tbody>
                @forelse ($articles as $a)
                    <tr>
                        <td style="width:52px"><x-photo :article="$a" classe="vignette" /></td>
                        <td><b>{{ $a->nom }}</b></td>
                        <td>{{ $a->categorie }}</td>
                        <td>{{ $fcfa($a->prix) }}</td>
                        <td>{{ $a->stock }}</td>
                        <td>{{ $a->auteur ? $a->auteur->nom.' ('.$a->auteur->identifiant.')' : '—' }}</td>
                        <td>{{ $a->created_at?->format('d/m/Y H:i') }}</td>
                        <td><a class="btn edit" href="{{ route('admin.articles.edit', $a) }}">Modifier</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8"><i>Aucun article.</i></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>

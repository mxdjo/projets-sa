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
        <p class="aide">Un <b>contributeur</b> ajoute ses articles (photo, nom, catégorie, prix, quantité) et ne voit que les siens.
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
                        <td>{{ $compte->articles_count }}</td>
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

        <h3>🆕 Derniers articles ajoutés</h3>
        <div class="list">
            @forelse ($derniers as $a)
                <div class="row">
                    <x-photo :article="$a" />
                    <div class="t"><b>{{ $a->nom }}</b><br><small>{{ $fcfa($a->prix) }} · Stock : {{ $a->stock }} · par {{ $a->auteur?->nom ?? '—' }}</small></div>
                    <a class="btn edit" href="{{ route('admin.articles.edit', $a) }}">Modifier</a>
                </div>
            @empty
                <i>Aucun article.</i>
            @endforelse
        </div>
    </section>
</x-layouts.app>

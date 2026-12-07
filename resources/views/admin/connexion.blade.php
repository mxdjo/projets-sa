<x-layouts.app titre="Connexion">
    <section class="admin etroit">
        <h2>🔒 Connexion au back office</h2>
        <form method="post" action="{{ route('admin.connexion') }}" class="form colonne">
            @csrf
            <label>Identifiant<input name="identifiant" value="{{ old('identifiant') }}" autocomplete="username" required autofocus></label>
            <label>Mot de passe<input name="password" type="password" autocomplete="current-password" required></label>
            <button class="btn">Se connecter</button>
        </form>
        @error('identifiant') <p class="msg" style="color:var(--ko)">{{ $message }}</p> @enderror
    </section>
</x-layouts.app>

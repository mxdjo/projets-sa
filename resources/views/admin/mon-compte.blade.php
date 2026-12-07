<x-layouts.app titre="Mon compte">
    <section class="admin etroit">
        <h2>👤 Mon compte</h2>
        <p class="aide">Connecté en tant que <b>{{ auth()->user()->identifiant }}</b> ({{ auth()->user()->libelleRole() }}).</p>
        <x-messages />
        <form method="post" action="{{ route('admin.mon-compte') }}" class="form colonne">
            @csrf @method('put')
            <label>Mot de passe actuel<input name="mot_de_passe_actuel" type="password" autocomplete="current-password" required></label>
            <label>Nouveau mot de passe (8 caractères min.)<input name="password" type="password" autocomplete="new-password" required minlength="8"></label>
            <label>Confirmer<input name="password_confirmation" type="password" autocomplete="new-password" required></label>
            <button class="btn">Changer mon mot de passe</button>
        </form>
    </section>
</x-layouts.app>

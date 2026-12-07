@if (session('statut'))
    <div class="bandeau ok" role="status" data-bandeau>
        <span>✅ {{ session('statut') }}</span>
        <button type="button" aria-label="Fermer le message" data-fermer>×</button>
    </div>
@endif
@if ($errors->any())
    <div class="bandeau ko" role="alert">
        <ul>@foreach ($errors->all() as $erreur)<li>{{ $erreur }}</li>@endforeach</ul>
    </div>
@endif

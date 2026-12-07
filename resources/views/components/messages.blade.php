@if (session('statut')) <p class="msg ok" role="status">{{ session('statut') }}</p> @endif
@if ($errors->any())
    <ul class="erreurs">@foreach ($errors->all() as $erreur)<li>{{ $erreur }}</li>@endforeach</ul>
@endif

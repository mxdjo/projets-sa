@props(['titre' => null])
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titre ? $titre.' · ' : '' }}Projet Satsang</title>
    @stack('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header>
    <div class="bar">
        <a class="logo" href="{{ route('catalogue') }}"><span class="dot">☀️</span> Projet Satsang</a>
        @auth
            <nav class="nav" aria-label="Back office">
                @can('administrer')
                    <a class="btn {{ request()->routeIs('admin.tableau-de-bord') ? 'on' : '' }}" href="{{ route('admin.tableau-de-bord') }}">📊 Tableau de bord</a>
                @endcan
                <a class="btn {{ request()->routeIs('admin.articles.*') ? 'on' : '' }}" href="{{ route('admin.articles.index') }}">🧺 Articles</a>
                <a class="btn alt {{ request()->routeIs('admin.mon-compte') ? 'on' : '' }}" href="{{ route('admin.mon-compte') }}">👤 {{ auth()->user()->nom }}</a>
                <form method="post" action="{{ route('admin.deconnexion') }}">@csrf<button class="btn alt">Se déconnecter</button></form>
            </nav>
        @else
            @unless (request()->routeIs('admin.connexion'))
                <a class="btn alt petit" href="{{ route('admin.connexion') }}">🔒 Connexion</a>
            @endunless
        @endauth
    </div>
</header>

{{ $slot }}

<footer>© {{ date('Y') }} Projet Satsang · Commande et paiement par échange WhatsApp</footer>
</body>
</html>

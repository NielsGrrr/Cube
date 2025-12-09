<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/tarteaucitronjs@1.11.0/tarteaucitron.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>CUBE SAE</title>
</head>

<body>
    <header>
        {{-- 1. LOGO (Gauche) --}}
        <div class="header-logo">
            <a href="{{ url('/') }}">
                <h1>CUBE</h1>
            </a>
        </div>

        {{-- 2. MENU CENTRAL --}}

        @include('categorie-list')

        {{-- 3. ACTIONS (Droite) --}}
        <div class="header-actions">

            {{-- Choisir un magasin --}}
            <a href="#" class="store-locator">Choisir un magasin</a>

            {{-- Icône Recherche (Loupe) --}}
            <a href="#" class="icon-btn">
                <span>🔍</span>
            </a>


            {{-- Si pas connecté : Lien vers Login --}}
            <a href="{{ route('login') }}" class="icon-btn" title="Se connecter">
                <span>👤</span>
            </a>

            {{-- Icône Panier (Caddie) --}}
            <a href="/panier" class="icon-btn">
                <span>🛒</span>
                <span class="cart-count">{{  $nombreArticles }}</span>
            </a>
        </div>
    </header>
    <main>
        @yield('content')
    </main>
</body>

</html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .tabVelos {
            border: 2px solid black;
        }

        .tabVelos tr {
            border: 2px solid black;
            height: 30px;
        }

        .tabVelos td {
            width: 150px;
        }

        .menu {
            display: flex;
            list-style: none;
            height: 100px;
        }

        .menu a {
            display: block;
            padding: 10px 20px;
            text-decoration: none;
            color: black;
            white-space: nowrap;
        }

        .menu ul {
            display: none;
            position: absolute;
            background: white;
            border: 1px solid white;
            list-style: none;
            width: 150px;
        }


        .menu li:hover>ul {
            display: block;
            top: 100px;
        }

        header {
            border-bottom: 1px solid white;
            display: flex;
            padding: 0px;
            height: 115px;
        }

        .menu li {
            position: relative;
        }

        .menu ul {
            padding: 0;
            margin: 0;
        }

        .menu ul li:hover>ul {
            top: 0;
            left: 150px;
        }
    </style>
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
                <span style="font-size: 1.2rem;">🔍</span>
            </a>


            {{-- Si pas connecté : Lien vers Login --}}
            <a href="{{ route('login') }}" class="icon-btn" title="Se connecter">
                <span style="font-size: 1.4rem;">👤</span>
            </a>

            {{-- Icône Panier (Caddie) --}}
            <a href="/panier" class="icon-btn">
                <span style="font-size: 1.4rem;">🛒</span>
                <span class="cart-count">0</span>
            </a>
        </div>
        @yield('categorie-menu')
    </header>
    <main>
        @yield('content')
    </main>
</body>

</html>
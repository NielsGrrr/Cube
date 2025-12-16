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
        <div class="header-logo">
            <a href="{{ url('/') }}">
                <img src="{{ asset('img/logo.png') }}">
            </a>
        </div>

        @include('categorie-list')

        <div class="header-actions">

            <a href="#" class="store-locator">Choisir un magasin</a>

          <div class="search-wrapper" style="display: inline-flex; align-items: center; margin: 0 10px;">
        <form action="{{ route('velos.search') }}" method="GET" id="searchForm" style="display: flex; align-items: center;">
            
            <input type="text" 
                   name="q" 
                   id="searchInput" 
                   placeholder="Rechercher un vélo..." 
                   class="search-input"
                   style="width: 0; opacity: 0; transition: all 0.4s ease; border: none; padding: 0;"
            >

            <button type="button" id="searchIconBtn" class="icon-btn" style="background:none; border:none; cursor:pointer;">
                <span>🔍</span>
            </button>
        </form>
    </div>

            <a href="{{ route('login') }}" class="icon-btn" title="Se connecter">
                <span>👤</span>
            </a>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('searchIconBtn');
        const input = document.getElementById('searchInput');
        const form = document.getElementById('searchForm');

        btn.addEventListener('click', function(e) {
            e.preventDefault();

            if (input.style.width === '0px' || input.style.width === '' || input.style.width === '0') {
                input.style.width = '200px'; // On l'agrandit
                input.style.opacity = '1';
                input.style.padding = '5px';
                input.style.border = '1px solid #ccc';
                input.focus();
            } else {
                if (input.value.trim() !== '') {
                    form.submit();
                } else {
                    input.style.width = '0';
                    input.style.opacity = '0';
                    input.style.padding = '0';
                    input.style.border = 'none';
                }
            }
        });
    });
</script>


</html>
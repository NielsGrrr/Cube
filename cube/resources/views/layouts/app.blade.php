<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <script src="https://cdn.jsdelivr.net/npm/tarteaucitronjs@1.11.0/tarteaucitron.min.js"></script> -->

    <script src="{{ asset('tarteaucitron/tarteaucitron.min.js') }}"></script>  
  @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>CUBE SAE</title>
</head>

<body>
    <header>
        <div class="header-logo">
            <a href="{{ url('/') }}">
                <img alt="logo_site" src="{{ asset('img/logo.png') }}">
            </a>
        </div>
        
        @include('categorie-list')

        <div class="header-actions">

            <a href="#" class="store-locator">Choisir un magasin</a>

            <div class="search-wrapper" style="display: inline-flex; align-items: center; margin: 0 10px;">
                <form action="{{ route('velos.search') }}" method="GET" id="searchForm"
                    style="display: flex; align-items: center;">

                    <input type="text" name="q" id="searchInput" placeholder="Rechercher un vélo..."
                        class="search-input" style="width: 200; opacity: 1;  border: 1px; padding: 0;">

                    <button type="button" id="searchIconBtn" class="icon-btn"
                        style="background:none; border:none; cursor:pointer;">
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






<footer class="site-footer">
    <div class="container">
        <p>&copy; {{ date('Y') }} CUBE Bikes. Tous droits reservés.</p>

        <table style="width: 100%;">
            <thead>
                <tr>
                    <th scope="col"><a href=#>A propos de CUBE Bikes</a></th>
                    <th scope="col"><a href="{{ url('/aide') }}">Besoin d'aide</a></th>
                    <th scope="col"><a href="{{ url('/politique-confidentialite') }}">Politique de confidentialite</a></th>

                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><a href=#>Mentions légales</a></td>
                    <td><a href="{{ url('/contact') }}">Nous contacter</a></td>
                    <td><a href="{{ url('/politique-cookies') }}">Politique de cookies</a></td>

                </tr>
            </tbody>
        </table>
    </div>
</footer>

<style>


#tarteaucitronRoot, #tarteaucitronManager {
    z-index: 2147483647 !important; /* Le maximum possible en CSS */
    position: fixed !important;
}




    .site-footer {
        background-color: #333;
        color: white;
        padding: 40px 0;
        margin-top: 50px;
    }

    .site-footer .container {
        max-width: 1200px;
        margin: 0 auto;
        text-align: center;
    }

    .site-footer table {
        margin-top: 20px;
        text-align: center;
        /* Centre le texte dans les cellules */
    }

    /* Correction du sélecteur (thead au lieu de .thead) */
    thead {
        color: #ddd;
        font-weight: bold;
        font-size: 1.1em;
    }

    td,
    th {
        padding: 10px;
        /* Ajoute un peu d'espace dans les cellules */
        color: #ddd;

    }



    .footer-links a {
        color: #ddd;
        margin: 0 10px;
        text-decoration: none;
    }

    #botmanWidgetRoot div {
  
    bottom: 30px !important;
}

</style>






<script type="text/javascript">
    var tarteaucitronForceLanguage = 'fr';
</script>

<script>

    tarteaucitron.init({
    "privacyUrl": "/politique-confidentialite", 
        "orientation": "bottom",
        "groupServices": false,
        "showAlertSmall": false,
        "cookieslist": false,
        "closePopup": false,
        "showIcon": true,
        "iconPosition": "BottomRight",
        "adblocker": false,
        "DenyAllCta" : true,
        "AcceptAllCta" : true,
        "highPrivacy": true,
        "handleBrowserRequests": false,
        "removeCredit": false,
        "moreInfoLink": true,
        "useExternalCss": false,
    "readmoreLink": "/politique-confidentialite" 
        }); 

    tarteaucitron.user.gtagUa = 'UA-000000-1'; 
    tarteaucitron.user.gtagMore = function () {  };
    (tarteaucitron.job = tarteaucitron.job || []).push('gtag');

    (tarteaucitron.job = tarteaucitron.job || []).push('youtube');

    tarteaucitron.user.googlemapsKey = 'API KEY';
(tarteaucitron.job = tarteaucitron.job || []).push('googlemaps');

</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('searchForm');
        const input = document.getElementById('searchInput');

        form.addEventListener('submit', function (e) {
            if (input.value.trim() === '') {
                e.preventDefault();
            }
        });
    });


</script>

<script>

    var botmanWidget = {
        aboutText: 'VéloBot',
        introMessage: "👋 Bonjour ! Je suis VéloBot. Posez-moi vos questions sur nos vélos et accessoires ! Commencez par un simple bonjour !",
        title: 'VéloBot',
        mainColor: '#FF0000',
        bubbleBackground: '#FF0000',
        headerTextColor: '#fff',
        bubbleAvatarUrl: '', // URL de ton logo si tu veux
        desktopHeight: 450,
        desktopWidth: 370,
        mobileHeight: '100%',
        mobileWidth: '100%',
        frameEndpoint: '/botman/chat',
        chatServer: '/botman',
        userId: null, // Auto-généré
        alwaysUseFloatingButton: false,
        displayMessageTime: true,
        requestTimeout: 60000,
    };
</script>
<script src='https://cdn.jsdelivr.net/npm/botman-web-widget@0/build/js/widget.js'></script>

</html>
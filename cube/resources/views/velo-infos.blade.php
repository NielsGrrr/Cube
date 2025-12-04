<link rel="stylesheet" type="text/css" href="{{asset('css/styleInfosVelo.css')}}"/>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,700;0,800;0,900;1,800;1,900&display=swap" rel="stylesheet">
<div>
    {{-- BADGES --}}
    <div class="badgeRow">
        @if($infos->millesime->annee == (now()->year + 1))
            <p id="badgeNew">NOUVEAU</p> 
        @endif       
        <p id="badgeSeason">SAISON {{$infos->millesime->annee}}</p>
    </div>

    {{-- TITRES --}}
    <div class="productHeader">
        <h1>{{$infos->nomarticle}}</h1>
    </div>

    {{-- REF | POIDS | MATERIAU CADRE --}}
    <div class="specsRow">
        <p>Référence : {{$infos->reference}}</p>
        <p class="separateur">|</p>
        <p>Poids : {{$infos->poids}} kg</p>
        <p class="separateur">|</p>
        <p>Matériau du cadre : {{$infos->cadre->nommateriau}}</p>
    </div>

    {{-- TAILLES --}}
    <div class="sizeSection">
        <div class="sizeHeader">
            <h3>TAILLE</h3>
            <a href="#">QUELLE EST MA TAILLE DE CADRE ?</a>
        </div>
        <div id="sizeButtons">
            @foreach($infos->tailles->unique('idtaille') as $taille)
                <label class="sizeOption">
                    <input type="radio" name="idTaille" value="{{$taille->idtaille}}" form="formAddPanier" required>
                    <p>{{$taille->libelletaille}}</p>
                </label>
            @endforeach
        </div>
    </div>

    {{-- PRIX --}}
    <div class="priceSection">
        <p class="price">{{number_format($infos->prix, 2, ',', ' ')}} € TTC</p>
    </div>

    <hr>

    {{-- DISPONIBILITE --}}
    <div id="dispoSection">
        <div>
            @if($infos->disponibiliteenligne)
                <span>Disponible en ligne</span>             
            @else
                <span>Indisponible en ligne</span>
            @endif
        </div>
        <div>
            @if($infos->magasins->isNotEmpty())
                <span>Disponible en magasin</span>
            @else
                <span>Indisponible en magasin</span>
            @endif
        </div>
    </div>

    <hr>

    {{-- AJOUTER AU PANIER ET VOIR DISPOS MAGASIN --}}
    <div class="actionButtons">
        @if($infos->disponibiliteenligne)
            <form id="formAddPanier" action="{{ route('panier.addVelo') }}" method="POST">
                @csrf
                <input type="hidden" name="idarticle" value="{{ $infos->idarticle}}">
                <input type="hidden" name="idCouleur" value="{{ $infos->idcouleur}}">
                <button type="submit" class="panierAndDispoButton" id="blackButton">AJOUTER AU PANIER</button>
            </form>
        @endif

        <button class="panierAndDispoButton" id="whiteButton">
            VOIR LES DISPONIBILITÉS 
        </button>
    </div>

    <hr>

    {{-- CADRES, COULEURS ET BATTERIES --}}
    <div id="varianteSection">
        <h3>CE VÉLO EXISTE ÉGALEMENT EN :</h3>
        <div class="row" id="cadreRow">
            <span>VARIANTE CADRE</span>
            <div id="cadreButtonsContainer">
                @if($infos->cadres->isNotEmpty())
                    @foreach($infos->cadres->unique('idmateriau') as $cadre)
                        <button type="radio" class="cadreButton">
                            {{$cadre->formecadre}}
                        </button>
                    @endforeach
                @else
                    <button type="radio" class="cadreButton">
                        {{$infos->cadre->formecadre}}
                    </button>
                @endif
            </div>
        </div>
        <div class="row" id="colorRow">
            <span>COULEUR</span>
            <div id="colorButtonsContainer">
                @if($infos->couleurs->isNotEmpty())
                    @foreach($infos->couleurs as $couleur)
                        <label class="colorOption" title="{{ $couleur->nomcouleur ?? ''}}">
                            <input type="radio" name="idCouleur" value="{{ $couleur->idcouleur }}" form="formAddPanier" required>
                            <span class="colorCircle" style="background-color: {{ $couleur->codehexacouleur }};"></span>
                        </label>
                    @endforeach
                @elseif($infos->couleur)
                    <label class="colorOption single">
                        <input type="radio" name="idCouleur" value="{{ $infos->couleur->idcouleur }}" form="formAddPanier" checked>
                        <span class="colorCircle" style="background-color: {{ $infos->couleur->codehexacouleur }};"></span>
                    </label>
                @endif
            </div>
        </div>
        @if($infos->batteries->isNotEmpty())
            <div class="row" id="batterieRow">
                <span>BATTERIE</span>
                @foreach($infos->batteries as $batterie)
                    {{$batterie->taillebatterie}} Wh
                @endforeach
            </div>
        @endif
    </div>
</div>

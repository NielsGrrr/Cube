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
        <p>Référence : <span id="productRef">{{$infos->reference}}</span></p>
        <p class="separateur">|</p>
        <p>Poids : {{$infos->poids}} kg</p>
        <p class="separateur">|</p>
        <p>Matériau du cadre : {{$infos->cadre->nommateriau}}</p>
    </div>

    {{-- TAILLES --}}
    <div class="sizeSection">
        <div class="sizeHeader">
            <h3>TAILLE</h3>
            <a href="#calculateurTailleContainer" class="scroll-Link">QUELLE EST MA TAILLE DE CADRE ?</a>
        </div>
        <div id="sizeButtons">
            @foreach($infos->tailles->unique('idtaille') as $taille)
                <label class="sizeOption">
                    <input type="radio" name="idTaille" value="{{$taille->idtaille}}" form="formAddPanier" required {{ $infos->idtaille == $taille->idtaille ? 'checked' : '' }}>
                    <p>{{$taille->libelletaille}}</p>
                </label>
            @endforeach
        </div>
    </div>

    {{-- PRIX --}}
    <div class="priceSection">
        <p class="price" id="productPrice">{{number_format($infos->prix, 2, ',', ' ')}} € TTC</p>
    </div>

    <hr>

    {{-- DISPONIBILITE --}}
    <div id="dispoSection">
        <div class="dispoRow">
            @if($infos->disponibiliteenligne)
                <span class="textGreen">● Disponible en ligne </span>
                
                <x-infobulle tooltip="Ce vélo est disponible à la vente sur notre site web !"/>
            @else
                <span class="textRed">● Indisponible en ligne</span>

                <x-infobulle tooltip="Ce vélo n'est pas disponible à la vente sur notre site web."/>
            @endif
        </div>
        <div class="dispoRow">
            @if($infos->magasins->isNotEmpty())
                <span class="textGreen">● Disponible en magasin</span>

                <x-infobulle tooltip="Ce vélo est disponible à la vente dans au moins un de nos magasins partenaires !"/>
            @else
                <span class="textRed">● Indisponible en magasin</span>

                <x-infobulle tooltip="Ce vélo n'est disponible à la vente dans aucun de nos magasins partenaires."/>
            @endif
        </div>
    </div>

    <hr>

    {{-- AJOUTER AU PANIER ET VOIR DISPOS MAGASIN --}}
    <div class="actionButtons">
        <form id="formAddPanier" action="{{ route('panier.addVelo') }}" method="POST">
            @csrf
            <input id="inputIdArticle" type="hidden" name="idarticle" value="{{ $infos->idarticle}}">
            <input type="hidden" name="idCouleur" value="{{ $infos->idcouleur}}">
            
            <button type="submit" 
                    class="panierAndDispoButton" 
                    id="blackButton"
                    @if(!$infos->disponibiliteenligne || $infos->qtestock <= 0) 
                        disabled 
                        style="opacity: 0.5; cursor: not-allowed;"
                    @endif>
                @if(!$infos->disponibiliteenligne || $infos->qtestock <= 0)
                    RUPTURE DE STOCK
                @else
                    AJOUTER AU PANIER
                @endif
            </button>
        </form>

        <button class="panierAndDispoButton" id="whiteButton" type="button">
            VOIR LES DISPONIBILITÉS
        </button>
    </div>

    @if(session('produitAdd'))
        <div class="popup-validation">
            <p>{{ session('produitAdd') }}</p>
            <div class="popup-actions">
                <a href="{{ route('panier.index') }}" class="btn-link">Voir le panier</a>
                <a href="#" onclick="this.parentElement.parentElement.style.display='none'; return false;" class="btn-close">Continuer</a>
            </div>
        </div>
    @endif

    <hr>

    {{-- CADRES, COULEURS ET BATTERIES --}}
    <div id="varianteSection">
        <h3>CE VÉLO EXISTE ÉGALEMENT EN :</h3>
        <div class="row" id="cadreRow">
            <span>VARIANTE CADRE</span>
            <div id="cadreButtonsContainer">
                @if($infos->cadres->isNotEmpty())
                    @foreach($infos->cadres->unique('idmateriau') as $cadre)
                        <label class="cadreOption">
                            <input type="radio" name="idMateriau" value="{{$cadre->idmateriau}}" form="formAddPanier" required {{ $infos->idmateriau == $cadre->idmateriau ? 'checked' : '' }}>
                            <div class="cadreVisuel">{{$cadre->formecadre}}</div>
                        </label>
                    @endforeach
                @endif
            </div>
        </div>
        <div class="row" id="colorRow">
            <span>COULEUR</span>
            <div id="colorButtonsContainer">
                @if($infos->couleurs->isNotEmpty())
                    @foreach($infos->couleurs as $couleur)
                        <label class="colorOption" title="{{ $couleur->nomcouleur ?? ''}}">
                            <input type="radio" name="idCouleur" value="{{ $couleur->idcouleur }}" form="formAddPanier" required {{ $infos->idcouleur == $couleur->idcouleur ? 'checked' : '' }}>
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
                <div class="batterieButtons">
                    @foreach($infos->batteries as $batterie)
                        <label class="batterieOption">
                            <input type="radio" name="idBatterie" value="{{$batterie->idbatterie}}" form="formAddPanier" required {{ $infos->idbatterie == $batterie->idbatterie ? 'checked' : '' }}>
                            <p>{{$batterie->taillebatterie}} Wh</p>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- ACCESSOIRES CORRESPONDANTS --}}
    @if($infos->accessoires->isNotEmpty())
        <hr>

        <div class="accessoireSection">
            <h3>COMPLÉTER VOTRE ÉQUIPEMENT</h3>

            <div class="accessoiresGrid">
                @foreach($infos->accessoires as $accessoire)
                    <div class="accessoireCard">
                        <div class="accessoireImage">
                            @if($accessoire->article && $accessoire->article->photos->isNotEmpty())
                                @php $premierePhoto = $accessoire->article->photos->first(); @endphp
                                <img src="{{ asset('img/' . trim($premierePhoto->lienphoto)) }}" alt="{{ $accessoire->nomarticle }}">
                            @else
                                <img src="{{ asset('img/default-placeholder.jpg') }}" alt="{{ $accessoire->nomarticle }}">
                            @endif
                        </div>
                        <div class="accessoireInfos">
                            <a href="#" class="accessoireName">{{$accessoire->nomarticle}}</a>
                            <span class="accessoirePrice">+ {{ number_format($accessoire->prix, 2, ',', ' ') }} €</span>
                            <a href="{{ route('accessoire.view', ['id' => $accessoire->idarticle]) }}" class="accessoireButton">VOIR LE PRODUIT</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const veloVariations = @json($variantes);

        const refDisplay = document.getElementById('productRef');
        const priceDisplay = document.getElementById('productPrice');
        const inputIdArticle = document.getElementById('inputIdArticle');

        const radiosTaille = document.querySelectorAll('input[name="idTaille"]');
        const radiosCouleur = document.querySelectorAll('input[name="idCouleur"]');
        const radiosMateriau = document.querySelectorAll('input[name="idMateriau"]');

        function updateBikeInfo() {
            const selectedTaille = document.querySelector('input[name="idTaille"]:checked')?.value;
            const selectedCouleur = document.querySelector('input[name="idCouleur"]:checked')?.value;
            const selectedMateriau = document.querySelector('input[name="idMateriau"]:checked')?.value;

            const foundBike = veloVariations.find(v =>
                v.idtaille == selectedTaille &&
                v.idcouleur == selectedCouleur &&
                (!selectedMateriau || v.idmateriau == selectedMateriau)
            );

            if(foundBike) {
                if(refDisplay) refDisplay.textContent = foundBike.reference;

                if(priceDisplay) {
                    let prixFormate = new Intl.NumberFormat('fr-FR', {style: 'currency', currency: 'EUR'}).format(foundBike.prix);

                    priceDisplay.textContent = prixFormate + ' TTC';
                }

                if(inputIdArticle) inputIdArticle.value = foundBike.idarticle;

                const btnPanier = document.getElementById('blackButton');

                if(btnPanier) {
                    if(foundBike.qtestock > 0 && foundBike.disponibiliteenligne == 1) {
                        btnPanier.disabled = false;
                        btnPanier.textContent = 'AJOUTER AU PANIER';
                        btnPanier.style.opacity = '1';
                        btnPanier.style.cursor = 'pointer';
                    } else {
                        btnPanier.disabled = true;
                        btnPanier.textContent = 'RUPTURE DE STOCK';
                        btnPanier.style.opacity = '0.5';
                    }
                }
            }
        }
        
        radiosTaille.forEach(r => r.addEventListener('change', updateBikeInfo));
        radiosCouleur.forEach(r => r.addEventListener('change', updateBikeInfo));
        radiosMateriau.forEach(r => r.addEventListener('change', updateBikeInfo));
    });
</script>

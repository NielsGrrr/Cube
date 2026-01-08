<link rel="stylesheet" type="text/css" href="{{asset('css/styleInfosAccessoire.css')}}"/>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,700;0,800;0,900;1,800;1,900&display=swap" rel="stylesheet">
<div>
    {{-- TITRE --}}
    <div class="accessoireHeader">
        <h1>{{$infos->nomarticle}}</h2>
    </div>

    {{-- REFERENCE --}}
    <div class="specsRow">
        <p>Référence : {{$infos->reference}}</p>
        <p class="separateur">|</p>
        <p>Poids : {{$infos->poids}} g</p>
    </div>

    {{-- PRIX --}}
    <div class="priceRow">
        <p class="price">{{number_format($infos->prix, 2, ',', ' ')}} € TTC</p>
    </div>

    <hr>

    {{-- AJOUTER AU PANIER --}}
    <div class="actionButtons">
        @if($infos->disponibiliteenligne and $infos->qtestock > 0)
            <form id="formAddPanier" action="{{ route('panier.addVelo') }}" method="POST">
                @csrf
                <input type="hidden" name="idarticle" value="{{ $infos->idarticle}}">
                <button type="submit" class="panierAndDispoButton" id="blackButton">AJOUTER AU PANIER</button>
            </form>
        @endif
    </div>


</div>

@if(session('produitAdd'))
    <div class="popup-validation">
        <p>✅ {{ session('produitAdd') }}</p>
        <div class="popup-actions">
            <a href="{{ route('panier.index') }}" class="btn-link">Voir le panier</a>
            <a href="#" onclick="this.parentElement.parentElement.style.display='none'; return false;" class="btn-close">Continuer</a>
        </div>
    </div>
@endif
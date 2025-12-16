<link rel="stylesheet" type="text/css" href="{{asset('css/styleAccessoiresSimilaires.css')}}"/>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,700;0,800;0,900;1,800;1,900&display=swap" rel="stylesheet">

@if($accessoiresSimilaires->isNotEmpty())
    <h2>ARTICLES SIMILAIRES</h2>

    <div class="similaireGrid">
        @foreach($accessoiresSimilaires as $similaire)
            <div class="similaireCard">
                {{-- IMAGE --}}
                <div class="similaireImage">
                    @if($similaire->article && $similaire->article->photos->isNotEmpty())
                        <img src="{{ asset('img/' . trim($similaire->article->photos->first()->lienphoto)) }}" alt="{{ $similaire->nomarticle }}">
                    @else
                        <img src="#" alt="Image non disponible">
                    @endif
                </div>

                {{-- INFOS --}}
                <div class="similaireInfos">
                    <h3 class="similaireTitle">{{ $similaire->nomarticle}}</h3>

                    <p class="similairePrice">{{ number_format($similaire->prix, 2, ',', ' ') }} €</p>
                </div>

                {{-- BOUTON --}}
                <a href="{{url('/detailAccessoire/' . $similaire->idarticle) }}" class="similaireButton">
                   <span>Voir le produit</span>
                </a>
            </div>
        @endforeach
    </div>
@endif
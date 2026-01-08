
@extends('layouts.app')

<link rel="stylesheet" href="{{asset('css/stylePanier.css')}}">


@section('content')
    <div id="divPanier">
        <div class="sDivPanier">
            <h1>Votre Panier</h1>

            @if(count($panier) == 0)
                <div>
                    <p>Votre panier est vide.</p>
                </div>
            @else
                <div id="divListeArticles">
                    @foreach($panier as $item)
                        <div class="divArticle">
                            
                            <div class="divImg">
                                <img>
                            </div>
                            <div class="divInfoArticle">
                                <p id="titreArticle">{{ $item['article']->nomarticle }}</p>
                                <p id="prixArticle">{{ $item['article']->prix }}€ / unité</p>
                                <p class="clair">Réf : {{ $item['article']->reference }}</p>
                                @if($item['taille'])
                                    <p class="clair">Taille : {{ $item['taille']->libelletaille }}</p>
                                @endif

                                <form action="{{ route('panier.supprimer', [$item['article']->idarticle, 'idCouleur' => $item['couleur']?->idcouleur ?? 0, 'idTaille'  => $item['taille'] ? $item['taille']->idtaille : 0]) }}" method="POST">
                                    @csrf
                                    <button>Supprimer</button>
                                </form>

                            </div>

                            <div class="divQuantiteTotal">
                                <div class="divQte">
                                    <form action="{{ route('panier.moins', [$item['article']->idarticle, 'idCouleur' => $item['couleur']?->idcouleur ?? 0, 'idTaille'  => $item['taille'] ? $item['taille']->idtaille : 0]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="butQuantite">-</button>
                                    </form>

                                    <p>{{ $item['quantite'] }}</p>

                                    <form action="{{ route('panier.plus', [$item['article']->idarticle, 'idCouleur' => $item['couleur']?->idcouleur ?? 0, 'idTaille'  => $item['taille'] ? $item['taille']->idtaille : 0]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="butQuantite">+</button>
                                    </form>
                                </div>
                                <p id="totArticle">Total : {{ $item['quantite'] * $item['article']->prix }}€ TTC</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="divRecap">
            <div class="sDivPanier">
                <div>
                    <h1>Récapitulatif</h1>
                <div>
                    <div class="ligneRecap">
                        <h2>Panier</h2>
                        <p>{{$prixTotal }} €</p> 
                    </div>
                    <div class="ligneRecap">
                        <h2 style="white-space: nowrap; display: flex; align-items: center;">
                            Remise
                            <x-infobulle style="display: inline-block;" tooltip="La remise est calculée à partir du code promo sélectionné"/>
                        </h2>
                        <p>{{ $remise }} €</p>
                    </div>
                    <div class="ligneRecap">
                        
                        <h2 style="white-space: nowrap; display: flex; align-items: center;">
                            Livraison
                            <x-infobulle style="display: inline-block;" tooltip="Frais de port calculés à partir de la valeur de votre panier (offerts dès 50€)"/>
                        </h2>
                        <p>{{$fraisLivraison}} €</p>
                    </div>
                    <div class="ligneRecap total">
                        <h2>Total TTC</h2>
                        <p>{{$prixTotal + $fraisLivraison - $remise}} €</p>
                    </div>
                </div>
                @if($prixTotal > 0)
                    @auth
                        <a href="{{ route('paiement.index') }}" id="butValid">Valider panier</a>
                    @else
                        <a href="{{ route('login') }}" id="butValid">Se connecter pour valider le panier</a>
                    @endauth
                @endif
                </div>
            </div>
            
            <div class="sDivPanier">
                <h1 style="white-space: nowrap; display: flex; align-items: center;">
                    Code promo 
                    <x-infobulle style="display: inline-block;" tooltip="Un code promo offre une remise sur votre panier (non cumulable)"/>
                </h1>
                <div>
                    <form action="{{ route('panier.codepromo') }}" method="POST">
                        @csrf
                        <input type="text" name="codepromo" placeholder="Entrez votre code promo">
                        <button type="submit">Appliquer</button>
                    </form>
                    @if (session('errPromo'))
                        <div style="color: red; margin-top: 5px;">
                            <p>Le code promo est invalide ou un code promo plus intéressant est déjà validé</p>
                        </div>
                    @endif
                    @if (session('validPromo'))
                        <div style="color: green; margin-top: 5px;">
                                <p>Le code promo est appliqué</p>
                        </div>
                    @endif
                </div>
            
            </div>
        </div>
        
    </div>
@endsection
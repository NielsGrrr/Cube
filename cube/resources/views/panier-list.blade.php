

@extends('layouts.app')


<link rel="stylesheet" href="{{asset('css/stylePanier.css')}}">

@section('content')
    <div class="container">
        <h1>Votre Panier</h1>

        @if(count($panier) == 0)
            <div class="empty-cart">
                <p>Votre panier est vide.</p>
            </div>
        @else
            <div class="panier-liste">
                @foreach($panier as $item)
                    <div class="articleBox">
                        
                        <div class="product-img">
                            <img>
                        </div>

                        <div class="infoArticlePanier">
                            <span class="titre">{{ $item['article']->nomarticle }}</span>
                            <span class="prix-unitaire">{{ $item['article']->prix }}€ / unité</span>
                            <span class="meta">Réf : {{ $item['article']->reference }}</span>
                            <span class="meta">Taille : {{ $item['taille']->libelletaille }}</span>
                        </div>

                        <div class="quantiteTotal">
    
                            <div class="qty-selector">
                                
                                <form action="{{ route('panier.moins', $item['article']->idarticle) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-qty">-</button>
                                </form>

                                <span class="qty-number">{{ $item['quantite'] }}</span>

                                <form action="{{ route('panier.plus', $item['article']->idarticle) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-qty">+</button>
                                </form>
                                
                            </div>

                            <span class="total-price">Total : {{ $item['quantite'] * $item['article']->prix }}€ TTC</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

@endsection
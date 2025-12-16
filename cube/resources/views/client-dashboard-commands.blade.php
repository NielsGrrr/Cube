@extends('layouts.dashboard')

@section('dashboard-content')
<div class="commandes-container">
    
    <h1 class="dashboard-title">MES COMMANDES</h1>
    @if($client->commandes->isNotEmpty())
        <div class="orders-list">
            @foreach ($client->commandes as $commande)
                @if($commande->nometat != 'archivée')
                    
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-info">
                                <span class="order-ref">COMMANDE N°{{ $commande->idcommande }}</span>
                                <span class="order-date">{{ \Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y') }}</span>
                            </div>
                            
                            <div class="order-status-wrapper">
                                <span class="order-status status-{{ Str::slug($commande->nometat) }}">
                                    {{ $commande->nometat }}
                                </span>
                            </div>

                            <div class="order-total">
                                @php
                                    $totalCommande = 0;
                                    foreach($commande->articles as $art) {
                                        $totalCommande += $art->prix * $art->pivot->qtecommande;
                                    }
                                @endphp
                                <span>TOTAL : {{ number_format($totalCommande, 2, ',', ' ') }} €</span>
                            </div>

                            <button class="btn-toggle-details" type="button" onclick="toggleDetails('details-{{ $commande->idcommande }}')">
                                Voir le détail
                            </button>
                        </div>

                        <div id="details-{{ $commande->idcommande }}" class="order-details" style="display: none;">
                            <div class="details-content">
                                <table class="table-details">
                                    <thead>
                                        <tr>
                                            <th>ARTICLE</th>
                                            <th>PRIX UNITAIRE</th>
                                            <th>QUANTITÉ</th>
                                            <th class="text-right">TOTAL</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($commande->articles as $article)
                                            <tr>
                                                <td class="col-article">
                                                    <strong>{{ $article->nomarticle }}</strong>
                                                </td>
                                                <td>{{ number_format($article->prix, 2, ',', ' ') }} €</td>
                                                <td>x {{ $article->pivot->qtecommande }}</td>
                                                <td class="text-right font-bold">
                                                    {{ number_format($article->prix * $article->pivot->qtecommande, 2, ',', ' ') }} €
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                
                                <div class="order-footer">
                                    <p>Adresse de livraison : <strong>{{ $commande->nommagasin ?? 'Domicile' }}</strong></p>
                                    <a href="{{ url('/contact') }}" class="link-sav">Un problème avec cette commande ?</a>
                                </div>
                            </div>
                        </div>
                    </div>

                @endif
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <p>Vous n'avez pas encore passé de commande.</p>
            <a href="{{ url('/Vélos') }}" class="btn-primary">DÉCOUVRIR NOS VÉLOS</a>
        </div>
    @endif
</div>


@endsection
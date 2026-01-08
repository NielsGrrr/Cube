@extends('layouts.dashboard')

@section('dashboard-content')
    <div class="commandes-container">

        <h1 class="dashboard-title">MES COMMANDES</h1>

        {{-- On vérifie si la collection de commandes n'est pas vide --}}
        @if($client->commandes->isNotEmpty())
            <div class="orders-list">
                @foreach ($client->commandes as $commande)
                    {{-- Accès via la relation : $commande->etat --}}
                    @if(optional($commande->etat)->nometat != 'archivée')

                        <div class="order-card">
                            <div class="order-header">
                                <div class="order-info">
                                    <span class="order-ref">COMMANDE N°{{ $commande->idcommande }}</span>
                                    <span class="order-date">
                                        {{-- On suppose que la date est "created_at" ou "date_commande" sur le modèle --}}
                                        {{ \Carbon\Carbon::parse($commande->created_at ?? $commande->date_commande)->format('d/m/Y') }}
                                    </span>
                                </div>

                                <div class="order-status-wrapper">
                                    {{-- On récupère le nom via la relation ETAT --}}
                                    @php $nomEtat = optional($commande->etat)->nometat ?? 'Inconnu'; @endphp

                                    <span class="order-status status-{{ Str::slug($nomEtat) }}">
                                        {{ ucfirst($nomEtat) }}
                                    </span>
                                </div>

                                <div class="order-total">
                                    @php
                                        $totalCommande = 0;
                                        // Calcul via la collection d'articles chargée par Eloquent
                                        foreach ($commande->articles as $art) {
                                            $totalCommande += $art->prix * $art->pivot->qtepanier;
                                        }
                                    @endphp
                                    <span>TOTAL : <strong>{{ number_format($totalCommande, 2, ',', ' ') }} €</strong></span>
                                </div>

                               <a href="{{ route('commande.show', $commande->idcommande) }}" class="btn btn-primary">
                                    Voir le détail
                                </a>
                            </div>

                            {{-- DÉTAILS DÉROULANTS --}}
                            <div id="details-{{ $commande->idcommande }}" class="order-details" style="display: none;">
                                <div class="details-content">
                                    <table class="table-details">
                                        <thead>
                                            <tr>
                                                <th>ARTICLE</th>
                                                <th>PRIX UNITAIRE</th>
                                                <th>QUANTITÉ</th>
                                                <th>TOTAL</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($commande->articles as $article)
                                                <tr>
                                                    <td class="col-article">
                                                        <strong>{{ $article->nomarticle }}</strong>
                                                    </td>
                                                    <td>{{ number_format($article->prix, 2, ',', ' ') }} €</td>
                                                    <td>{{ $article->pivot->qtepanier }}</td>
                                                    <td>
                                                        {{ number_format($article->prix * $article->pivot->qtepanier, 2, ',', ' ') }} €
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
            {{-- CAS VIDE --}}
            <div class="empty-state">
                <p>Vous n'avez pas encore passé de commande.</p>
                <a href="{{ url('/Velos') }}" class="btn-primary">DÉCOUVRIR NOS VÉLOS</a>
            </div>
        @endif
    </div>

    <script>
        function toggleDetails(id) {
            var element = document.getElementById(id);
            if (element.style.display === "none") {
                element.style.display = "block";
            } else {
                element.style.display = "none";
            }
        }
    </script>

    <style>
        /* CSS Minimal pour que ça ressemble à quelque chose si le fichier CSS n'est pas chargé */
        .order-card {
            border: 1px solid #e5e5e5;
            padding: 20px;
            margin-bottom: 20px;
            background: #fff;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .order-info {
            display: flex;
            flex-direction: column;
        }

        .order-ref {
            font-weight: 900;
            font-size: 1.1rem;
            font-style: italic;
            color: var(--cube-black, #000);
        }

        .order-date {
            font-size: 0.9rem;
            color: #666;
        }

        .order-status {
            padding: 5px 12px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            background: #eee;
            color: #333;
        }

        .status-validee {
            background: #d1fae5;
            color: #065f46;
        }

        /* Vert */
        .status-en-prepa {
            background: #fff7ed;
            color: #9a3412;
        }

        /* Orange */
        .status-expediee {
            background: #e0f2fe;
            color: #075985;
        }

        /* Bleu */
        .status-annulee {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* Rouge */

        .table-details {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .table-details th {
            text-align: left;
            background: #f9f9f9;
            padding: 10px;
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .table-details td {
            padding: 12px 10px;
            border-bottom: 1px solid #eee;
        }

        .text-right {
            text-align: right;
        }

        .btn-toggle-details {
            background: transparent;
            border: 2px solid #000;
            padding: 8px 20px;
            text-transform: uppercase;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-toggle-details:hover {
            background: #000;
            color: #fff;
        }
    </style>
@endsection
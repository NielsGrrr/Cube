@extends('admin.dashboard-admin')

@section('admin-main')

    {{-- En-tête : Titre + Bouton d'ajout --}}
    <div class="page-header">
        <h1 class="page-title">Gestion des Accessoires</h1>
        
        {{-- Lien vers la création d'accessoire --}}
        <a href="{{ url('/admin/accessoires/ajouter') }}" class="btn-primary">
            <span>+</span> Ajouter un nouvel accessoire
        </a>
    </div>

    {{-- Tableau des accessoires --}}
    <div class="table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 80px;">Image</th>
                    <th>Nom de l'accessoire</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($accessoires as $accessoire)
                    <tr>
                        {{-- Image --}}
                        <td>
                            @if($accessoire->image)
                                <img src="{{ asset($accessoire->image) }}" alt="Accessoire" class="table-img">
                            @else
                                {{-- Placeholder si pas d'image --}}
                                <div class="table-img" style="display: flex; align-items: center; justify-content: center; color: #9ca3af; background-color: #e5e7eb; border-radius: 6px;">No img</div>
                            @endif
                        </td>

                        {{-- Nom de l'article --}}
                        <td>
                            <div style="font-weight: 700; font-size: 1rem;">{{ $accessoire->nomarticle }}</div>
                        </td>

                        {{-- Prix --}}
                        <td style="font-weight: 600;">
                            {{ number_format($accessoire->prix, 2, ',', ' ') }} €
                        </td>

                        {{-- Stock avec les badges de couleur (défini dans admin.css) --}}
                        <td>
                            @if($accessoire->qtestock > 5)
                                <span class="badge badge-success">{{ $accessoire->qtestock }} en stock</span>
                            @elseif($accessoire->qtestock > 0)
                                <span class="badge badge-warning">Plus que {{ $accessoire->qtestock }}</span>
                            @else
                                <span class="badge badge-danger">Rupture</span>
                            @endif
                        </td>

                        {{-- Actions (Éditer / Supprimer) --}}
                        <td style="text-align: right;">
                            {{-- Remplacez le # par la route d'édition réelle plus tard, ex: route('admin.accessoires.edit', $accessoire->id) --}}
                            <a href="{{ url('/admin/accessoires/' . $accessoire->idarticle . '/edit') }}" class="action-btn">Éditer</a>
                            <a href="#" class="action-btn" style="color: #ef4444;">Supprimer</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        {{-- Message si la liste est vide --}}
        @if($accessoires->isEmpty())
            <div style="padding: 40px; text-align: center; color: #6b7280;">
                Aucun accessoire trouvé. Commencez par en ajouter un !
            </div>
        @endif
    </div>

@endsection
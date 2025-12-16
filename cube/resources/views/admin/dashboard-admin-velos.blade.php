@extends('admin.dashboard-admin')

@section('admin-main')

    {{-- En-tête : Titre + Bouton d'ajout --}}
    <div class="page-header">
        <h1 class="page-title">Gestion des Vélos</h1>
        
        {{-- Le bouton appelle une route pour créer (ou ouvre une modale) --}}
        <a href="{{ url('/admin/velos/create') }}" class="btn-primary">
            <span>+</span> Ajouter un nouveau vélo
        </a>
    </div>

    {{-- Tableau des vélos --}}
    <div class="table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 80px;">Image</th>
                    <th>Modèle</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($velos as $velo)
                    <tr>
                        {{-- Image --}}
                        <td>
                            @if($velo->image)
                                <img src="{{ asset($velo->image) }}" alt="Velo" class="table-img">
                            @else
                                <div class="table-img" style="display: flex; align-items: center; justify-content: center; color: #9ca3af;">No img</div>
                            @endif
                        </td>

                        {{-- Nom et Description --}}
                        <td>
                            <div style="font-weight: 700; font-size: 1rem;">{{ $velo->nomarticle }}</div>
                        </td>

                        {{-- Prix --}}
                        <td style="font-weight: 600;">
                            {{ number_format($velo->prix, 2, ',', ' ') }} €
                        </td>

                        {{-- Stock avec condition de couleur --}}
                        <td>
                            @if($velo->stock > 5)
                                <span class="badge badge-success">{{ $velo->stock }} en stock</span>
                            @elseif($velo->stock > 0)
                                <span class="badge badge-warning">Plus que {{ $velo->stock }}</span>
                            @else
                                <span class="badge badge-danger">Rupture</span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td style="text-align: right;">
                            <a href="#" class="action-btn">Éditer</a>
                            {{-- Tu pourras transformer ceci en formulaire DELETE plus tard --}}
                            <a href="#" class="action-btn" style="color: #ef4444;">Supprimer</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        {{-- Si aucun vélo n'existe --}}
        @if($velos->isEmpty())
            <div style="padding: 40px; text-align: center; color: #6b7280;">
                Aucun vélo trouvé. Commencez par en ajouter un !
            </div>
        @endif
    </div>

@endsection
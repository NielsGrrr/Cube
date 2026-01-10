@extends('admin.dashboard-admin')

@section('admin-main')

    {{-- En-tête : Titre + Bouton d'ajout --}}
    <div class="page-header">
        <h1 class="page-title">Gestion des Vélos</h1>

        <a href="{{ url('/admin/velos/ajouter') }}" class="btn-primary">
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
                        {{-- Image (Public/img) --}}
                        <td>
                            @if($velo->article && $velo->article->photos->isNotEmpty())
                                {{-- On ajoute le dossier 'img/' devant le nom du fichier --}}
                                @php
                                    $image = null;
                                @endphp
                                @foreach($velo->article->photos as $photo)
                                    @if($photo->positionphoto == 1)
                                        @php
                                            $image = $photo->lienphoto;
                                        @endphp
                                    @endif
                                @endforeach

                                <img src="{{ asset('img/' . $image) }}" 
                                     class="table-img" 
                                     alt="Velo">
                            @else
                                <div style="width: 50px; height: 50px; background: #f3f4f6; color: #9ca3af; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; border-radius: 6px;">
                                    No IMG
                                </div>
                            @endif
                        </td>

                        {{-- Nom --}}
                        <td>
                            <div style="font-weight: 700; font-size: 1rem;">{{ $velo->nomarticle }}</div>
                            <div style="font-size: 0.85rem; color: #666;">Ref: {{ $velo->article->reference ?? 'N/A' }}</div>
                        </td>

                        {{-- Prix --}}
                        <td style="font-weight: 600;">
                            {{ number_format($velo->prix, 2, ',', ' ') }} €
                        </td>

                        {{-- Stock --}}
                        <td>
                            @if($velo->qtestock > 20)
                                <span class="badge badge-success">{{ $velo->qtestock }} en stock</span>
                            @elseif($velo->qtestock > 0)
                                <span class="badge badge-warning">Plus que {{ $velo->qtestock }}</span>
                            @else
                                <span class="badge badge-danger">Rupture</span>
                            @endif
                        </td>

                        {{-- Actions (Éditer / Supprimer) --}}
                        <td>
                            <div class="actions-cell">
                                {{-- Lien Éditer --}}
                                <a href="{{ url('/admin/velos/' . $velo->idarticle) }}" class="action-btn">
                                    Éditer
                                </a>
                                
                                {{-- Formulaire Supprimer --}}
                                <form action="{{ url('/admin/velos/delete/' . $velo->idarticle) }}" method="POST"
                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce vélo ?');"
                                    style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    
                                    <button type="submit" class="btn-delete">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Message si vide --}}
        @if($velos->isEmpty())
            <div style="padding: 40px; text-align: center; color: #6b7280;">
                Aucun vélo trouvé.
            </div>
        @endif
    </div>

@endsection
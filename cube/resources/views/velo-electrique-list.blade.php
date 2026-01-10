@extends('layouts.app')


@section('content')

<link rel="stylesheet" type="text/css" href="{{ asset('css/styleVeloView.css') }}"/>

<div class="page-container">
    
    {{-- SIDEBAR --}}
    <aside class="filters-sidebar">
        <div class="filter-section">
            <h3>Disponibilité</h3>
            @foreach($disponibiliteenligne as $dispo)
                @php
                    $valeurDispo = $dispo->disponibiliteenligne ? '1' : '0';
                    $label = $dispo->disponibiliteenligne ? 'Disponible' : 'Non disponible';
                @endphp
                <div class="filter-item">
                    <input type="checkbox" class="filtre-dispo" id="disp-{{ $valeurDispo }}" value="{{ $valeurDispo }}">
                    <label for="disp-{{ $valeurDispo }}">{{ $label }} ({{ $dispo->nombre_disponibiliteenligne }})</label>
                </div>
            @endforeach
        </div>

        <hr>

        <div class="filter-section">
            <h3>Catégories</h3>
            @foreach($categorie as $cat)
                <div class="filter-item">
                    <input type="checkbox" class="filtre-categorie" id="cat-{{ $cat->idcategorie }}" value="{{ $cat->idcategorie }}">
                    <label for="cat-{{ $cat->idcategorie }}">{{ $cat->nomcategorie }} ({{ $cat->count }})</label>
                </div>
            @endforeach
        </div>

        <hr>

        <div class="filter-section">
            <h3>Millésime</h3>
            @foreach($millesime as $mill)
                <div class="filter-item">
                    <input type="checkbox" class="filtre-millesime" id="mill-{{ $mill->annee }}" value="{{ $mill->annee }}">
                    <label for="mill-{{ $mill->annee }}">{{ $mill->annee }} ({{ $mill->nombre_millesime }})</label>
                </div>
            @endforeach
        </div>

        <hr>

        <div class="filter-section">
            <h3>Couleurs</h3>
            @foreach($effets as $effet)
                <div class="filter-item">
                    <input type="checkbox" class="filtre-couleur" id="couleur-{{ $loop->index }}" value="{{ $effet->effetpeinture }}">
                    <label for="couleur-{{ $loop->index }}">{{ $effet->effetpeinture }} ({{ $effet->nombre_couleurs }})</label>
                </div>
            @endforeach
        </div>
    </aside>

    {{-- CONTENU --}}
    <div class="list-content">
        <div style="margin-bottom: 15px; font-weight: bold;">
            Nombre de vélos affichés : <span id="count-visible">{{ count($velosElectriques) }}</span>
        </div>

        <div class="product-grid">
            @foreach ($velosElectriques as $velo) 
                <div class="product-card velo-row" 
                    data-dispo="{{ $velo->disponibiliteenligne ? '1' : '0' }}"
                    data-categorie="{{ $velo->idcategorie ?? '' }}"
                    data-categorie-parente="{{ optional($velo->categorie)->cat_idcategorie ?? '' }}"
                    data-millesime="{{ optional($velo->millesime)->annee ?? '' }}"
                    data-couleur="{{ optional($velo->couleur)->effetpeinture ?? '' }}">
                    
                    <div class="card-img">
                        @if($velo->article && $velo->article->photos->isNotEmpty())
                            <img src="{{ asset('img/' . $velo->article->photos->first()->lienphoto) }}">
                        @endif
                    </div>

                    <a href="/detailVelo/{{ $velo->idarticle }}" class="card-title">
                        {{ $velo->nomarticle }} (Ref: {{ $velo->reference }})
                    </a>

                    <div class="card-price">{{ number_format($velo->prix, 2, ',', ' ') }}€</div>
                    
                    <a href="/detailVelo/{{ $velo->idarticle }}" class="btn-view">VOIR LE PRODUIT</a>
                </div>
            @endforeach
        </div>
    </div> 
</div>

<script>
function filtrerVelos() {
    // Récupération des valeurs cochées
    const getChecked = (selector) => Array.from(document.querySelectorAll(selector + ':checked')).map(cb => cb.value.toString());

    const dispoChecked = getChecked('.filtre-dispo');
    const categorieChecked = getChecked('.filtre-categorie');
    const millesimeChecked = getChecked('.filtre-millesime');
    const couleurChecked = getChecked('.filtre-couleur');
    
    let visibleCount = 0;
    
    document.querySelectorAll('.velo-row').forEach(row => {
        const d = row.dataset;
        
        // Logique de correspondance (si rien n'est coché = tout afficher)
        const matches = {
            dispo: dispoChecked.length === 0 || dispoChecked.includes(d.dispo),
            cat: categorieChecked.length === 0 || categorieChecked.includes(d.categorie) || categorieChecked.includes(d.categorieParente),
            mill: millesimeChecked.length === 0 || millesimeChecked.includes(d.millesime),
            coul: couleurChecked.length === 0 || couleurChecked.includes(d.couleur)
        };
        
        if (matches.dispo && matches.cat && matches.mill && matches.coul) {
            row.style.display = 'flex'; // On affiche la card
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    document.getElementById('count-visible').textContent = visibleCount;
}

document.addEventListener('DOMContentLoaded', function() {
    // Écouteur sur tous les filtres
    const filters = document.querySelectorAll('.filtre-dispo, .filtre-categorie, .filtre-millesime, .filtre-couleur');
    filters.forEach(checkbox => {
        checkbox.addEventListener('change', filtrerVelos);
    });
});
</script>

@endsection
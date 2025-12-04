@extends('layouts.app')

@section('categorie-menu')
    @include('categorie-list')
@endsection

@section('content')

<div style="display: flex; gap: 30px; align-items: flex-start;">
    
    <div style="width: 250px; flex-shrink: 0;">
        
        <h3>Disponibilité en ligne</h3>
        @foreach($disponibiliteenligne as $dispo)
            @php
                $valeurDispo = $dispo->disponibiliteenligne ? '1' : '0';
                $label = $dispo->disponibiliteenligne ? 'Disponible' : 'Non disponible';
            @endphp
            <div style="margin-bottom: 10px;">
                <input type="checkbox" 
                       class="filtre-dispo"
                       id="disp-{{ $valeurDispo }}" 
                       value="{{ $valeurDispo }}"
                       >
                <label for="disp-{{ $valeurDispo }}">
                    {{ $label }} ({{ $dispo->nombre_disponibiliteenligne }})
                </label>
            </div>
        @endforeach
        
        <hr style="margin: 20px 0;">
        
        <h3>CATÉGORIES</h3>
        @foreach($categorie as $cat)
            <div style="margin-bottom: 10px;">
                <input type="checkbox" 
                       class="filtre-categorie"
                       {{-- On utilise l'ID correct --}}
                       id="cat-{{ $cat->idcategorie }}" 
                       value="{{ $cat->idcategorie }}"
                       >
                <label for="cat-{{ $cat->idcategorie }}">
                    {{ $cat->nomcategorie }} ({{ $cat->count }})
                </label>
            </div>
        @endforeach

        <hr style="margin: 20px 0;">
        
        <h3>Millésime</h3>
        @foreach($millesime as $mill)
            <div style="margin-bottom: 10px;">
                <input type="checkbox" 
                       class="filtre-millesime"
                       id="mill-{{ $mill->annee }}" 
                       value="{{ $mill->annee }}"
                       >
                <label for="mill-{{ $mill->annee }}">
                    {{ $mill->annee }} ({{ $mill->nombre_millesime }})
                </label>
            </div>
        @endforeach

        <hr style="margin: 20px 0;">

        <h3>COULEURS</h3>
        @foreach($effets as $effet)
            <div style="margin-bottom: 10px;">
                <input type="checkbox" 
                       class="filtre-couleur"
                       id="couleur-{{ $loop->index }}" 
                       value="{{ $effet->effetpeinture }}"
                       >
                <label for="couleur-{{ $loop->index }}">
                    {{ $effet->effetpeinture }} ({{ $effet->nombre_couleurs }})
                </label>
            </div>
        @endforeach
    </div>
    
    
    <div style="flex-grow: 1;">
        
     
        <div style="margin-bottom: 15px; font-weight: bold;">
            Nombre de vélos affichés : <span id="count-visible">{{ count($velosElectriques) }}</span>
        </div>

        <table class="tabVelos" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 2px solid #ddd;">
                    <th>Référence</th>
                    <th>Nom</th>
                    <th>Prix</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($velosElectriques as $veloElectrique) 
                    
                    <tr class="velo-electrique-row" 
                        data-dispo="{{ $veloElectrique->disponibiliteenligne ? '1' : '0' }}"
                        data-categorie="{{ $veloElectrique->idcategorie ?? '' }}"
                        data-categorie-parente="{{ optional($veloElectrique->categorie)->cat_idcategorie ?? '' }}"
                        data-millesime="{{ optional($veloElectrique->millesime)->annee ?? '' }}"
                        data-couleur="{{ optional($veloElectrique->couleur)->effetpeinture ?? '' }}">
                        
                        <td style="padding: 10px; border-bottom: 1px solid #eee;">
                            <a href="/detailVelo/{{ $veloElectrique->idarticle }}">
                                {{ $veloElectrique->reference }}
                            </a>
                        </td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee;">{{ $veloElectrique->nomarticle }}</td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee;">{{ $veloElectrique->prix }}€</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div> 
</div>

<script>
function filtrerVelos() {
    const dispoChecked = Array.from(document.querySelectorAll('.filtre-dispo:checked')).map(cb => cb.value.toString());
    const categorieChecked = Array.from(document.querySelectorAll('.filtre-categorie:checked')).map(cb => cb.value.toString());
    const millesimeChecked = Array.from(document.querySelectorAll('.filtre-millesime:checked')).map(cb => cb.value.toString());
    const couleurChecked = Array.from(document.querySelectorAll('.filtre-couleur:checked')).map(cb => cb.value.toString());
    
    let visibleCount = 0;
    
    document.querySelectorAll('.velo-electrique-row').forEach(row => {
        const dispo = (row.dataset.dispo || "").toString();
        const categorie = (row.dataset.categorie || "").toString();
        const millesime = (row.dataset.millesime || "").toString();
        const couleur = (row.dataset.couleur || "").toString();
        
        const dispoMatch = dispoChecked.length === 0 || dispoChecked.includes(dispo);
        const categorieMatch = categorieChecked.length === 0 || categorieChecked.includes(categorie) || categorieChecked.includes(row.dataset.categorieParente);
        const millesimeMatch = millesimeChecked.length === 0 || millesimeChecked.includes(millesime);
        const couleurMatch = couleurChecked.length === 0 || couleurChecked.includes(couleur);
        
        if (dispoMatch && categorieMatch && millesimeMatch && couleurMatch) {
            row.style.display = 'table-row'; 
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    const countSpan = document.getElementById('count-visible');
    if (countSpan) {
        countSpan.textContent = visibleCount;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const filters = document.querySelectorAll('.filtre-dispo, .filtre-categorie, .filtre-millesime, .filtre-couleur');
    filters.forEach(checkbox => {
        checkbox.addEventListener('change', filtrerVelos);
    });
});
</script>

@endsection
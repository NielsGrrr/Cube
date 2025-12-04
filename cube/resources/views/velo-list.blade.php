@extends('layouts.app')

@section('categorie-menu')

    @include('filtre-velos')



@endsection

<link rel="stylesheet" type="text/css" href="{{asset('css/styleVeloList.css')}}"/>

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
                       id="cat-{{ $cat->idcategorie }}" 
                       value="{{ $cat->idcategorie }}">
                                  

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


        <hr style="margin: 20px 0;">
        
        <h3>MODELE</h3>
        @foreach($modele as $modele)
        <div>
            <input type="checkbox" class="filtre-modele" id="eff-{{ $loop->index }}" value="{{ $modele->nommodele }}">
            <label for="eff-{{ $loop->index }}">
                {{ $modele->nommodele }} ({{ $modele->nombre_modeles }})
        
            </label>
        </div>
    @endforeach

        <hr style="margin: 20px 0;">
    </div>
    
    
    {{-- CONTENU PRINCIPAL --}}
    <div style="flex-grow: 1;">
        <div style="margin-bottom: 15px; font-weight: bold;">
            Nombre de vélos affichés : <span id="count-visible">{{ count($velos) }}</span>
        </div>

        <table class="tabVelos" style="width: 100%; border-collapse: collapse;">
            <tbody>
               @foreach ($velos as $velo) 
                    <tr class="velo-row" 
                        data-dispo="{{ $velo->disponibiliteenligne ? '1' : '0' }}"
                        data-categorie="{{ $velo->idcategorie ?? '' }}"
                        data-categorie-parente="{{ optional($velo->categorie)->cat_idcategorie ?? '' }}"
                        data-millesime="{{ optional($velo->millesime)->annee ?? '' }}"
                        data-couleur="{{ optional($velo->couleur)->effetpeinture ?? '' }}"
                        data-modele="{{ optional($velo->modele)->nommodele ?? '' }}"> 
                        <td style="padding: 10px; border-bottom: 1px solid #eee;">
                            <a href="/detailVelo/{{ $velo->idarticle }}">
                                {{ $velo->reference }}
                            </a>
                        </td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee;">{{ $velo->nomarticle }}</td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee;">{{ $velo->prix }}€</td>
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
    const ModeleChecked = Array.from(document.querySelectorAll('.filtre-modele:checked')).map(cb => cb.value.toString());

    let visibleCount = 0;
    
    document.querySelectorAll('.velo-row').forEach(row => {
        const dispo = (row.dataset.dispo || "").toString();
        
        const categorie = (row.dataset.categorie || "").toString();
        const categorieParente = (row.dataset.categorieParente || "").toString(); 
        const millesime = (row.dataset.millesime || "").toString();
        const couleur = (row.dataset.couleur || "").toString();
        const modele = (row.dataset.modele || "").toString();

        const veloCategories = [];
        if (categorie) veloCategories.push(categorie);
        if (categorieParente) veloCategories.push(categorieParente); 
        
        let categorieMatch = true;
        
        if (categorieChecked.length > 0) {
            categorieMatch = categorieChecked.some(checkedId => veloCategories.includes(checkedId));
        }
        
        const dispoMatch = dispoChecked.length === 0 || dispoChecked.includes(dispo);
        const modeleMatch = ModeleChecked.length === 0 || ModeleChecked.includes(modele);

        const millesimeMatch = millesimeChecked.length === 0 || millesimeChecked.includes(millesime);
        const couleurMatch = couleurChecked.length === 0 || couleurChecked.includes(couleur);
        
        if (dispoMatch && categorieMatch && millesimeMatch && couleurMatch && modeleMatch) {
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
    const filters = document.querySelectorAll('.filtre-dispo, .filtre-categorie, .filtre-millesime, .filtre-couleur, .filtre-modele');
    filters.forEach(checkbox => {
        checkbox.addEventListener('change', filtrerVelos);
    });
});
</script>

@endsection
@extends('layouts.app')

@section('categorie-menu')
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
                <input type="checkbox" class="filtre-dispo" id="disp-{{ $valeurDispo }}" value="{{ $valeurDispo }}">
                <label for="disp-{{ $valeurDispo }}">{{ $label }} ({{ $dispo->nombre_disponibiliteenligne }})</label>
            </div>
        @endforeach
        
        <hr style="margin: 20px 0;">
        
        <h3>CATÉGORIES</h3>
        @foreach($categorie as $cat)
            <div style="margin-bottom: 10px;">
                <input type="checkbox" class="filtre-categorie" id="cat-{{ $cat->idcategorie }}" value="{{ $cat->idcategorie }}">
                <label for="cat-{{ $cat->idcategorie }}">{{ $cat->nomcategorie }} ({{ $cat->count }})</label>
            </div>
        @endforeach

        <hr style="margin: 20px 0;">
        
        <h3>Millésime</h3>
        @foreach($millesime as $mill)
            <div style="margin-bottom: 10px;">
                <input type="checkbox" class="filtre-millesime" id="mill-{{ $mill->annee }}" value="{{ $mill->annee }}">
                <label for="mill-{{ $mill->annee }}">{{ $mill->annee }} ({{ $mill->nombre_millesime }})</label>
            </div>
        @endforeach

        <hr style="margin: 20px 0;">

        <h3>COULEURS</h3>
        @foreach($effets as $loopIndex => $effet)
            <div style="margin-bottom: 10px;">
                <input type="checkbox" class="filtre-couleur" id="couleur-{{ $loopIndex }}" value="{{ $effet->effetpeinture }}">
                <label for="couleur-{{ $loopIndex }}">{{ $effet->effetpeinture }} ({{ $effet->nombre_couleurs }})</label>
            </div>
        @endforeach

        <hr style="margin: 20px 0;">

        <h3>USAGE</h3>
        @foreach($usage as $loopIndex => $use)
            <div style="margin-bottom: 10px;">
                <input type="checkbox" class="filtre-usage" id="usage-{{ $loopIndex }}" value="{{ trim($use->nomusage) }}">
                <label for="usage-{{ $loopIndex }}">{{ $use->nomusage }} ({{ $use->nombre_usage }})</label>
            </div>
        @endforeach

        <hr style="margin: 20px 0;">

        <h3>PROMOTION</h3>
        @foreach($promotion as $loopIndex => $promo)
            <div style="margin-bottom: 10px;">
                <input type="checkbox" class="filtre-promotion" id="promotion-{{ $loopIndex }}" value="{{ $promo->pourcentpromotion }}">
                <label for="promotion-{{ $loopIndex }}">{{ $promo->pourcentpromotion }}% ({{ $promo->nombre_promotion }})</label>
            </div>
        @endforeach

        <hr style="margin: 20px 0;">
        
        <h3>MODELE</h3>
        @foreach($modele as $loopIndex => $mod)
        <div>
            <input type="checkbox" class="filtre-modele" id="mod-{{ $loopIndex }}" value="{{ $mod->nommodele }}">
            <label for="mod-{{ $loopIndex }}">{{ $mod->nommodele }} ({{ $mod->nombre_modeles }})</label>
        </div>
        @endforeach

        <hr style="margin: 20px 0;">
    </div>
    
    <div style="flex-grow: 1;">
        <div style="margin-bottom: 15px; font-weight: bold;">
            Nombre de vélos affichés : <span id="count-visible">{{ count($velos) }}</span>
        </div>
        
        @include('filtre-velos')

        <table class="tabVelos" style="width: 100%; border-collapse: collapse;">
            <tbody>
               @foreach ($velos as $velo) 
                    <tr class="velo-row" 
                        data-dispo="{{ $velo->disponibiliteenligne ? '1' : '0' }}"
                        data-categorie="{{ $velo->idcategorie ?? '' }}"
                        data-categorie-parente="{{ optional($velo->categorie)->cat_idcategorie ?? '' }}"
                        data-millesime="{{ optional($velo->millesime)->annee ?? '' }}"
                        data-couleur="{{ optional($velo->couleur)->effetpeinture ?? '' }}"
                        data-modele="{{ optional($velo->modele)->nommodele ?? '' }}"
                        {{-- CORRECTION: Ajout de trim() et vérification stricte --}}
                        data-usage="{{ optional($velo->usage)->nomusage ? trim($velo->usage->nomusage) : '' }}" 
                        data-promotion="{{ $velo->pourcentpromotion ?? '' }}"> 
                        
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
document.addEventListener('DOMContentLoaded', function() {
    
    function getCheckedValues(selector) {
        return Array.from(document.querySelectorAll(selector + ':checked'))
                    .map(cb => cb.value.trim()); 
    }

    function filtrerVelos() {
        const dispoChecked = getCheckedValues('.filtre-dispo');
        const categorieChecked = getCheckedValues('.filtre-categorie');
        const millesimeChecked = getCheckedValues('.filtre-millesime');
        const couleurChecked = getCheckedValues('.filtre-couleur');
        const modeleChecked = getCheckedValues('.filtre-modele');
        const usageChecked = getCheckedValues('.filtre-usage');
        const promotionChecked = getCheckedValues('.filtre-promotion');

        let visibleCount = 0;
        const rows = document.querySelectorAll('.velo-row');

        rows.forEach(row => {
            const rDispo = (row.getAttribute('data-dispo') || "").trim();
            const rCat = (row.getAttribute('data-categorie') || "").trim();
            const rCatParent = (row.getAttribute('data-categorie-parente') || "").trim();
            const rMill = (row.getAttribute('data-millesime') || "").trim();
            const rCoul = (row.getAttribute('data-couleur') || "").trim();
            const rMod = (row.getAttribute('data-modele') || "").trim();
            const rUsage = (row.getAttribute('data-usage') || "").trim();
            const rPromo = (row.getAttribute('data-promotion') || "").trim();

            
            let catMatch = true;
            if (categorieChecked.length > 0) {
                const veloCats = [rCat, rCatParent].filter(Boolean); 
                catMatch = categorieChecked.some(checkedId => veloCats.includes(checkedId));
            }

            const dispoMatch = dispoChecked.length === 0 || dispoChecked.includes(rDispo);
            const millMatch = millesimeChecked.length === 0 || millesimeChecked.includes(rMill);
            const coulMatch = couleurChecked.length === 0 || couleurChecked.includes(rCoul);
            const modMatch = modeleChecked.length === 0 || modeleChecked.includes(rMod);
            
            const usageMatch = usageChecked.length === 0 || usageChecked.includes(rUsage);
            
            const promoMatch = promotionChecked.length === 0 || promotionChecked.includes(rPromo);

            if (dispoMatch && catMatch && millMatch && coulMatch && modMatch && usageMatch && promoMatch) {
                row.style.display = 'table-row';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        const countSpan = document.getElementById('count-visible');
        if (countSpan) countSpan.textContent = visibleCount;
    }

    const allFilters = document.querySelectorAll('input[type="checkbox"][class^="filtre-"]');
    allFilters.forEach(checkbox => {
        checkbox.addEventListener('change', filtrerVelos);
    });
});
</script>
@endsection
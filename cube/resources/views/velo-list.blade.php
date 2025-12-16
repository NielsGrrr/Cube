@extends('layouts.app')

@section('content')

    {{-- Conteneur Principal --}}
    <div class="page-container">

        {{-- 1. SIDEBAR FILTRES --}}
        <aside class="filters-sidebar">

            {{-- --- DISPONIBILITÉ (Pas besoin de cacher car il y en a peu) --- --}}
            <div class="filter-section">
                <h3>Disponibilité</h3>
                @foreach($disponibiliteenligne as $dispo)
                    <div class="filter-item">
                        <input type="checkbox" class="filtre-dispo" id="disp-{{ $loop->index }}"
                            value="{{ $dispo->disponibiliteenligne ? '1' : '0' }}">
                        <label for="disp-{{ $loop->index }}">
                            {{ $dispo->disponibiliteenligne ? 'Disponible' : 'Rupture' }}
                            <small>({{ $dispo->nombre_disponibiliteenligne }})</small>
                        </label>
                    </div>
                @endforeach
            </div>
            <hr>

            {{-- --- PROMOTION --- --}}
            <div class="filter-section expandable-filter">
                <h3>Promotion</h3>
                @foreach($promotion as $promo)
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}"
                        style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" class="filtre-promotion" id="promotion-{{ $loop->index }}"
                            value="{{ $promo->pourcentpromotion }}">
                        <label for="promotion-{{ $loop->index }}">
                            {{ $promo->pourcentpromotion }}%
                            <small>({{ $promo->nombre_promotion }})</small>
                        </label>
                    </div>
                @endforeach
                @if($promotion->count() > 3)
                    <button type="button" class="btn-toggle-filter text-danger" data-expanded="false">+ VOIR PLUS</button>
                @endif
            </div>
            <hr>

            {{-- --- CATÉGORIES --- --}}
            <div class="filter-section expandable-filter">
                <h3>Catégories</h3>
                @foreach($categorie as $cat)
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}"
                        style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" class="filtre-categorie" id="cat-{{ $cat->idcategorie }}"
                            value="{{ $cat->idcategorie }}">
                        <label for="cat-{{ $cat->idcategorie }}">
                            {{ $cat->nomcategorie }} <small>({{ $cat->count }})</small>
                        </label>
                    </div>
                @endforeach
                @if($categorie->count() > 3)
                    <button type="button" class="btn-toggle-filter text-danger" data-expanded="false">+ VOIR PLUS</button>
                @endif
            </div>
            <hr>

            {{-- --- USAGE --- --}}
            <div class="filter-section expandable-filter">
                <h3>Usage</h3>
                @foreach($usage as $use)
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}"
                        style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" class="filtre-usage" id="usage-{{ $loop->index }}"
                            value="{{ trim($use->nomusage) }}">
                        <label for="usage-{{ $loop->index }}">
                            {{ $use->nomusage }} <small>({{ $use->nombre_usage }})</small>
                        </label>
                    </div>
                @endforeach
                @if($usage->count() > 3)
                    <button type="button" class="btn-toggle-filter text-danger" data-expanded="false">+ VOIR PLUS</button>
                @endif
            </div>
            <hr>

            {{-- --- MODÈLE --- --}}
            <div class="filter-section expandable-filter">
                <h3>Modèle</h3>
                @foreach($modele as $mod)
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}"
                        style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" class="filtre-modele" id="mod-{{ $loop->index }}" value="{{ $mod->nommodele }}">
                        <label for="mod-{{ $loop->index }}">
                            {{ $mod->nommodele }} <small>({{ $mod->nombre_modeles }})</small>
                        </label>
                    </div>
                @endforeach
                @if($modele->count() > 3)
                    <button type="button" class="btn-toggle-filter text-danger" data-expanded="false">+ VOIR PLUS</button>
                @endif
            </div>
            <hr>

            {{-- --- MILLÉSIME --- --}}
            <div class="filter-section expandable-filter">
                <h3>Millésime</h3>
                @foreach($millesime as $mill)
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}"
                        style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" class="filtre-millesime" id="mill-{{ $mill->annee }}" value="{{ $mill->annee }}">
                        <label for="mill-{{ $mill->annee }}">
                            {{ $mill->annee }} <small>({{ $mill->nombre_millesime }})</small>
                        </label>
                    </div>
                @endforeach
                @if($millesime->count() > 3)
                    <button type="button" class="btn-toggle-filter text-danger" data-expanded="false">+ VOIR PLUS</button>
                @endif
            </div>

        </aside>

        {{-- 2. CONTENU PRINCIPAL --}}
        <div class="velo-list-content">

            {{-- En-tête --}}
            <div class="list-header">
                <h1>Nos Vélos</h1>
                <div class="result-count">
                    <span id="count-visible">{{ count($velos) }}</span> produits
                </div>
            </div>

            {{-- LA GRILLE --}}
            <div class="velo-grid">
                @foreach ($velos as $velo)
                    <div class="velo-card" data-dispo="{{ $velo->disponibiliteenligne ? '1' : '0' }}"
                        data-categorie="{{ $velo->idcategorie ?? '' }}"
                        data-categorie-parente="{{ optional($velo->categorie)->cat_idcategorie ?? '' }}"
                        data-categorie-grand-parente="{{ optional(optional($velo->categorie)->parent)->cat_idcategorie ?? '' }}"
                        data-millesime="{{ optional($velo->millesime)->annee ?? '' }}"
                        data-couleur="{{ optional($velo->couleur)->effetpeinture ?? '' }}"
                        data-modele="{{ optional($velo->modele)->nommodele ?? '' }}"
                        data-usage="{{ optional($velo->usage)->nomusage ? trim($velo->usage->nomusage) : '' }}"
                        data-promotion="{{ $velo->pourcentpromotion ?? '' }}">

                        @if($velo->millesime->annee >= now()->year)
                            <div class="badge-new">NOUVEAU</div>
                        @endif

                        <div class="card-img">
                            <img src="{{ asset('img/velo_placeholder.jpg') }}" alt="{{ $velo->nomarticle }}">
                        </div>

                        <a href="/detailVelo/{{ $velo->idarticle }}" class="card-title">
                            {{ $velo->nomarticle }}
                        </a>

                        <div class="card-stock">
                            @if($velo->disponibiliteenligne)
                                <span class="text-green">● Disponible en ligne</span>
                            @else
                                <span class="text-red">● Indisponible en ligne</span>
                            @endif
                            @if($velo->magasins->isNotEmpty())
                                <span class="text-green">● Disponible en magasin</span>
                            @else
                                <span class="text-red">● Indisponible en magasin</span>
                            @endif
                        </div>

                        <div class="card-price">
                            {{ number_format($velo->prix, 2, ',', ' ') }} €
                        </div>

                        <a href="/detailVelo/{{ $velo->idarticle }}" class="btn-view">
                            VOIR LE PRODUIT
                        </a>
                    </div>
                @endforeach
            </div>

        </div>
    </div>

    {{-- 3. JAVASCRIPT GÉNÉRALISÉ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // --- GESTION DES BOUTONS "VOIR PLUS" (Générique) ---
            // On sélectionne tous les boutons avec la classe .btn-toggle-filter
            const toggleButtons = document.querySelectorAll('.btn-toggle-filter');

            toggleButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    // 1. Trouver le conteneur parent (la div .filter-section)
                    const parentSection = this.closest('.filter-section');

                    // 2. Trouver tous les éléments cachés DANS ce conteneur
                    const hiddenItems = parentSection.querySelectorAll('.item-hidden');

                    // 3. Vérifier l'état actuel
                    const isExpanded = this.getAttribute('data-expanded') === 'true';

                    // 4. Basculer l'affichage
                    hiddenItems.forEach(item => {
                        item.style.display = isExpanded ? 'none' : 'flex';
                    });

                    // 5. Mettre à jour le texte et l'état
                    if (isExpanded) {
                        this.textContent = '+ VOIR PLUS';
                        this.setAttribute('data-expanded', 'false');
                    } else {
                        this.textContent = '- VOIR MOINS';
                        this.setAttribute('data-expanded', 'true');
                    }
                });
            });

            // --- FILTRAGE VÉLOS (Reste inchangé) ---
            function getCheckedValues(selector) {
                return Array.from(document.querySelectorAll(selector + ':checked'))
                    .map(cb => cb.value.trim());
            }

            function filtrerVelos() {
                const dispoChecked = getCheckedValues('.filtre-dispo');
                const categorieChecked = getCheckedValues('.filtre-categorie');
                const millesimeChecked = getCheckedValues('.filtre-millesime');
                const usageChecked = getCheckedValues('.filtre-usage');
                const modeleChecked = getCheckedValues('.filtre-modele');
                const promotionChecked = getCheckedValues('.filtre-promotion');

                let visibleCount = 0;
                const cards = document.querySelectorAll('.velo-card');

                cards.forEach(card => {
                    const rDispo = (card.getAttribute('data-dispo') || "").trim();
                    const rCat = (card.getAttribute('data-categorie') || "").trim();
                    const rCatParent = (card.getAttribute('data-categorie-parente') || "").trim();
                    const rCatGrandParent = (card.getAttribute('data-categorie-grand-parente') || "").trim();
                    const rMill = (card.getAttribute('data-millesime') || "").trim();
                    const rUsage = (card.getAttribute('data-usage') || "").trim();
                    const rMod = (card.getAttribute('data-modele') || "").trim();
                    const rPromo = (card.getAttribute('data-promotion') || "").trim();

                    let catMatch = true;
                    if (categorieChecked.length > 0) {
                        const veloCats = [rCat, rCatParent, rCatGrandParent].filter(Boolean);
                        catMatch = categorieChecked.some(checkedId => veloCats.includes(checkedId));
                    }

                    const dispoMatch = dispoChecked.length === 0 || dispoChecked.includes(rDispo);
                    const millMatch = millesimeChecked.length === 0 || millesimeChecked.includes(rMill);
                    const usageMatch = usageChecked.length === 0 || usageChecked.includes(rUsage);
                    const modMatch = modeleChecked.length === 0 || modeleChecked.includes(rMod);
                    const promoMatch = promotionChecked.length === 0 || promotionChecked.includes(rPromo);

                    if (dispoMatch && catMatch && millMatch && usageMatch && modMatch && promoMatch) {
                        card.style.display = 'flex';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                const countSpan = document.getElementById('count-visible');
                if (countSpan) countSpan.textContent = visibleCount;
            }

            const allFilters = document.querySelectorAll('input[type="checkbox"]');
            allFilters.forEach(checkbox => {
                checkbox.addEventListener('change', filtrerVelos);
            });
        });
    </script>

@endsection
@extends('layouts.app')

@section('content')

<link rel="stylesheet" type="text/css" href="{{ asset('css/styleVeloView.css') }}"/>

<form action="{{ url()->current() }}" method="GET" id="filter-form">
    {{-- Conservation du tri --}}
    @if(request()->has('tri'))
        <input type="hidden" name="tri" value="{{ request('tri') }}">
    @endif
  
    <div class="page-container">
        {{-- 1. SIDEBAR FILTRES --}}
        <aside class="filters-sidebar">
            
            {{-- DISPONIBILITÉ --}}
            <div class="filter-section">
                <h3>Disponibilité</h3>
                @php $dispoChecked = request('disponibilite', []); @endphp
                @foreach($disponibiliteenligne as $dispo)
                    @php $val = $dispo->disponibiliteenligne ? '1' : '0'; @endphp
                    <div class="filter-item">
                        <input type="checkbox" name="disponibilite[]" id="disp-{{ $loop->index }}" value="{{ $val }}"
                               {{ in_array($val, $dispoChecked) ? 'checked' : '' }} onchange="this.form.submit()">
                        <label for="disp-{{ $loop->index }}">
                            {{ $dispo->disponibiliteenligne ? 'Disponible' : 'Rupture' }} <small>({{ $dispo->nombre_disponibiliteenligne }})</small>
                        </label>
                    </div>
                @endforeach
            </div>
            <hr>

            {{-- PROMOTION --}}
            <div class="filter-section expandable-filter">
                <h3>Promotion</h3>
                @php $promoChecked = request('promotion', []); @endphp
                @foreach($promotion as $promo)
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}" style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" name="promotion[]" id="promo-{{ $loop->index }}" value="{{ $promo->pourcentpromotion }}"
                               {{ in_array($promo->pourcentpromotion, $promoChecked) ? 'checked' : '' }} onchange="this.form.submit()">
                        <label for="promo-{{ $loop->index }}">{{ $promo->pourcentpromotion }}% <small>({{ $promo->nombre_promotion }})</small></label>
                    </div>
                @endforeach
                @if($promotion->count() > 3)
                    <button type="button" class="btn-toggle-filter" data-expanded="false">+ VOIR PLUS</button>
                @endif
            </div>
            <hr>

            {{-- CATÉGORIES --}}
            <div class="filter-section expandable-filter">
                <h3>Catégories</h3>
                @php $catChecked = request('categorie_filtre', []); @endphp
                @foreach($categorie as $cat)
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}" style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" name="categorie_filtre[]" id="cat-{{ $cat->idcategorie }}" value="{{ $cat->idcategorie }}"
                               {{ in_array($cat->idcategorie, $catChecked) ? 'checked' : '' }} onchange="this.form.submit()">
                        <label for="cat-{{ $cat->idcategorie }}">{{ $cat->nomcategorie }} <small>({{ $cat->count }})</small></label>
                    </div>
                @endforeach
                @if($categorie->count() > 3)
                    <button type="button" class="btn-toggle-filter" data-expanded="false">+ VOIR PLUS</button>
                @endif
            </div>
            <hr>

            {{-- USAGE (CORRIGÉ) --}}
            <div class="filter-section expandable-filter">
                <h3>Usage</h3>
                @php $usageChecked = request('usage', []); @endphp
                @foreach($usage as $use)
                    @php $valeurUsage = trim($use->nomusage); @endphp
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}" style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" name="usage[]" id="usage-{{ $loop->index }}" value="{{ $valeurUsage }}"
                               {{ in_array($valeurUsage, $usageChecked) ? 'checked' : '' }} onchange="this.form.submit()">
                        <label for="usage-{{ $loop->index }}">{{ $use->nomusage }} <small>({{ $use->nombre_usage }})</small></label>
                    </div>
                @endforeach
                @if($usage->count() > 3)
                    <button type="button" class="btn-toggle-filter" data-expanded="false">+ VOIR PLUS</button>
                @endif
            </div>
            <hr>

            {{-- MODÈLE --}}
            <div class="filter-section expandable-filter">
                <h3>Modèle</h3>
                @php $modeleChecked = request('modele', []); @endphp
                @foreach($modele as $mod)
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}" style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" name="modele[]" id="mod-{{ $mod->idmodele }}" value="{{ $mod->idmodele }}"
                               {{ in_array($mod->idmodele, $modeleChecked) ? 'checked' : '' }} onchange="this.form.submit()">
                        <label for="mod-{{ $mod->idmodele }}">{{ $mod->nommodele }} <small>({{ $mod->nombre_modeles }})</small></label>
                    </div>
                @endforeach
                @if($modele->count() > 3)
                    <button type="button" class="btn-toggle-filter" data-expanded="false">+ VOIR PLUS</button>
                @endif
            </div>
            <hr>

            {{-- MILLÉSIME --}}
            <div class="filter-section expandable-filter">
                <h3>Millésime</h3>
                @php $millChecked = request('millesime', []); @endphp
                @foreach($millesime as $mill)
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}" style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" name="millesime[]" id="mill-{{ $mill->annee }}" value="{{ $mill->annee }}"
                               {{ in_array($mill->annee, $millChecked) ? 'checked' : '' }} onchange="this.form.submit()">
                        <label for="mill-{{ $mill->annee }}">{{ $mill->annee }} <small>({{ $mill->nombre_millesime }})</small></label>
                    </div>
                @endforeach
                @if($millesime->count() > 3)
                    <button type="button" class="btn-toggle-filter" data-expanded="false">+ VOIR PLUS</button>
                @endif
            </div>

            <div style="margin-top: 25px;">
                <a href="{{ url()->current() }}" class="btn btn-sm btn-outline-secondary" style="width: 100%; display: inline-block; text-align: center; border: 1px solid #ccc; text-decoration: none; color: #666; padding: 5px 0;">Réinitialiser</a>
            </div>
        </aside>

        {{-- 2. CONTENU PRINCIPAL --}}
        <div class="list-content">
            <div class="list-header">
                <h1>Nos Vélos</h1>
                <div class="result-count"><strong>{{ count($velos) }}</strong> produits</div>
            </div>

            <div class="product-grid">
                @forelse ($velos as $velo)
                    <div class="product-card">
                        @if($velo->millesime && $velo->millesime->annee >= now()->year)
                            <div class="badge-new">NOUVEAU</div>
                        @endif
                        <div class="card-img">
                            @if($velo->article && $velo->article->photos->isNotEmpty())
                                <img src="{{ asset('img/' . $velo->article->photos->first()->lienphoto) }}" alt="{{ $velo->nomarticle }}">
                            @endif
                        </div>
                        <a href="/detailVelo/{{ $velo->idarticle }}" class="card-title">{{ $velo->nomarticle }}</a>
                        <div class="card-stock">
                            <span class="{{ $velo->disponibiliteenligne ? 'text-green' : 'text-red' }}">
                                ● {{ $velo->disponibiliteenligne ? 'Disponible' : 'Indisponible' }} en ligne
                            </span>
                            <span class="dispoInfo">
                                @if($velo->disponibiliteenligne == 'Disponible')
                                    <x-infobulle tooltip="Ce vélo est disponible à la vente sur notre site web !"/>
                                @else
                                    <x-infobulle tooltip="Ce vélo n'est pas disponible à la vente sur notre site web."/>
                                @endif
                            </span>
                        </div>
                        <div class="card-price">{{ number_format($velo->prix, 2, ',', ' ') }} €</div>
                        <a href="/detailVelo/{{ $velo->idarticle }}" class="btn-view">VOIR LE PRODUIT</a>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 60px;">
                        <p>Aucun vélo ne correspond à vos critères de recherche.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</form>

@if(!empty($seoContent))
    <section class="seo-section-container">
        <div class="container">{!! $seoContent !!}</div>
    </section>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Gestion Voir plus / Voir moins
        const toggleButtons = document.querySelectorAll('.btn-toggle-filter');
        toggleButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const parentSection = this.closest('.filter-section');
                const hiddenItems = parentSection.querySelectorAll('.item-hidden');
                const isExpanded = this.getAttribute('data-expanded') === 'true';
                
                hiddenItems.forEach(item => {
                    item.style.display = isExpanded ? 'none' : 'flex';
                });

                this.textContent = isExpanded ? '+ VOIR PLUS' : '- VOIR MOINS';
                this.setAttribute('data-expanded', !isExpanded);
            });
        });

        // Optionnel : Restaurer la position du scroll après soumission
        if (localStorage.getItem('scrollPos')) {
            window.scrollTo(0, localStorage.getItem('scrollPos'));
            localStorage.removeItem('scrollPos');
        }

        document.getElementById('filter-form').addEventListener('submit', function() {
            localStorage.setItem('scrollPos', window.scrollY);
        });
    });
</script>
<style>
    /* Conteneur principal */
    .seo-section-container {
        margin-top: 50px;
        background: #ffffff; /* Fond blanc pour la section globale */
        padding: 40px 0;
    }

    /* La boîte (Design inspiré de votre image) */
    .seo-box {
        margin-bottom: 25px;
        padding: 30px;
        border-radius: 6px;
        /* Fond gris bleuté très clair */
        background-color: #eef2f5; 
        /* Bordure verte épaisse à gauche */
        border-left: 6px solid #00b955; 
        /* Légère ombre pour le relief */
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
    }

    /* Uniformisation des boîtes main et sub pour ce design */
    .main-box, .sub-box {
        background-color: #eef2f5;
        border-left: 6px solid #ff0000ff;
    }

    /* Titre "POUR QUI ?" (Effet filigrane blanc) */
    .seo-section-container .seo-title {
        color: #460b0bff;
        font-size: 2rem;
        font-weight: 900; /* Très gras */
        text-transform: uppercase;
        margin-bottom: 10px;
        font-style: italic;
        line-height: 1;
        /* Ombre portée légère pour que le blanc soit lisible sur le gris clair */
        text-shadow: 1px 1px 2px rgba(0,0,0,0.15);
    }

    /* Les Sous-titres (ex: GRAVEL ÉLECTRIQUE NULANE) */
    .seo-box h3, 
    .seo-section-container .seo-subtitle {
        color: #1a1a1a; /* Noir presque pur */
        font-size: 1.2rem;
        font-weight: 800; /* Gras */
        font-style: italic; /* Italique sport */
        text-transform: uppercase;
        margin-top: 15px;
        margin-bottom: 10px;
    }

    /* Le texte de description */
    .seo-box p {
        color: #7a858d; /* Gris moyen doux pour la lecture */
        line-height: 1.6;
        font-size: 0.95rem;
        font-weight: 400;
        margin-bottom: 10px;
    }
</style>
@endsection
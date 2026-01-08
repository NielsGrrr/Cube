@extends('layouts.app')

@section('content')

{{-- Début du formulaire global de filtrage --}}
<form action="{{ url()->current() }}" method="GET">
    {{--  Si on a des case cochées on les garde au refresh --}}
    @if(request()->has('tri'))
        <input type="hidden" name="tri" value="{{ request('tri') }}">
    @endif
  
    <div class="page-container">
        {{-- 1. SIDEBAR FILTRES --}}
        <aside class="filters-sidebar">
            {{-- --- DISPONIBILITÉ --- --}}
            <div class="filter-section">
                <h3>Disponibilité</h3>
                @php $dispoChecked = request('disponibilite', []); @endphp
                
                @foreach($disponibiliteenligne as $dispo)
                    @php 
                        $valeur = $dispo->disponibiliteenligne ? '1' : '0'; 
                    @endphp
                    <div class="filter-item">
                        <input type="checkbox" 
                               class="filtre-dispo" 
                               name="disponibilite[]"
                               id="disp-{{ $loop->index }}"
                               value="{{ $valeur }}"
                               {{ in_array($valeur, $dispoChecked) ? 'checked' : '' }}
                               onchange="this.form.submit()">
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
                    @php $promoChecked = request('promotion', []); @endphp
                @foreach($promotion as $promo)
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}"
                         style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" 
                               class="filtre-promotion" 
                               name="promotion[]"
                               id="promotion-{{ $loop->index }}"
                               value="{{ $promo->pourcentpromotion }}"
                               {{ in_array($promo->pourcentpromotion, $promoChecked) ? 'checked' : '' }}
                               onchange="this.form.submit()">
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
                @php $catChecked = request('categorie_filtre', []); @endphp
                @foreach($categorie as $cat)
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}"
                         style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" 
                               class="filtre-categorie" 
                               name="categorie_filtre[]" 
                               id="cat-{{ $cat->idcategorie }}"
                               value="{{ $cat->idcategorie }}"
                               {{ in_array($cat->idcategorie, $catChecked) ? 'checked' : '' }}
                               onchange="this.form.submit()">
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
                @php $usageChecked = request('usage', []); @endphp
                @foreach($usage as $use)
                    @php $valeurUsage = trim($use->nomusage); @endphp
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}"
                         style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" 
                               class="filtre-usage" 
                               name="usage[]"
                               id="usage-{{ $loop->index }}"
                               value="{{ $valeurUsage }}"
                               {{ in_array($valeurUsage, $usageChecked) ? 'checked' : '' }}
                               onchange="this.form.submit()">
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
                @php
                    $modeleChecked = array_map('intval', request('modele', []));
                @endphp
                @foreach($modele as $mod)
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}"
                        style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" 
                               class="filtre-modele" 
                               name="modele[]" 
                               id="mod-{{ $mod->idmodele }}" 
                               value="{{ $mod->idmodele }}"
                               {{ in_array($mod->idmodele, $modeleChecked) ? 'checked' : '' }}
                               onchange="this.form.submit()">
                        <label for="mod-{{ $mod->idmodele }}">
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
                @php $millChecked = request('millesime', []); @endphp
                @foreach($millesime as $mill)
                    <div class="filter-item {{ $loop->iteration > 3 ? 'item-hidden' : '' }}"
                        style="{{ $loop->iteration > 3 ? 'display: none;' : '' }}">
                        <input type="checkbox" 
                               class="filtre-millesime" 
                               name="millesime[]"
                               id="mill-{{ $mill->annee }}" 
                               value="{{ $mill->annee }}"
                               {{ in_array($mill->annee, $millChecked) ? 'checked' : '' }}
                               onchange="this.form.submit()">
                        <label for="mill-{{ $mill->annee }}">
                            {{ $mill->annee }} <small>({{ $mill->nombre_millesime }})</small>
                        </label>
                    </div>
                @endforeach
                @if($millesime->count() > 3)
                    <button type="button" class="btn-toggle-filter text-danger" data-expanded="false">+ VOIR PLUS</button>
                @endif
            </div>
            <div style="margin-top: 20px;">
                <a href="{{ url()->current() }}" class="btn btn-sm btn-outline-secondary">Réinitialiser les filtres</a>
            </div>
        </aside>

        {{-- 2. CONTENU PRINCIPAL --}}
        <div class="list-content">
            <div class="list-header">
                <h1>Nos Vélos</h1>
                <div class="result-count">
                    <span>{{ count($velos) }}</span> produits
                </div>
            </div>
            <div class="product-grid">
                @forelse ($velos as $velo)
                    <div class="product-card">
                        @if($velo->millesime && $velo->millesime->annee >= now()->year)
                            <div class="badge-new">NOUVEAU</div>
                        @endif
                        <div class="card-img">
                            @if($velo->article->photos->isNotEmpty())
                                <img src="{{ asset('img/' . $velo->article->photos->first()->lienphoto) }}">
                            
                            @endif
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
                        </div>
                        <div class="card-price">
                            {{ number_format($velo->prix, 2, ',', ' ') }} €
                        </div>
                        <a href="/detailVelo/{{ $velo->idarticle }}" class="btn-view">
                            VOIR LE PRODUIT
                        </a>
                    </div>
                @empty
                    <div style="width: 100%; text-align: center; padding: 50px;">
                        <p>Aucun vélo ne correspond à vos critères.</p>
                    </div>
                @endforelse
            </div>
        </div>
        @include('filtre-velos')
        
    </div>
</form>

@if(!empty($seoContent))
    <section class="seo-section-container">
        <div class="container">
            {!! $seoContent !!}
        </div>
    </section>
    @else @dump("non")
@endif

<style>
    .seo-section-container {
        margin-top: 50px;
        background: #f4f4f4;
        padding: 30px 0;
    }
    .seo-box {
        margin-bottom: 20px;
        padding: 20px;
        border-radius: 8px;
    }
    /* Le texte général en fond blanc */
    .main-box {
        background: white;
        border-left: 5px solid #007bff; /* Bleu */
    }
    /* Le texte spécifique en fond un peu plus foncé ou coloré */
    .sub-box {
        background: #e9ecef;
        border-left: 5px solid #28a745; /* Vert */
        margin-left: 20px; /* Petit décalage pour montrer la hiérarchie */
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleButtons = document.querySelectorAll('.btn-toggle-filter');
        toggleButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const parentSection = this.closest('.filter-section');
                const hiddenItems = parentSection.querySelectorAll('.item-hidden');
                const isExpanded = this.getAttribute('data-expanded') === 'true';
                hiddenItems.forEach(item => {
                    item.style.display = isExpanded ? 'none' : 'flex';
                });
                if (isExpanded) {
                    this.textContent = '+ VOIR PLUS';
                    this.setAttribute('data-expanded', 'false');
                } else {
                    this.textContent = '- VOIR MOINS';
                    this.setAttribute('data-expanded', 'true');
                }
            });
        });
    });
</script>
@endsection
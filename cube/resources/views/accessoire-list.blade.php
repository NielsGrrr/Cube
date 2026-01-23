@extends('layouts.app')
@section('categorie-menu')
    @include('categorie-list')
@endsection
@section('content')
    {{-- On garde le wrapper form même pour les accessoires pour cohérence CSS,
    MAIS ATTENTION: si vos includes contiennent eux-mêmes des <form>,
        il faudra les retirer ou changer structure. --}}
        <form action="{{ url()->current() }}" method="GET">
            <div class="page-container">
                {{-- 1. SIDEBAR FILTRES --}}
                <aside class="filters-sidebar">
                    {{-- Intégration des filtres existants dans la structure sidebar --}}
                    <div class="filter-section">
                        @include('accessoire-dispo')
                    </div>
                    <hr>
                    <div class="filter-section">
                        @include('filtre-accessoires')
                    </div>
                    <div>
                        <a href="{{ url()->current() }}" class="btn btn-sm btn-outline-secondary">Réinitialiser les
                            filtres</a>
                    </div>
                </aside>
                {{-- 2. CONTENU PRINCIPAL --}}
                <div class="list-content">
                    <div class="list-header">
                        <h1>Nos Accessoires</h1>
                        <div class="result-count">
                            <span>{{ count($accessoires) }}</span> produits
                        </div>
                    </div>
                    <div class="product-grid">
                        @forelse ($accessoires as $accessoire)
                            <div class="product-card">
                                {{-- Logique Millesime si applicable --}}
                                @if(isset($accessoire->millesime) && $accessoire->millesime->annee >= now()->year)
                                    <div class="badge-new">NOUVEAU</div>
                                @endif
                                <div class="card-img">
                                    @if($accessoire->article && $accessoire->article->photos->isNotEmpty())
                                        <img src="{{ asset('storage/' . $accessoire->article->photos->first()->lienphoto) }}" alt="{{ $accessoire->nomarticle }}">
                                    @else
                                        <img src="{{ asset('img/velo_placeholder.jpg') }}" alt="{{ $accessoire->nomarticle }}">
                                    @endif
                                </div>
                                <a href="/detailAccessoire/{{ $accessoire->idarticle }}" class="card-title">
                                    {{ $accessoire->nomarticle }}
                                </a>
                                {{-- Logique Ref si on veut l'afficher --}}
                                <div>
                                    Ref: {{ $accessoire->reference }}
                                </div>
                                <div class="card-stock">
                                    @if(isset($accessoire->disponibiliteenligne) && $accessoire->disponibiliteenligne)
                                        <span class="text-green">● Disponible en ligne</span>
                                    @elseif(isset($accessoire->disponibiliteenligne))
                                        <span class="text-red">● Indisponible en ligne</span>
                                    @endif
                                </div>
                                <div class="card-price">
                                    {{ number_format($accessoire->prix, 2, ',', ' ') }} €
                                </div>
                                <a href="/detailAccessoire/{{ $accessoire->idarticle }}" class="btn-view">
                                    VOIR LE PRODUIT
                                </a>
                            </div>
                        @empty
                            <div>
                                <p>Aucun accessoire ne correspond à vos critères.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </form>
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
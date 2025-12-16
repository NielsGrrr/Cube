@extends('layouts.app') 
@section('content')

<div class="container" style="padding: 20px;">
    
    <h1>Résultats de recherche pour : "<em>{{ $searchQuery }}</em>"</h1>

    @if($articles->isEmpty())
        <div class="alert alert-warning" style="margin-top: 20px;">
            <p>Désolé, aucun vélo ne correspond à votre recherche.</p>
            <a href="{{ url('/') }}" class="btn">Retour à l'accueil</a>
        </div>

    @else
        <p>{{ $articles->count() }} vélo(s) trouvé(s).</p>

        <div class="grid-velos" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
            
            @foreach($articles as $velo)
                <div class="card-velo" style="border: 1px solid #ddd; padding: 15px; border-radius: 8px;">
                    
                    {{-- <img src="{{ asset('storage/'.$velo->photo) }}" alt="{{ $velo->nomarticle }}" style="width:100%"> --}}
                    
                    <a  href="/detailVelo/{{ $velo->idarticle }}">
                        <h3>{{ $velo->nomarticle }} </h3>
                    </a>
                    
                    <p style="color: #666; font-size: 0.9em;">
                        {{ Str::limit($velo->description, 80) }}
                    </p>
                    
                    <div class="price" style="font-weight: bold; font-size: 1.2em; margin: 10px 0;">
                        {{ number_format($velo->prix, 2, ',', ' ') }} €
                    </div>

                    {{-- <a href="{{ route('velos.show', $velo->idarticle) }}" class="btn-voir">Voir le vélo</a> --}}
                </div>
            @endforeach

        </div>
    @endif

</div>

@endsection
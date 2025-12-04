@extends('layouts.app')



<link rel="stylesheet" type="text/css" href="{{asset('css/styleVeloView.css')}}"/>

@section('content')
<div id="veloContainer">
    <div id="photoAndFicheColumn">
        <div id="photosVelosContainer">
        </div>

        <div id="ficheTechniqueVelos">
            @include('velo-caracteristique', ['caracteristiques'=>$caracteristiques, 'velo'=>$infos])
        </div>
    </div>

    <div id="infosVelosColumn">
        <div id="infosVelos">
            @include('velo-infos', ['infos'=>$infos])
        </div>
    </div>
</div>
@endsection
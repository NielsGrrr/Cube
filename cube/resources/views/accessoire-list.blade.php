
@extends('layouts.app')
<link rel="stylesheet" type="text/css" href="{{asset('css/styleVeloView.css')}}" />

@section('categorie-menu')

    @include('categorie-list')
    
@endsection


@section('content')
<div style="display: flex; gap: 30px; align-items: flex-start;">


    @include('accessoire-dispo')
    <div style="display: flex; flex-direction: column; gap: 20px; flex: 1;">



<table class="tabAccessoires">
    @foreach ($accessoires as $accessoire)    
        <tr>
            <td>
                <a href="/detailAccessoire/{{ $accessoire->idarticle}}">
                    {{$accessoire->reference}}
                </a>
            </td>
            <td>
                {{$accessoire->nomarticle}}
            </td>
            <td>
                {{$accessoire->prix.'€'}}
            </td>
        </tr>
    @endforeach
    
</table>
</div>
    @include('filtre-accessoires')

</div>

@endsection

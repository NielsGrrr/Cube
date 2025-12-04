
@extends('layouts.app')

@section('categorie-menu')

    @include('categorie-list')

@endsection


@section('content')

<table class="tabAccessoires">
    @foreach ($accessoires as $accessoire)    
        <tr>
            <td>
                {{$accessoire->reference}}
            </td>
            <td>
                {{$accessoire->nomarticle}}
            </td>
            <td>
                {{$accessoire->prix}}
            </td>
        </tr>
    @endforeach
    
</table>

@endsection

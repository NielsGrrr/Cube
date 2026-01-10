@extends('layouts.app')


    

@section('content')
<link rel="stylesheet" type="text/css" href="{{ asset('css/styleFAQ.css') }}"/>

<div class="container">
    <h1>Foire Aux Questions</h1>

    @if($categoriesQuestion->isEmpty())
        <p style="text-align: center;">Aucune question disponible pour le moment.</p>
    @else
        @foreach($categoriesQuestion as $categoryQuestion)
            
            <h2 class="category-title">{{ $categoryQuestion->nomcatquestion }}</h2>

            @foreach($categoryQuestion->Questions as $question)
                <details>
                    <summary>{{ $question->question }}</summary>
                    <div class="answer">
                        {!! nl2br(e($question->reponse)) !!}
                    </div>
                </details>
            @endforeach

        @endforeach
    @endif
</div>

@endsection
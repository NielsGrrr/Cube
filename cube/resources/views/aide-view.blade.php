
@extends('layouts.app')
<link rel="stylesheet" type="text/css" href="{{asset('css/styleFAQ.css')}}"/>
@section('content')

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foire Aux Questions</title>
    <style>
        /* CSS Basique pour la mise en page */
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            line-height: 1.5;
            padding: 2rem;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            color: #111827;
            margin-bottom: 2rem;
        }
        .category-title {
            color: #2563eb; /* Bleu */
            font-size: 1.5rem;
            margin-top: 2rem;
            margin-bottom: 1rem;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 0.5rem;
        }
        
        /* Style de l'accordéon */
        details {
            background-color: white;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        summary {
            padding: 1rem;
            cursor: pointer;
            font-weight: 600;
            list-style: none; /* Cache la flèche par défaut sur certains navigateurs */
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Petite flèche personnalisée */
        summary::after {
            content: '+';
            font-size: 1.5rem;
            color: #6b7280;
        }
        
        details[open] summary::after {
            content: '-';
        }

        /* Enlever la flèche par défaut de Chrome/Safari */
        summary::-webkit-details-marker {
            display: none;
        }

        .answer {
            padding: 1rem;
            padding-top: 0;
            color: #4b5563;
            border-top: 1px solid #f3f4f6;
            background-color: #f9fafb;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Foire Aux Questions</h1>

    @if($categories->isEmpty())
        <p style="text-align: center;">Aucune question disponible pour le moment.</p>
    @else
        @foreach($categories as $category)
            
            <h2 class="category-title">{{ $category->nomcatquestion }}</h2>

            @foreach($category->Questions as $question)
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

</body>
</html>
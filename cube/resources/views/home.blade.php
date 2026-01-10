@extends('layouts.app')


@section('content')

<section style="
    position: relative; 
    min-height: 70vh; 
    display: flex; 
    align-items: center; 
    justify-content: flex-start; /* Aligné à gauche pour un look plus moderne */
    background: #f8f9fa; /* Fond clair */
    overflow: hidden;
    padding: 5% 10%;
">
    <div style="
        position: absolute;
        right: -5%;
        top: 50%;
        transform: translateY(-50%);
        width: 60%;
        height: 100%;
        background: url('https://www.cubebikes.fr/img/cms/CUBE%20Mavic%20Collective/2025/Chamonix%20-%20Zermatt/DSC01271.jpg') no-repeat center right;
        background-size: contain;
        opacity: 0.9;
        z-index: 1;
    "></div>

    <div style="position: relative; z-index: 2; max-width: 600px;">
        <h1 style="
            font-size: clamp(3rem, 10vw, 5rem); 
            font-weight: 900; 
            color: #000000; 
            text-transform: uppercase; 
            letter-spacing: -2px;
            line-height: 0.9;
            margin-bottom: 20px;
        ">
           <span style="color: #e30613;">LES <br></span> ECHECS <span style="color: #e30613;">N'EXISTENT PAS</span>
        </h1>
        
        <p style="
            color: #444; 
            font-size: 1.1rem; 
            border-left: 4px solid #e30613; 
            padding-left: 20px; 
            margin-bottom: 40px;
            max-width: 450px;
        ">
            Bienvenue dans l'univers Cube. L'ingénierie au service de la performance. Découvrez tous nos vélos
        </p>

        <a href="{{ route('velo.index') }}" style="
            display: inline-flex;
            align-items: center;
            background-color: #000000;
            color: #ffffff;
            padding: 18px 40px;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: none;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border: 2px solid #000000;
        " onmouseover="this.style.backgroundColor='#e30613'; this.style.borderColor='#e30613';" 
           onmouseout="this.style.backgroundColor='#000000'; this.style.borderColor='#000000';">
            Voir les vélos
            <span style="margin-left: 15px;">→</span>
        </a>
    </div>
</section>
@endsection
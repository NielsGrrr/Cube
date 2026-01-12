@extends('layouts.app')


@section('content')

<!-- @include('cookies-pop_up') -->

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
        <div id="promoVideoContainer" class="video-promo-wrapper">
                
                <button onclick="closeVideo()" class="btn-close-video" title="Fermer la vidéo">
                    ✖ Fermer
                </button>

                <div class="youtube_player" 
                    videoID="1C16LwrpdQc" 
                    width="560" 
                    height="315" 
                    theme="dark" 
                    rel="0" 
                    controls="1" 
                    showinfo="1" 
                    autoplay="1"
                    mute="1">
                </div>
            </div>
        @include('categorie-list')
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

<style>
    /* Le conteneur qui tient la vidéo et le bouton */
.video-promo-wrapper {
    position: relative; /* Important pour placer le bouton par dessus */
    max-width: 800px;
    margin: 20px auto; /* Centré */
    padding-top: 30px; /* De la place pour le bouton */
    text-align: center;
}

/* Le style du bouton fermer */
.btn-close-video {
    position: absolute;
    top: 0;
    right: 10px; /* En haut à droite */
    background-color: #333;
    color: white;
    border: none;
    padding: 5px 10px;
    cursor: pointer;
    border-radius: 5px;
    font-size: 14px;
    z-index: 10; /* Pour être sûr qu'il est au-dessus de la vidéo */
}

.btn-close-video:hover {
    background-color: #ff0000; /* Devient rouge au survol */
}

/* Style de la vidéo (Responsive) */
.video-promo-wrapper iframe, .video-promo-wrapper .youtube_player {
    width: 100% !important;
    aspect-ratio: 16 / 9;
    height: auto !important;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
</style>


<script>
    function closeVideo() {
        const videoContainer = document.getElementById('promoVideoContainer');
        if (videoContainer) {
            videoContainer.remove(); 
        }
    }
</script>
@endsection
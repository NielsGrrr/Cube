@if($photos && $photos->article && $photos->article->photos->count() > 0)
    <div class="carousel">
        <button class="carousel-btn prev" onclick="changeSlide(-1)">❮</button>
        
        <div class="carousel-images">
            @foreach($photos->article->photos as $index => $photo)
                <div class="carousel-slide {{ $index === 0 ? 'active' : '' }}">
                    <img src="{{ asset('img/' . trim($photo->lienphoto)) }}" alt="Photo du vélo">
                </div>
            @endforeach
        </div>
        
        <button class="carousel-btn next" onclick="changeSlide(1)">❯</button>
        
        <div class="carousel-dots">
            @foreach($photos->article->photos as $index => $photo)
                <span class="dot {{ $index === 0 ? 'active' : '' }}" onclick="goToSlide({{ $index }})"></span>
            @endforeach
        </div>

        @if(isset($infos) && $infos->lienvue360)
            <button id="open360Button" class="btn-360">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z" fill="currentColor"/>
                    <path d="M12 6c-3.31 0-6 2.69-6 6s2.69 6 6 6 6-2.69 6-6-2.69-6-6-6zm0 10c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4z" fill="currentColor"/>
                </svg>
                <span>360°</span>
            </button>
        @endif
    </div>

    <div id="imageModal" class="image-modal">
        <span class="close-modal">&times;</span>
        <img class="modal-content" id="zoomedImage">
        <button class="modal-nav prev" onclick="zoomPrevImage()">❮</button>
        <button class="modal-nav next" onclick="zoomNextImage()">❯</button>
    </div>
@else
    <p>Aucune photo disponible pour ce vélo.</p>
@endif
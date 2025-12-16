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
    </div>

    <!-- Modal de zoom -->
    <div id="imageModal" class="image-modal">
        <span class="close-modal">&times;</span>
        <img class="modal-content" id="zoomedImage">
        <button class="modal-nav prev" onclick="zoomPrevImage()">❮</button>
        <button class="modal-nav next" onclick="zoomNextImage()">❯</button>
    </div>
@else
    <p>Aucune photo disponible pour cet accessoire.</p>
@endif
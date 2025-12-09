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
@else
    <p>Aucune photo disponible pour cet accessoire.</p>
@endif
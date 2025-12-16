@extends('layouts.app')

<link rel="stylesheet" type="text/css" href="{{asset('css/styleAccessoireView.css')}}"/>

@section('content')
<div id="accessoireContainer">
    <div id="photoAndFicheColumn">
        <div id="photosAccessoireContainer">
            @include('accessoire-photos', ['photos' => $photos])
        </div>

        <div id="ficheTechniqueAccessoire">
            @include('accessoire-caracteristiques', ['caracteristiques'=>$caracteristiques, 'accessoire'=>$infos])
        </div>
    </div>

    <div id="infosAccessoireColumn">
        <div id="infosAccessoire">
            @include('accessoire-infos', ['infos'=>$infos])
        </div>
    </div>
</div>

<div id="accessoireSimilaireContainer">
    <div id="accessoireSimilaireSection">
        @include('accessoire-similaire', ['accessoiresSimilaires' => $infos->accessoiresSimilaires])
    </div>
</div>

<script>
let currentSlide = 0;
let currentZoomedIndex = 0;
const allImages = [];
let isZoomedIn = false;
let scale = 1;
let translateX = 0;
let translateY = 0;
let isDragging = false;
let hasDragged = false;
let startX, startY;

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    // Récupère toutes les images
    const images = document.querySelectorAll(".carousel-slide img");
    
    images.forEach((image, index) => {
        allImages.push(image.src);
        
        image.addEventListener('click', () => {
            openZoom(index);
        });
    });
    
    // Gestion du zoom dans la modal
    const zoomedImage = document.getElementById('zoomedImage');
    if (zoomedImage) {
        zoomedImage.addEventListener('click', toggleZoom);
        zoomedImage.addEventListener('mousedown', startDrag);
        document.addEventListener('mousemove', drag);
        document.addEventListener('mouseup', stopDrag);
        zoomedImage.addEventListener('touchstart', handleTouchStart);
        zoomedImage.addEventListener('touchmove', handleTouchMove);
        zoomedImage.addEventListener('touchend', stopDrag);
        zoomedImage.addEventListener('wheel', handleWheel, { passive: false });
    }
    
    // Fermer avec le bouton X
    const closeBtn = document.querySelector('.close-modal');
    if (closeBtn) {
        closeBtn.addEventListener('click', closeZoom);
    }
    
    // Fermer en cliquant en dehors de l'image
    const modal = document.getElementById('imageModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeZoom();
            }
        });
    }
    
    // Fermer avec la touche Échap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeZoom();
        }
        if (e.key === 'ArrowLeft' && !isZoomedIn) {
            zoomPrevImage();
        }
        if (e.key === 'ArrowRight' && !isZoomedIn) {
            zoomNextImage();
        }
    });

    // Gestion des accordéons
    const titres = document.querySelectorAll('.titreficheTechnique');
    titres.forEach(titre => {
        titre.addEventListener('click', function() {
            this.classList.toggle('active');
            const content = this.nextElementSibling;
            if (content) {
                content.classList.toggle('show');
            }
        });
    });
});

function openZoom(index) {
    currentZoomedIndex = index;
    const modal = document.getElementById('imageModal');
    const zoomedImage = document.getElementById('zoomedImage');
    
    zoomedImage.src = allImages[currentZoomedIndex];
    modal.classList.add('active');
    resetZoom();
    document.body.style.overflow = 'hidden';
}

function closeZoom() {
    const modal = document.getElementById('imageModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
    resetZoom();
}

function resetZoom() {
    isZoomedIn = false;
    scale = 1;
    translateX = 0;
    translateY = 0;
    updateImageTransform();
    
    const zoomedImage = document.getElementById('zoomedImage');
    if (zoomedImage) {
        zoomedImage.style.cursor = 'zoom-in';
    }
}

function toggleZoom(e) {
    if (hasDragged) {
        hasDragged = false;
        return;
    }
    e.stopPropagation();
    
    if (!isZoomedIn) {
        isZoomedIn = true;
        scale = 2.5;
        
        const rect = e.target.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        translateX = (rect.width / 2 - x) * (scale - 1);
        translateY = (rect.height / 2 - y) * (scale - 1);
        
        e.target.style.cursor = 'grab';
    } else {
        resetZoom();
    }
    
    updateImageTransform();
}

function updateImageTransform() {
    const zoomedImage = document.getElementById('zoomedImage');
    if (zoomedImage) {
        zoomedImage.style.transform = `scale(${scale}) translate(${translateX / scale}px, ${translateY / scale}px)`;
        zoomedImage.style.transition = isDragging ? 'none' : 'transform 0.3s ease';
    }
}

function startDrag(e) {
    if (!isZoomedIn) return;
    
    isDragging = true;
    hasDragged = false;
    startX = e.clientX - translateX;
    startY = e.clientY - translateY;
    
    const zoomedImage = document.getElementById('zoomedImage');
    if (zoomedImage) {
        zoomedImage.style.cursor = 'grabbing';
    }
    
    e.preventDefault();
}

function drag(e) {
    if (!isDragging || !isZoomedIn) return;
    
    const newTranslateX = e.clientX - startX;
    const newTranslateY = e.clientY - startY;
    
    if (Math.abs(newTranslateX - translateX) > 5 || Math.abs(newTranslateY - translateY) > 5) {
        hasDragged = true;
    }
    
    translateX = newTranslateX;
    translateY = newTranslateY;
    
    updateImageTransform();
}

function stopDrag() {
    if (!isZoomedIn) return;
    
    isDragging = false;
    
    const zoomedImage = document.getElementById('zoomedImage');
    if (zoomedImage) {
        zoomedImage.style.cursor = 'grab';
    }
}

let touchStartX, touchStartY;

function handleTouchStart(e) {
    if (!isZoomedIn) return;
    
    const touch = e.touches[0];
    isDragging = true;
    hasDragged = false;
    touchStartX = touch.clientX - translateX;
    touchStartY = touch.clientY - translateY;
    
    e.preventDefault();
}

function handleTouchMove(e) {
    if (!isDragging || !isZoomedIn) return;
    
    const touch = e.touches[0];
    const newTranslateX = touch.clientX - touchStartX;
    const newTranslateY = touch.clientY - touchStartY;
    
    if (Math.abs(newTranslateX - translateX) > 5 || Math.abs(newTranslateY - translateY) > 5) {
        hasDragged = true;
    }
    
    translateX = newTranslateX;
    translateY = newTranslateY;
    
    updateImageTransform();
    e.preventDefault();
}

function handleWheel(e) {
    e.preventDefault();
    
    const delta = e.deltaY > 0 ? -0.1 : 0.1;
    const newScale = Math.max(1, Math.min(5, scale + delta));
    
    if (newScale > 1) {
        isZoomedIn = true;
        scale = newScale;
        updateImageTransform();
        e.target.style.cursor = 'grab';
    } else {
        resetZoom();
    }
}

function zoomPrevImage() {
    currentZoomedIndex = (currentZoomedIndex - 1 + allImages.length) % allImages.length;
    document.getElementById('zoomedImage').src = allImages[currentZoomedIndex];
    resetZoom();
}

function zoomNextImage() {
    currentZoomedIndex = (currentZoomedIndex + 1) % allImages.length;
    document.getElementById('zoomedImage').src = allImages[currentZoomedIndex];
    resetZoom();
}

function showSlide(n) {
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.dot');
    
    if (n >= slides.length) currentSlide = 0;
    if (n < 0) currentSlide = slides.length - 1;
    
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    
    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
}

function changeSlide(direction) {
    currentSlide += direction;
    showSlide(currentSlide);
}

function goToSlide(n) {
    currentSlide = n;
    showSlide(currentSlide);
}
</script>
@endsection
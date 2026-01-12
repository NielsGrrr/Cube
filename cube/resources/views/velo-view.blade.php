@extends('layouts.app')

<link rel="stylesheet" type="text/css" href="{{asset('css/styleVeloView.css')}}"/>

<!-- Envoie les infos dans les sous-vues correspondantes-->
@section('content')
<div id="veloContainer">
    <div id="photoAndFicheColumn">
        <div id="photosVelosContainer">
            @include('velo-photos', ['photos' => $photos, 'infos'=>$infos])
        </div>
            @include('velo-360')
        <div id="ficheTechniqueVelos">
            @include('velo-caracteristique', ['caracteristiques'=>$caracteristiques, 'velo'=>$infos])
        </div>
    </div>

    <div id="infosVelosColumn">
        <div id="infosVelos">
            @include('velo-infos', ['infos'=>$infos])
        </div>
    </div>
</div>

<div id="velosSimilairesContainer">
       @include('velo-similaire', ['velosSimilaires' => $infos->velosSimilaires])
</div>

<div id="calculateurTailleContainer">
        @include('velo-taille-cadre', ['infos'=>$infos])
</div>

<!-- Script pour les différentes modales (zoom, vue-360) et la navigation des photos-->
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
    //fonctionnement du caroussel
    document.addEventListener('DOMContentLoaded', function () {
    const images = document.querySelectorAll(".carousel-slide img");
    images.forEach((image, index) => {
        allImages.push(image.src);
        image.addEventListener('click', () => {
            openZoom(index);
        });
    });
    //fonctions du zoom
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

    const closeBtn = document.querySelector('.close-modal');
    if (closeBtn) {
        closeBtn.addEventListener('click', closeZoom);
    }

    const modal = document.getElementById('imageModal');
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                closeZoom();
            }
        });
    }
    //navigation et fermeture du zoom avec les touches
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeZoom();
            const modal360 = document.getElementById('modal360');
            if (modal360 && modal360.classList.contains('active')) {
                modal360.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        }
        if (e.key === 'ArrowLeft' && !isZoomedIn) {
            zoomPrevImage();
        }
        if (e.key === 'ArrowRight' && !isZoomedIn) {
            zoomNextImage();
        }
    });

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
//caroussel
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
//zoom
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
//déplacement image zoomée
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
//vue 360
let viewer360 = {
    container: null,
    image: null,
    overlay: null,
    loading: null,
    loadingPercent: null,
    isDragging: false,
    startX: 0,
    currentFrame: 1,
    totalFrames: 20,
    baseUrl: '',
    images: [],
    isLoading: true,
    loadedImages: 0
};

document.addEventListener('DOMContentLoaded', function() {
    if (typeof window.vue360Config !== 'undefined') {
        viewer360.container = document.getElementById('viewer360');
        viewer360.image = document.getElementById('viewer360Image');
        viewer360.overlay = document.querySelector('.viewer-360-overlay');
        viewer360.loading = document.querySelector('.viewer-360-loading');
        viewer360.loadingPercent = document.getElementById('loadingPercent');
        
        viewer360.baseUrl = window.vue360Config.baseUrl;
        viewer360.totalFrames = window.vue360Config.totalFrames;
    }
    
    const openBtn = document.getElementById('open360Button');
    const closeBtn = document.getElementById('close360Button');
    const modal360 = document.getElementById('modal360');
    
    if (openBtn) {
        openBtn.addEventListener('click', function() {
            if (modal360) {
                modal360.classList.add('active');
                document.body.style.overflow = 'hidden';
                
                if (viewer360.container && viewer360.images.length === 0) {
                    init360Viewer();
                }
            }
        });
    }
    
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            if (modal360) {
                modal360.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
    }
    
    if (modal360) {
        modal360.addEventListener('click', function(e) {
            if (e.target === modal360) {
                modal360.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
    }
});

function init360Viewer() {
    //on ne stockes qu'une image dans la base qui se finit par le numéro d'image de la vue360
    //Les vues sont composées de 20 images qui défile, ce n'est pas de la 3D, comme sur le vrai site
    const urlParts = viewer360.baseUrl.match(/^(.+_)(\d+)(\.jpg)$/);
    
    if (!urlParts) {
        console.error('Format d\'URL invalide pour la vue 360');
        return;
    }
    
    const prefix = urlParts[1];
    const suffix = urlParts[3];
    
    preload360Images(prefix, suffix);
    
    viewer360.container.addEventListener('mousedown', start360Drag);
    document.addEventListener('mousemove', drag360);
    document.addEventListener('mouseup', stop360Drag);
    
    viewer360.container.addEventListener('touchstart', handle360TouchStart);
    viewer360.container.addEventListener('touchmove', handle360TouchMove);
    viewer360.container.addEventListener('touchend', stop360Drag);
}

function preload360Images(prefix, suffix) {
    for (let i = 1; i <= viewer360.totalFrames; i++) {
        const img = new Image();
        const frameNumber = String(i).padStart(2, '0');
        img.src = `${prefix}${frameNumber}${suffix}`;
        
        img.onload = () => {
            viewer360.loadedImages++;
            updateLoadingProgress();
            
            if (viewer360.loadedImages === 1) {
                viewer360.image.src = img.src;
            }
        };
        
        img.onerror = () => {
            console.error(`Erreur de chargement: ${img.src}`);
            viewer360.loadedImages++;
            updateLoadingProgress();
        };
        
        viewer360.images.push(img);
    }
}

function updateLoadingProgress() {
    const percent = Math.round((viewer360.loadedImages / viewer360.totalFrames) * 100);
    
    if (viewer360.loadingPercent) {
        viewer360.loadingPercent.textContent = percent;
    }
    
    if (viewer360.loadedImages === viewer360.totalFrames) {
        viewer360.isLoading = false;
        
        if (viewer360.loading) {
            viewer360.loading.classList.add('hidden');
        }
    }
}

function start360Drag(e) {
    if (viewer360.isLoading) return;
    
    viewer360.isDragging = true;
    viewer360.startX = e.clientX || e.touches[0].clientX;
    viewer360.container.classList.add('active');
    
    if (viewer360.overlay) {
        viewer360.overlay.style.opacity = '0';
    }
    
    e.preventDefault();
}

function drag360(e) {
    if (!viewer360.isDragging || viewer360.isLoading) return;
    
    const currentX = e.clientX || (e.touches && e.touches[0].clientX);
    const deltaX = currentX - viewer360.startX;
    
    const sensitivity = 10;
    const frameDelta = Math.floor(deltaX / sensitivity);
    
    if (frameDelta !== 0) {
        viewer360.currentFrame -= frameDelta;
        
        if (viewer360.currentFrame > viewer360.totalFrames) {
            viewer360.currentFrame = 1;
        } else if (viewer360.currentFrame < 1) {
            viewer360.currentFrame = viewer360.totalFrames;
        }
        
        update360Frame();
        viewer360.startX = currentX;
    }
}

function stop360Drag() {
    viewer360.isDragging = false;
}

function handle360TouchStart(e) {
    e.preventDefault();
    start360Drag(e.touches[0]);
}

function handle360TouchMove(e) {
    e.preventDefault();
    if (viewer360.isDragging) {
        drag360(e.touches[0]);
    }
}

function update360Frame() {
    if (viewer360.image && viewer360.images[viewer360.currentFrame - 1]) {
        viewer360.image.src = viewer360.images[viewer360.currentFrame - 1].src;
    }
}
</script>

{{-- MODALE DES DISPOS EN MAGASIN --}}
<div id="modaleDispos" class="modaleOverlay">
    <div class="modaleContent">
        <span class="closeModale">&times;</span>

        <div class="modaleHeader">
               <h2>DISPONIBILITÉS EN MAGASIN</h2>
        </div>

        <div class="modaleBody">
            <div class="barreRecherche">
                <input id="barreRechercheInput" type="text" placeholder="Saisir le nom du magasin ou une ville...">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>       
        </div>

        <div class="listeMagasins">
            @forelse($allMagasins as $magasin)
                @php
                    $magasinLie = $infos->magasins->where('idnommagasin', $magasin->idnommagasin)->first();
                    $estEnStock = $magasinLie && $magasinLie->pivot->disponibilite == 1;
                @endphp

                <div class="magasinItem">
                    <h3>{{ $magasin->nommagasin }}</h3>

                    @if($estEnStock)
                        <span class="textGreen">● Disponible en magasin</span>

                        <x-infobulle tooltip="Ce vélo est disponible à la vente dans au moins un de nos magasins partenaires !"/>
                    @else
                        <span class="textRed">● Indisponible en magasin</span>

                        <x-infobulle tooltip="Ce vélo n'est disponible dans aucun de nos magasins partenaires."/>
                    @endif
                </div>
            @empty
                <div class="noMagasin">
                    <p>Aucun magasin partenaire trouvé pour ce vélo.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const modal = document.getElementById('modaleDispos');
            const btn = document.getElementById('whiteButton');
            const span = document.querySelector('.closeModale');

            btn.addEventListener('click', function() {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden'; //Empêche de scroller la page derrière la modale
            });

            span.addEventListener('click', function() {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto'; //Réactive le scroll de la page
            });
            
            //Fermer la modale en cliquant en dehors de celle-ci
            window.addEventListener('click', function(event) {
                if(event.target == modal) {
                    modal.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });


            const searchInput = document.getElementById('barreRechercheInput');
            const storeItems = document.querySelectorAll('.magasinItem');
            const noResultDiv = document.querySelector('.noMagasin');

            if(searchInput) {
                searchInput.addEventListener('keyup', function(e) {
                    const searchItem = e.target.value.toLowerCase().trim();
                    let visibleCount = 0;

                    storeItems.forEach(function(item) {
                        const storeName = item.querySelector('h3').textContent.toLowerCase();

                        if(storeName.includes(searchItem)) {
                            item.style.display = 'block';
                            visibleCount++;
                        } else {
                            item.style.display = 'none';
                        }
                    });
                    
                    if(visibleCount === 0) {
                        if(noResultMsg) noResultMsg.style.display = 'block';
                    } 
                    else {
                        if(noResultMsg) noResultMsg.style.display = 'none';
                    }

                });
            }
        });
    </script>
@endsection
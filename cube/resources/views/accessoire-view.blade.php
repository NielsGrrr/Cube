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

<script>
    let currentSlide = 0;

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
    
    document.addEventListener('DOMContentLoaded', function() {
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
</script>
@endsection
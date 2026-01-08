@extends('layouts.dashboard')

{{-- Page d'ajout d'adresses --}}
@section('dashboard-content')
    <link rel="stylesheet" href="{{ asset('css/address-autocomplete.css') }}">

    <h1>AJOUTER UNE ADRESSE</h1>

    {{-- Formulaire d'ajout d'adresse --}}
    <div class="cube-form">
        <form method="post" action="{{ url('mon-compte/adresses/save') }}">
            @csrf

            {{-- Recherche d'adresse via API gouv--}}
            <div class="search-container">
                <label for="search" class="search-label">Rechercher une adresse (Automatique)</label>

                <input type="text" id="search" placeholder="Commencez à taper votre adresse..." autocomplete="off">

                <ul id="suggestions"></ul>
            </div>

            <hr class="form-separator">

            <div class="form-row">
                <div class="form-col">
                    <label>Rue *</label>
                    <input type="text" name="rue" id="rue" value="{{ old('rue') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label>Ville *</label>
                    <input type="text" name="ville" id="ville" value="{{ old('ville') }}" required>
                </div>
                <div class="form-col">
                    <label>Code Postal *</label>
                    <input type="text" name="codepostal" id="codepostal" value="{{ old('codepostal') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label>Pays *</label>
                    <input type="text" name="pays" id="pays" value="{{ old('pays', 'France') }}" required>
                </div>
                <div class="form-col"></div>
            </div>

            <button type="submit" class="btn-primary">ENREGISTRER L'ADRESSE</button>
        </form>
    </div>

    {{-- Script de recherche d'adresse via API gouv --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('search');
            const suggestionsList = document.getElementById('suggestions');
            const rueInput = document.getElementById('rue');
            const villeInput = document.getElementById('ville');
            const cpInput = document.getElementById('codepostal');
            const paysInput = document.getElementById('pays');
            let timeout = null;

            searchInput.addEventListener('input', function () {
                const query = this.value;

                if (query.length < 3) {
                    suggestionsList.style.display = 'none';
                    return;
                }

                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    fetch(`https://api-adresse.data.gouv.fr/search/?q=${encodeURIComponent(query)}&limit=5`)
                        .then(response => response.json())
                        .then(data => {
                            suggestionsList.innerHTML = '';

                            if (data.features.length > 0) {
                                suggestionsList.style.display = 'block';

                                data.features.forEach(feature => {
                                    const li = document.createElement('li');
                                    li.classList.add('suggestion-item');
                                    li.textContent = feature.properties.label;

                                    li.addEventListener('click', () => {
                                        rueInput.value = feature.properties.name;
                                        villeInput.value = feature.properties.city;
                                        cpInput.value = feature.properties.postcode;
                                        paysInput.value = "France";

                                        searchInput.value = feature.properties.label;
                                        suggestionsList.style.display = 'none';
                                    });

                                    suggestionsList.appendChild(li);
                                });
                            } else {
                                suggestionsList.style.display = 'none';
                            }
                        })
                        .catch(err => console.error(err));
                }, 300);
            });

            document.addEventListener('click', function (e) {
                if (e.target !== searchInput && e.target !== suggestionsList) {
                    suggestionsList.style.display = 'none';
                }
            });
        });
    </script>
@endsection
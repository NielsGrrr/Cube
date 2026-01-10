@extends('layouts.app')

@section('content')

    <link rel="stylesheet" href="{{ asset('css/styleContact.css') }}">

    <div class="contact-container">

        @if (session('status'))
            <div class="alert-success">
                {{ session('status') }}
            </div>
        @endif

        {{-- Section Formulaire --}}
        <div class="contact-form-section">

            <form action="{{ url('/contact/message') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Objet --}}
                <div class="form-row single-col mb-1-5">
                    <div class="form-col">
                        <label for="objet">Objet</label>
                        <select name="objet" id="objet">
                            <option value="service-clients">Service Client</option>
                            <option value="sav">Service Après-Vente</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                </div>

                {{-- Email --}}
                <div class="form-row single-col mb-1-5">
                    <div class="form-col">
                        <label for="email">Adresse e-mail*</label>
                        <input type="email" name="email" id="email" value="{{ auth()->user()->email ?? '' }}"
                            class="highlight-input" required>
                    </div>
                </div>

                {{-- Nom & Prénom --}}
                <div class="form-row mb-1-5">
                    <div class="form-col">
                        <label for="nom">Nom*</label>
                        <input type="text" name="nom" id="nom" value="{{ auth()->user()->nomclient ?? '' }}"
                            class="highlight-input" required>
                    </div>
                    <div class="form-col">
                        <label for="prenom">Prénom*</label>
                        <input type="text" name="prenom" id="prenom" value="{{ auth()->user()->prenomclient ?? '' }}"
                            class="highlight-input" required>
                    </div>
                </div>

                {{-- Téléphone --}}
                <div class="form-row single-col mb-1-5">
                    <div class="form-col">
                        <label for="telephone">Téléphone*</label>
                        <input type="text" name="telephone" id="telephone" value="{{ auth()->user()->mobile ?? '' }}"
                            class="highlight-input" required>
                    </div>
                </div>

                {{-- Message --}}
                <div class="form-row single-col mb-1-5">
                    <div class="form-col">
                        <label for="message">Message*</label>
                        <textarea name="message" id="message" rows="5" placeholder="Comment pouvons-nous aider ?"
                            required></textarea>
                    </div>
                </div>

                {{-- Pièce Jointe --}}
                <div class="mb-2 file-upload-wrapper">
                    <label>
                        <span class="file-upload-icon">+</span>
                        Ajouter vos pièces jointes
                        <input type="file" name="attachment">
                    </label>
                </div>

                {{-- Checkbox RGPD --}}
                <div class="checkbox-group clean mb-2">
                    <label>
                        <input type="checkbox" name="rgpd" required>
                        <span>
                            En envoyant votre message, vous acceptez nos <a href="#">conditions générales</a> et notre <a
                                href="#">politique de confidentialité & cookies</a>.
                        </span>
                    </label>
                </div>

                <p class="text-danger form-required-note">*Merci de compléter les champs obligatoires</p>

                <button type="submit" class="btn-primary">
                    <span>▶</span> Envoyer
                </button>

            </form>
        </div>


        {{-- Section Sidebar (Droite) --}}
        <div class="contact-sidebar">
            <h2 class="sidebar-title">CONTACTEZ LE MAGASIN LE PLUS PROCHE</h2>

            <a href="#" class="btn-primary btn-full">
                <span>▶</span> Trouver votre magasin
            </a>
        </div>

    </div>

@endsection
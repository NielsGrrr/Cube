@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/styleContact.css') }}">

    <div class="contact-container">

    @if (session('status'))
    <div class="alert-success" style="background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
        {{ session('status') }}
    </div>
@endif
        <div class="contact-form-section">

            <form action="{{ url('/contact/message') }}" method="POST"> @csrf

                <div class="form-row single-col mb-1-5">
                    <div class="form-col">
                        <label for="objet">Objet</label>
                        <select name="objet" id="objet"
                            style="width: 100%; padding: 10px 0; border: none; border-bottom: 1px solid #ddd; background: transparent; font-size: 0.95rem; font-weight: 500; outline: none;">
                            <option value="service-clients">1. Service Clients</option>
                            <option value="sav">2. Service Après-Vente</option>
                        </select>
                    </div>
                </div>

                <div class="form-row single-col mb-1-5">
                    <div class="form-col">
                        <label for="email">Adresse e-mail*</label>
                        <input type="email" name="email" id="email" value="{{ auth()->user()->email ?? '' }}"
                            class="highlight-input" required>
                    </div>
                </div>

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

                <div class="form-row single-col mb-1-5">
                    <div class="form-col">
                        <label for="telephone">Téléphone*</label>
                        <input type="text" name="telephone" id="telephone" value="{{ auth()->user()->mobile ?? '' }}"
                            class="highlight-input" required>
                    </div>
                </div>

                <div class="form-row single-col mb-1-5">
                    <div class="form-col">
                        <label for="message">Message*</label>
                        <textarea name="message" id="message" rows="5" placeholder="Comment pouvons-nous aider ?"
                            required></textarea>
                    </div>
                </div>

                <div class="mb-2">
                    <label
                        style="display: flex; align-items: center; gap: 10px; color: #999; cursor: pointer; font-weight: normal;">
                        <span
                            style="font-size: 1.2rem; border: 1px solid #ccc; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">+</span>
                        Ajouter vos pièces jointes
                        <input type="file" style="display: none;">
                    </label>
                </div>

                <div class="checkbox-group clean mb-2">
                    <label>
                        <input type="checkbox" name="rgpd" required>
                        <span>
                            En envoyant votre message, vous acceptez nos <a href="#">conditions générales</a> et notre <a
                                href="#">politique de confidentialité & cookies</a>.
                        </span>
                    </label>
                </div>

                <p class="text-danger" style="margin-bottom: 20px;">*Merci de compléter les champs obligatoires</p>

                <button type="submit" class="btn-primary" style="background-color: #444; padding: 15px 30px;">
                    <span>▶</span> Envoyer
                </button>

            </form>
        </div>


        <div class="contact-sidebar">
            <h2 class="sidebar-title">CONTACTEZ LE MAGASIN LE PLUS PROCHE</h2>

            <a href="#" class="btn-primary btn-full"
                style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                <span>▶</span> Trouver votre magasin
            </a>
        </div>

    </div>

@endsection
@extends('layouts.app')

@php
    $id = $client->idclient;
@endphp

@section('content')
    <section class="dashboard-container">
        {{-- 1. LA SIDEBAR NOIRE (Gauche) --}}
        <aside class="dashboard-sidebar">
            <div class="user-info">
                {{-- Affichage style "Niels S." --}}
                <h2>{{ $client->prenomclient }} {{ substr($client->nomclient, 0, 1) }}.</h2>

                {{-- 1. Le lien visuel (On garde votre style CUBE) --}}
                {{-- On ajoute onclick pour déclencher le formulaire --}}
                <a href="#" class="logout-link"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Se déconnecter
                </a>

                {{-- 2. Le formulaire invisible qui fait le vrai travail (POST) --}}
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>

            <nav>
                <ul>
                    {{-- TABLEAU DE BORD --}}
                    {{-- La classe {{ Request::is(...) ? 'active' : '' }} permet de colorer le lien en rouge si on est sur
                    la page --}}
                    <li>
                        <a href="{{ url("/mon-compte") }}" class="{{ Request::is('client/' . $id) ? 'active' : '' }}">
                            Mon Tableau de bord
                        </a>
                    </li>

                    {{-- PROFIL --}}
                    <li>
                        <a href="{{ url("/mon-compte/profile") }}"
                            class="{{ Request::is('*profile*') ? 'active' : '' }}">
                            Mon Profil
                        </a>
                    </li>

                    {{-- COMMANDES --}}
                    <li>
                        <a href="#" class="{{ Request::is('*commandes*') ? 'active' : '' }}">
                            Mes Commandes
                        </a>
                    </li>

                    {{-- ADRESSES (Votre logique conservée) --}}
                    <li>
                        @if ($client->adresses->isNotEmpty())
                            <a href="{{ url("/mon-compte/adresses") }}"
                                class="{{ Request::is('*address*') ? 'active' : '' }}">
                                Mes Adresses
                            </a>
                        @else
                            <a href="{{ url("/mon-compte/address/ajouter") }}"
                                class="{{ Request::is('*address*') ? 'active' : '' }}">
                                Mes Adresses
                            </a>
                        @endif
                    </li>

                    {{-- VÉLOS --}}
                    <li>
                        <a href="#" class="{{ Request::is('*velos*') ? 'active' : '' }}">
                            Mes Vélos
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        {{-- 2. LE CONTENU VARIABLE (Droite) --}}
        <main class="dashboard-content-area">
            {{-- C'est ici que s'affichera le formulaire de profil, la liste d'adresses, etc. --}}
            @yield('dashboard-content')
        </main>
    </section>
@endsection
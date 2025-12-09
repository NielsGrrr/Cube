@extends('layouts.app')

@php
    $id = $client->idclient;
@endphp

@section('content')
    <section class="dashboard-container">
        {{-- 1. LA SIDEBAR NOIRE (Gauche) --}}
        <aside class="dashboard-sidebar">
            <div class="user-info">
                {{-- Affichage style "Prénom N." --}}
                <h2>{{ $client->prenomclient }} {{ substr($client->nomclient, 0, 1) }}.</h2>

                {{-- Logout --}}
                {{-- Onclick pour déclencher le formulaire --}}
                <a href="#" class="logout-link"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Se déconnecter
                </a>

                {{-- Form invisible pour logout --}}
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>

            <nav>
                <ul>
                    {{-- TABLEAU DE BORD --}}
                    {{-- La classe {{ Request::is(...) ? 'active' : '' }} permet de colorer le lien en rouge si on est sur la page --}}
                    <li>
                        <a href="{{ url("/mon-compte") }}" class="{{ Request::is('*mon-compte') ? 'active' : '' }}">
                            Mon Tableau de bord
                        </a>
                    </li>

                    {{-- PROFIL --}}
                    <li>
                        <a href="{{ url("/mon-compte/profil") }}" class="{{ Request::is('*profil*') ? 'active' : '' }}">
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
                        <a href="{{ url("/mon-compte/adresses") }}" class="{{ Request::is('*adresses*') ? 'active' : '' }}">
                            Mes Adresses
                        </a>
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
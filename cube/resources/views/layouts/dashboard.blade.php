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
                    <li>
                        <a href="{{ url("/mon-compte") }}" class="{{ Request::is('*mon-compte') ? 'active' : '' }}">
                            Mon Tableau de bord
                        </a>
                    </li>

                    <li>
                        <a href="{{ url("/mon-compte/profil") }}" class="{{ Request::is('*profil*') ? 'active' : '' }}">
                            Mon Profil
                        </a>
                    </li>

                    <li>
                        <a href="/mon-compte/commandes" class="{{ Request::is('*commandes*') ? 'active' : '' }}">
                            Mes Commandes
                        </a>
                    </li>

                    <li>
                        <a href="{{ url("/mon-compte/adresses") }}" class="{{ Request::is('*adresses*') ? 'active' : '' }}">
                            Mes Adresses
                        </a>
                    </li>

                    <li>
                        <a href="#" class="{{ Request::is('*velos*') ? 'active' : '' }}">
                            Mes Vélos
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <main class="dashboard-content-area">
            @if (Request::is('*mon-compte'))
            @else
                <div class="dashboard-breadcrumb">
                    <a href="{{ url('/mon-compte') }}">Accueil</a>
                    @if (Request::is('*profil*'))
                        a<span> > Mon Profil</span>
                    @endif
                    @if (Request::is('*commandes*'))
                        <span> > Mes Commandes</span>
                    @endif
                    @if (Request::is('*adresses*'))
                        <span> > Mes Adresses</span>
                        @if (Request::is('*adresses/ajouter'))
                            <span> > Ajouter une adresse</span>
                        @endif
                    @endif
                    @if (Request::is('*velos*'))
                        <span> > Mes Vélos</span>
                        @if (Request::is('*velos/ajouter'))
                            <span> > Ajouter un vélo</span>
                        @endif
                    @endif
                </div>
            @endif
            @yield('dashboard-content')
        </main>
    </section>
@endsection
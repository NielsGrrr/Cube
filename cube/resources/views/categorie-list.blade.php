<nav class="header-nav">
    <ul>
        @foreach($categories as $categorie)
            @if (!$categorie->parent)
                <li>
                    <a href="{{ url('/'.$categorie->nomcategorie) }}">
                        {{ $categorie->nomcategorie }}
                    </a>

                    @if($categorie->enfant->isNotEmpty())
                        <ul>
                            @foreach($categorie->enfant as $sousCategorie)
                                <li>
                                    <a href="{{ url('/'.$categorie->nomcategorie.'/'.$sousCategorie->idcategorie) }}">
                                        {{ $sousCategorie->nomcategorie }}
                                    </a>

                                   
                                    @if($sousCategorie->enfant->isNotEmpty())
                                        <ul>
                                            @foreach($sousCategorie->enfant as $petitEnfant)
                                                <li>
                                                    <a href="{{ url('/'.$categorie->nomcategorie.'/'.$petitEnfant->idcategorie) }}">
                                                        {{ $petitEnfant->nomcategorie }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endif
        @endforeach
    
    </ul>
</nav>
<ul class="menu">
    @foreach($categories as $categorie)
        @if (!($categorie->parent))
            <a href="/{{ $categorie->nomcategorie }}">
                <li>
            
                    {{ $categorie->nomcategorie }}
                </a>
                @if($categorie->enfant->isNotEmpty())
                    <ul>
                        @foreach($categorie->enfant as $enf)
                            <li>
                                <a href="/{{ $categorie->nomcategorie }}/{{ $enf->idcategorie }}">
                                    {{ $enf->nomcategorie }}
                                </a>
                                @if($enf->enfant->isNotEmpty())
                                    <ul>
                                        @foreach($enf->enfant as $petitEnf)
                                            <li>
                                                <a href="/{{ $categorie->nomcategorie }}/{{ $petitEnf->idcategorie }}">
                                                    {{ $petitEnf->nomcategorie }}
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
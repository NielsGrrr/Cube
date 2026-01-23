<?php

namespace App\Dto;

use App\Http\Requests\StoreVeloRequest;

final readonly class VeloData
{
    public function __construct(
        public string $nommateriau,
        public string $formecadre,
        public array $idcouleur,
        public array $tailles,
        public int $idmodele,
        public int $idmillesime,
        public int $idcategorie,
        public int $idusage,
        public ?int $idtypevae,
        public ?int $idbatterie,
        public int $qtestock,
        public ?int $pourcentpromotion,
        public string $reference,
        public string $nomarticle,
        public float $prix,
        public float $poids,
        public ?string $description,
        public ?array $images,
        public ?array $caracteristiques = null
    ) {}

    public static function fromRequest(StoreVeloRequest $request): self
    {
        $data = $request->validated();
        return new self(
            $data['nommateriau'],
            $data['formecadre'],
            $data['idcouleur'],
            $data['tailles'],
            $data['idmodele'],
            $data['idmillesime'],
            $data['idcategorie'],
            $data['idusage'],
            $data['idtypevae'],
            $data['idbatterie'],
            $data['qtestock'],
            $data['pourcentpromotion'],
            $data['reference'],
            $data['nomarticle'],
            $data['prix'],
            $data['description'],
            $data['images'],
            $data['caracteristiques'] ?? null // Add null coalescing just in case
        );
    }
}
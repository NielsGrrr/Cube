<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVeloRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nommateriau' => 'required|string',
            'formecadre' => 'required|string',

            'idcouleur' => 'required|array', 
            'idcouleur.*' => 'integer|exists:couleur,idcouleur',
            'tailles' => 'required|array', 
            'tailles.*' => 'integer|exists:taille,idtaille', 
            'idmodele' => 'required|integer',
            'idmillesime' => 'required|integer',
            'idcategorie' => 'required|integer',
            'idusage' => 'required|integer',
            'idtypevae' => 'nullable|integer',
            'idbatterie' => 'nullable|integer',

            'qtestock' => 'required|integer',
            'pourcentpromotion' => 'nullable|integer',


            'reference' => 'required|string|max:20',
            'nomarticle' => 'required|string|max:100',
            'prix' => 'required|numeric',
            'poids' => 'required|numeric',
            'description' => 'nullable|string',


            'images' => 'nullable|array',
            'images.*' => 'image|max:2048',

            'caracteristiques' => 'nullable|array',
            'caracteristiques.*.idcaracteristique' => 'required_with:caracteristiques.*.valeur|integer|exists:caracteristique,idcaracteristique',
            'caracteristiques.*.valeur' => 'required_with:caracteristiques.*.idcaracteristique|string|nullable',
        ];
    }
}

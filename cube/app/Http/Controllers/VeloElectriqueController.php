<?php

namespace App\Http\Controllers;
use App\Models\Categorie;
use App\Models\Millesime;
use App\Models\Couleur;
use App\Models\VeloElectrique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VeloElectriqueController extends ArticleController
{
    protected $modelClass = VeloElectrique::class;
    protected $viewName = 'velo-electrique-list';
    protected $itemsKey = 'velosElectriques';
    protected $relations = ['batteries','categorie', 'millesime', 'couleur', 'modele', 'usage', 'article.photos'];
    protected $joinTable = 'velo';

    
}
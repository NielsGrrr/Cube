<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccessoireController;
use App\Http\Controllers\AccessoireDetailController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\VeloDetailController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\CiviliteController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\VeloController;
use App\Http\Controllers\VeloElectriqueController;
use App\Http\Controllers\AdresseController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\ModeleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StripeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [SiteController::class, "index"]);
Route::get('/contact', [SiteController::class, 'contact']);
Route::post('/contact/message', [SiteController::class, 'message']);

Route::get('/dashboard', function () {
    return redirect('/mon-compte');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/client/list', [ClientController::class, "index"]);

Route::middleware('auth')->group(function () {

    Route::get('/mon-compte', [ClientController::class, 'dashboard']);
    Route::get('/mon-compte/profil', [ClientController::class, 'profile']);
    Route::post('/mon-compte/update', [ClientController::class, 'update']);
    Route::get('mon-compte/commandes', [ClientController::class, 'commandelist']);

    Route::get('/mon-compte/adresses/', [ClientController::class, 'addresslist']);
    Route::get('/mon-compte/adresses/ajouter', [ClientController::class, 'addressadd']);
    Route::post('/mon-compte/adresses/save', [AdresseController::class, 'save']);
    Route::get('/mon-compte/adresses/delete/{idAdresse}', [AdresseController::class, 'delete']);
    Route::get('/mon-compte/adresses/edit/{idAdresse}', [AdresseController::class, 'edit']);
    Route::post('/mon-compte/adresses/update/{idAdresse}', [AdresseController::class, 'update']);
    Route::get('/mon-compte/donnees', [ClientController::class, 'donnees']);
    Route::get('/mon-compte/export', [ClientController::class, 'export']);
    Route::get('/mon-compte/delete', [ClientController::class, 'delete']);
    Route::get('/mon-compte/reinitialiser-mdp', [ClientController::class, 'reinitialiserMdp']);
});

Route::middleware('admin')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard']);
    Route::get('/admin/velos', [AdminController::class, 'velos']);
    Route::get('/client/list', [ClientController::class, "index"]);
});

Route::get('/detailVelo/{id}', [VeloDetailController::class, 'view']);
Route::get('/detailAccessoire/{id}', [AccessoireDetailController::class, 'view'])->name('accessoire.view');
;

Route::get('/categorie', [CategorieController::class, "index"]);
Route::get('/categorie/nom', [CategorieController::class, "nom"]);
Route::get('/categorie/show', [CategorieController::class, "show"])->name('categorie.show');
Route::get('/categorie/couleur', [CategorieController::class, "effetsPeinture"]);
Route::get('/categorie/millesime', [CategorieController::class, "millesime"]);

Route::get('/Vélos/dispo', [VeloController::class, "disponibilite"]);
Route::get('/Vélos/prix', [VeloController::class, "prix"]);

Route::get('/Vélos', [VeloController::class, "index"])->name('velo.index');
//Route::get('/Vélos', [VeloController::class, "index"]);
Route::get('/recherche', [VeloController::class, 'search'])->name('velos.search');
Route::get('/Vélos/{id}', [VeloController::class, "showByCategory"]);
Route::get('/Vélos Électriques', [VeloElectriqueController::class, "index"]);
Route::get('/Vélos Électriques/{id}', [VeloController::class, "showByCategory"]);

Route::get('/modele', [ModeleController::class, "FoncModele"]);


Route::get('/Accessoires', [AccessoireController::class, "index"])->name('accessoires.index');
Route::get('/Accessoires/{id}', [AccessoireController::class, "showByCategory"])->name('accessoires.category');



Route::get('/panier', [PanierController::class, 'index']);
Route::post('/panier/addVelo', [PanierController::class, 'addVelo'])->name('panier.addVelo');
Route::post('/panier/addAccessoire', [PanierController::class, 'addAccessoire'])->name('panier.addAccessoire');
Route::post('/panier/addQuantite/{idarticle}/{idCouleur}/{idTaille}', [PanierController::class, 'addQuantite'])->name('panier.plus');
Route::post('/panier/delQuantite/{idarticle}/{idCouleur}/{idTaille}', [PanierController::class, 'delQuantite'])->name('panier.moins');
Route::post('/panier/delArticle/{idarticle}/{idCouleur}/{idTaille}', [PanierController::class, 'delArticle'])->name('panier.supprimer');
Route::post('/panier/codePromo', [PanierController::class, 'codePromo'])->name('panier.codepromo');


Route::get('/paiement', [StripeController::class, 'index'])->name('paiement.index');
Route::get('/paiement/success', [StripeController::class, 'success'])->name('paiement.succes');

require __DIR__ . '/auth.php';
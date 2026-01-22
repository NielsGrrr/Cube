<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccessoireController;
use App\Http\Controllers\AccessoireDetailController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\VeloDetailController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\CiviliteController;
use App\Http\Controllers\MagasinPartenaireController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\VeloController;
use App\Http\Controllers\VeloElectriqueController;
use App\Http\Controllers\AdresseController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\ModeleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\BotManController;
use App\Http\Controllers\AideController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\TwoFactorController;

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

Route::match(['get', 'post'], '/botman', [BotManController::class, 'handle']);

Route::get('/test-mistral', function () {
    $mistral = app(\App\Services\MistralService::class);
    $context = app(\App\Services\ContextService::class);

    $smartContext = $context->getSmartContext("Bonjour, quels vélos avez-vous ?");
    $response = $mistral->chat("Bonjour, quels vélos avez-vous ?", [], $smartContext);

    return response()->json([
        'response' => $response,
        'context_length' => strlen($smartContext),
    ]);
});

Route::get('/', [SiteController::class, "index"]);
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact/message', [SiteController::class, 'message']);
Route::get('/cgu', [SiteController::class, 'cgu']);

Route::get('/dashboard', function () {
    return redirect('/mon-compte');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/client/list', [ClientController::class, "index"]);


Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
// Routes 2FA
Route::get('verify/2fa', [TwoFactorController::class, 'index'])->name('2fa.index');
Route::post('verify/2fa', [TwoFactorController::class, 'store'])->name('2fa.store');
Route::post('verify/2fa/resend', [TwoFactorController::class, 'resend'])->name('2fa.resend');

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
    Route::get('/admin/velos/ajouter', [AdminController::class, 'veloAdd']);
    Route::post('/admin/velos/create', [VeloController::class, 'store']);
    Route::post('/admin/quick-create/modele', [ModeleController::class, 'storeModele']);
    Route::post('/admin/quick-create/categorie', [CategorieController::class, 'storeCategorie']);
    Route::post('/admin/quick-create/type-caracteristique', [AdminController::class, 'quickCreateTypeCaracteristique']);
    Route::post('/admin/quick-create/caracteristique', [AdminController::class, 'quickCreateCaracteristique']);
    Route::get('/admin/velos/{id}', [AdminController::class, 'veloEdit']);
    Route::put('/admin/velos/{id}', [VeloController::class, 'update']);
    Route::delete('/admin/velos/delete/{id}', [VeloController::class, 'delete']);
    Route::get('/admin/accessoires/{id}/edit', [AdminController::class, 'accessoireEdit']);
    Route::put('/admin/accessoires/{id}', [AccessoireController::class, 'update']);
    Route::get('/admin/accessoires', [AdminController::class, 'accessoires']);
    Route::get('/admin/accessoires/ajouter', [AdminController::class, 'accessoireAdd']);
    Route::post('/admin/accessoires/create', [AccessoireController::class, 'store']);
    Route::post('/admin/photos/reorder', [VeloController::class, 'reorderPhotos']);
    Route::delete('/admin/photos/{id}', [VeloController::class, 'deletePhoto']);
    Route::get('/client/list', [ClientController::class, "index"]);
    Route::post('/admin/rgpd/run', [AdminController::class, 'runAnonymization']);
});


Route::middleware('commercial')->group(function () {
 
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

Route::get('/commande/{id}', [ClientController::class, 'show'])->name('commande.show');
Route::get('/Accessoires', [AccessoireController::class, "index"])->name('accessoires.index');
Route::get('/Accessoires/{id}', [AccessoireController::class, "showByCategory"])->name('accessoires.category');



Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
Route::post('/panier/addVelo', [PanierController::class, 'addVelo'])->name('panier.addVelo');
Route::post('/panier/addAccessoire', [PanierController::class, 'addAccessoire'])->name('panier.addAccessoire');
Route::post('/panier/addQuantite/{idarticle}/{idCouleur}/{idTaille}', [PanierController::class, 'addQuantite'])->name('panier.plus');
Route::post('/panier/delQuantite/{idarticle}/{idCouleur}/{idTaille}', [PanierController::class, 'delQuantite'])->name('panier.moins');
Route::post('/panier/delArticle/{idarticle}/{idCouleur}/{idTaille}', [PanierController::class, 'delArticle'])->name('panier.supprimer');
Route::post('/panier/codePromo', [PanierController::class, 'codePromo'])->name('panier.codepromo');


Route::get('/choix-adresse', [PanierController::class, 'choixAdresse'])->name('commande.adresse');
Route::post('/enregistre-revendeur', [MagasinPartenaireController::class, 'selectRevendeur'])->name('commande.revendeur');
Route::get('/livraison-domicile', [PanierController::class, 'livraisonDomicile'])->name('commande.livraisonDomicile');
Route::get('/livraison-domicile/choose/{idAdresse}', [PanierController::class, 'livraisonDomicileChoix']);
Route::get('/livraison-domicile/choose/facturation/{idAdresse}', [PanierController::class, 'livraisonDomicileChoixFacturation']);
Route::get('/livraison-revendeur', [MagasinPartenaireController::class, 'livraisonRevendeur'])->name('commande.livraisonRevendeur');
Route::get('/paiement', [StripeController::class, 'index'])->name('paiement.index');
Route::get('/paiement/success', [StripeController::class, 'success'])->name('paiement.succes');
Route::get('/paiement/echec', [StripeController::class, 'echec'])->name('paiement.echec');


Route::get('/aide', [AideController::class, 'index']);
Route::get('/politique-confidentialite', [AideController::class, 'confidentialite']);
Route::get('/politique-cookies', [AideController::class, 'cookies']);


Route::get('/confidentialite', function () {
    return redirect('/politique-confidentialite');
});
require __DIR__ . '/auth.php';
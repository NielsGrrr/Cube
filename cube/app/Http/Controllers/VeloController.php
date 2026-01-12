<?php

namespace App\Http\Controllers;

use App\Models\Velo;
use App\Models\Categorie;
use App\Models\Millesime;
use App\Models\Couleur;
use App\Models\Usage;
use App\Models\Modele;
use App\Models\Photo;
use App\Models\Magasinpartenaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VeloController extends ArticleController
{

    protected $modelClass = VeloMusculaire::class;
    protected $viewName = 'velo-list';
    protected $itemsKey = 'velos';
    protected $relations = ['categorie', 'millesime', 'couleur', 'modele', 'usage', 'article.photos'];

    //-------Fonction pour appliquer les filtres-----------------------/

    protected function appliquerFiltres($query, Request $request)
    {
        if ($request->has('disponibilite')) {
            $query->whereIn('disponibiliteenligne', $request->disponibilite);
        }

        if ($request->has('promotion')) {
            $query->whereIn('pourcentpromotion', $request->promotion);
        }

        if ($request->has('categorie_filtre')) {
            $query->whereIn('idcategorie', $request->categorie_filtre);
        }

        if ($request->has('usage')) {
            $query->whereHas('usage', function ($q) use ($request) {
                $q->whereIn('nomusage', $request->usage);
            });
        }

        if ($request->has('modele')) {
            $query->whereIn('idmodele', $request->modele);
        }

        if ($request->has('millesime')) {
            $query->whereHas('millesime', function ($q) use ($request) {
                $q->whereIn('annee', $request->millesime);
            });
        }

        return $query;
    }

    //-------------Fonction pour les tris (il faut l'afficher dans une view je crois)------/
    protected function appliquerTri($query, Request $request)
    {
        $sort = $request->get('tri', 'default');

        switch ($sort) {
            case 'nom_asc':
                $query->orderBy('nomarticle', 'asc');
                break;
            case 'nom_desc':
                $query->orderBy('nomarticle', 'desc');
                break;
            case 'prix_asc':
                $query->orderBy('prix', 'asc');
                break;
            case 'prix_desc':
                $query->orderBy('prix', 'desc');
                break;
            case 'ref_asc':
                $query->orderBy('reference', 'asc');
                break;
            default:
                $query->orderBy('idarticle', 'desc');
                break;
        }
        return $query;
    }

    public function index(Request $request)
    {
        $velo = Velo::query();

        if ($request->has('categorie')) {
            $categorieId = $request->get('categorie');
            $sousCategories = Categorie::where('cat_idcategorie', $categorieId)
                ->pluck('idcategorie')
                ->toArray();

            $categoriesIds = array_merge([$categorieId], $sousCategories);
            $velo->whereIn('idcategorie', $categoriesIds);
        }

        //-------------------On applique les filtres et les tris-----/
        $this->appliquerFiltres($velo, $request);
        $this->appliquerTri($velo, $request);


        // ------------------Récupération des vélos filtés--------------------/
        $velos = $velo->with(['categorie', 'millesime', 'couleur', 'modele', 'usage', 'article.photos'])->get();


        $disponibiliteenligne = Velo::select('disponibiliteenligne', DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')->get();

        $promotion = Velo::select('pourcentpromotion', DB::raw('COUNT(*) as nombre_promotion'))
            ->where('pourcentpromotion', '>', 0)
            ->groupBy('pourcentpromotion')->get();

        $categorie = Categorie::select('categorie.idcategorie', 'categorie.nomcategorie', DB::raw('COUNT(velo.idarticle) as count'))
            ->join('velo', 'velo.idcategorie', '=', 'categorie.idcategorie')
            ->groupBy('categorie.idcategorie', 'categorie.nomcategorie')
            ->get();

        $usage = Velo::join('usage', 'usage.idusage', '=', 'velo.idusage')
            ->select('usage.nomusage', DB::raw('COUNT(*) as nombre_usage'))
            ->groupBy('usage.nomusage')->get();

        $modele = Modele::join('velo', 'velo.idmodele', '=', 'modele.idmodele')
            ->select('modele.idmodele', 'modele.nommodele', DB::raw('COUNT(velo.idarticle) as nombre_modeles'))
            ->groupBy('modele.idmodele', 'modele.nommodele')
            ->get();

        $millesime = Millesime::join('velo', 'velo.idmillesime', '=', 'millesime.idmillesime')
            ->select('millesime.annee', DB::raw('COUNT(velo.idarticle) as nombre_millesime'))
            ->groupBy('millesime.annee')->get();

        $effets = Couleur::select('effetpeinture', DB::raw('COUNT(velo.idcouleur) as nombre_couleurs'))
            ->join('velo', 'velo.idcouleur', '=', 'couleur.idcouleur')
            ->groupBy('effetpeinture')->get();

        $NomAsc = Velo::select('nomarticle')->orderBy('nomarticle', 'asc')->get();


        return view("velo-list", [
            'velos' => $velos,
            'disponibiliteenligne' => $disponibiliteenligne,
            'categorie' => $categorie,
            'effets' => $effets,
            'millesime' => $millesime,
            'NomAsc' => $NomAsc,
            'modele' => $modele,
            'usage' => $usage,
            'promotion' => $promotion,
        ]);
    }


private function getSeoLibrary()
    {
        return [

            //------------------ROUTE------------------

            48 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3 class="seo-subtitle">Vélos de Route : La quête de vitesse</h3>
                     <p>Sur le bitume, chaque détail compte. Nos vélos de route sont développés pour optimiser votre aérodynamisme et transformer chaque coup de pédale en performance pure.</p>
                </div>',


            
            59 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3 class="seo-subtitle">Vélos de Route : La quête de vitesse</h3>
                                        <p>Sur le bitume, chaque détail compte. Nos vélos de route sont développés pour optimiser votre aérodynamisme et transformer chaque coup de pédale en performance pure.</p>
                    <h3>Performance</h3><p> Ici, chaque gramme compte. Retrouvez nos vélos en carbone conçus pour l\'aérodynamisme et la vitesse pure.</p>
                </div>',
            58 => '
                <div class="seo-box sub-box">
                                    <h2 class="seo-title">POUR QUI ?</h2>
                   <h3>Vélos de Route : La quête de vitesse</h3>
                    <p>Sur le bitume, chaque détail compte. Nos vélos de route sont développés pour optimiser votre aérodynamisme et transformer chaque coup de pédale en performance pure.</p>
                  <h3>Gamme Endurance</h4><p>Roulez plus loin et plus longtemps avec une géométrie de cadre offrant un confort supérieur pour les longues distances.</p></div>',

           60 => '
                <div class="seo-box sub-box">
                   <h3>Vélos de Route : La quête de vitesse</h3>
                    <p>Sur le bitume, chaque détail compte. Nos vélos de route sont développés pour optimiser votre aérodynamisme et transformer chaque coup de pédale en performance pure.</p>
                <div class="seo-box sub-box"><h4>Triathlon & Chrono</h4><p>Le summum de l\'aérodynamisme pour lutter contre le vent et battre le chronomètre.</p>
                </div>',

            61 => '
                <div class="seo-box sub-box">
                   <h3>Vélos de Route : La quête de vitesse</h3>
                    <p>Sur le bitume, chaque détail compte. Nos vélos de route sont développés pour optimiser votre aérodynamisme et transformer chaque coup de pédale en performance pure.</p>
                 <h3>Cyclocross</h4><p>Vélos robustes et agiles conçus pour la boue, le sable et les circuits hivernaux.</p>',
        //------------------------------------/

             47 => '
                <div class="seo-box sub-box">
                    <h3>L\'univers VTT : Dominez tous les terrains</h3>
                    <p>Le VTT (Vélo Tout Terrain) est synonyme d\'aventure et de liberté. Que vous cherchiez à gravir des sommets ou à dévaler des sentiers techniques, notre gamme couvre toutes les pratiques du tout-terrain.</p>',                

        
            52 => '
                <div class="seo-box sub-box">
                    <h3>L\'univers VTT : Dominez tous les terrains</h3>
                    <p>Le VTT (Vélo Tout Terrain) est synonyme d\'aventure et de liberté. Que vous cherchiez à gravir des sommets ou à dévaler des sentiers techniques, notre gamme couvre toutes les pratiques du tout-terrain.</p>
                   <h3>VTT Sport</h3><p>Idéal pour débuter ou pour des sorties loisirs en forêt. Un excellent rapport confort/prix.</p>',
                
           53 => '
                <div class="seo-box sub-box">
                    <h3>L\'univers VTT : Dominez tous les terrains</h3>
                    <p>Le VTT (Vélo Tout Terrain) est synonyme d\'aventure et de liberté. Que vous cherchiez à gravir des sommets ou à dévaler des sentiers techniques, notre gamme couvre toutes les pratiques du tout-terrain.</p>
                  <h3>VTT Cross-Country</h3><p>La performance pure. Des vélos légers et nerveux conçus pour la vitesse et le rendement en montée.</p></div>',
                
            54 => '
                <div class="seo-box sub-box">
                    <h3>L\'univers VTT : Dominez tous les terrains</h3>
                    <p>Le VTT (Vélo Tout Terrain) est synonyme d\'aventure et de liberté. Que vous cherchiez à gravir des sommets ou à dévaler des sentiers techniques, notre gamme couvre toutes les pratiques du tout-terrain.</p>
                   <h3>VTT Trail</h3><p>Le vélo à tout faire : à l\'aise en montée comme en descente, c\'est le compagnon idéal des sorties longues.</p></div>',
            55 => '
                <div class="seo-box sub-box">
                    <h3>L\'univers VTT : Dominez tous les terrains</h3>
                    <p>Le VTT (Vélo Tout Terrain) est synonyme d\'aventure et de liberté. Que vous cherchiez à gravir des sommets ou à dévaler des sentiers techniques, notre gamme couvre toutes les pratiques du tout-terrain.</p>
                  <h3>VTT Enduro</h3><p>Pour les terrains engagés. Plus de débattement pour encaisser les chocs et descendre à toute allure.</p></div>',
            56 => '
                <div class="seo-box sub-box">
                    <h3>L\'univers VTT : Dominez tous les terrains</h3>
                    <p>Le VTT (Vélo Tout Terrain) est synonyme d\'aventure et de liberté. Que vous cherchiez à gravir des sommets ou à dévaler des sentiers techniques, notre gamme couvre toutes les pratiques du tout-terrain.</p>
                 <h3>VTT Descente (DH)</h3><p>Conçus pour la gravité pure, les sauts et les pistes les plus techniques en station.</p></div>',
            57 => '
                <div class="seo-box sub-box">
                    <h3>L\'univers VTT : Dominez tous les terrains</h3>
                    <p>Le VTT (Vélo Tout Terrain) est synonyme d\'aventure et de liberté. Que vous cherchiez à gravir des sommets ou à dévaler des sentiers techniques, notre gamme couvre toutes les pratiques du tout-terrain.</p>
                   <h3>VTT Dirt</h3><p>Des vélos compacts et robustes pour le freestyle, les bosses et les pump tracks.</p></div>',
                                      
                   //------------------GRAVEL (Commence à 62)------------------
                 49 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Gravel : Pas de limites</h3>
                    <p>Le Gravel est la discipline de la liberté totale. Passez de la route aux chemins forestiers sans changer de vélo. Parfait pour l\'aventure et le bikepacking.</p>
                </div>',
            

                   
            62 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Gravel : Pas de limites</h3>
                    <p>Le Gravel est la discipline de la liberté totale. Passez de la route aux chemins forestiers sans changer de vélo. Parfait pour l\'aventure et le bikepacking.</p>
                    <h3>Gamme Nulane</h3><p>La vitesse d\'un vélo de route avec le confort d\'un cintre plat. Idéal pour le gravel urbain et rapide.</p>
                </div>',
            
            63 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Gravel : Pas de limites</h3>
                    <p>Le Gravel est la discipline de la liberté totale. Passez de la route aux chemins forestiers sans changer de vélo. Parfait pour l\'aventure et le bikepacking.</p>
                    <h3>Gamme Nuroad</h3><p>Le gravel pur : géométrie stable, pneus larges et fixations pour bagages pour partir à l\'aventure.</p>
                </div>',

            //------------------VILLE ET CAMPAGNE (Commence à 84)------------------

            50 => '
                            <div class="seo-box sub-box">
                                <h2 class="seo-title">POUR QUI ?</h2>
                                <h3>Ville & Campagne : Vos trajets quotidiens</h3>
                                <p>Que ce soit pour le vélotaf ou pour des balades champêtres, nos vélos urbains et trekking privilégient le confort, la sécurité et la praticité.</p>
                            </div>',


            64 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Ville & Campagne : Vos trajets quotidiens</h3>
                    <p>Que ce soit pour le vélotaf ou pour des balades champêtres, nos vélos urbains et trekking privilégient le confort, la sécurité et la praticité.</p>
                    <h3>Vélos de Trekking</h3><p>Équipés pour le voyage : garde-boue, porte-bagages et éclairage pour explorer sans limites.</p>
                </div>',

            65 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Ville & Campagne : Vos trajets quotidiens</h3>
                    <p>Que ce soit pour le vélotaf ou pour des balades champêtres, nos vélos urbains et trekking privilégient le confort, la sécurité et la praticité.</p>
                    <h3>Vélos Fitness</h3><p>Légers et rapides pour garder la forme en ville ou sur pistes cyclables.</p>
                </div>',

            66 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Ville & Campagne : Vos trajets quotidiens</h3>
                    <p>Que ce soit pour le vélotaf ou pour des balades champêtres, nos vélos urbains et trekking privilégient le confort, la sécurité et la praticité.</p>
                    <h3>Vélos de Ville</h3><p>La position droite classique pour une visibilité maximale et un confort optimal en milieu urbain.</p>
                </div>',

            //------------------ENFANT (ID 51)------------------
            51 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Vélos Enfants : Apprendre en s\'amusant</h3>
                    <p>Des vélos adaptés à la morphologie des plus jeunes pour un apprentissage en toute sécurité. Légers et robustes, ils sont conçus pour durer et accompagner les premières aventures.</p>
                </div>',



                //---------------ELEC (VAE) ---------------------------------//
                // ==========================================
            // VTT ÉLECTRIQUE (Commence à 72)
            // Ordre : Sport, Cross-Country, Trail, Enduro, Descente, Dirt
            // ==========================================
            72 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>VTT Électrique Sport</h3>
                    <p>Découvrez les joies du VTT sans l\'épuisement. Idéal pour les balades en forêt et les premières sorties techniques avec le coup de pouce du moteur.</p>
                </div>',
            73 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>VTT Électrique Cross-Country</h3>
                    <p>Avalez les kilomètres et le dénivelé. Un VTT électrique léger et rapide pour aller plus loin et plus vite sur les sentiers roulants.</p>
                </div>',
            74 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>VTT Électrique Trail</h3>
                    <p>Le polyvalent par excellence. Grimperez les sommets sans effort et profitez d\'une stabilité incroyable en descente grâce au poids du moteur.</p>
                </div>',
            75 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>VTT Électrique Enduro</h3>
                    <p>Dites adieu aux remontées mécaniques. Remontez en haut des pistes à la force du moteur et enchaînez les descentes techniques toute la journée.</p>
                </div>',
            76 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>VTT Électrique Descente (DH)</h3>
                    <p>La puissance pour remonter, la stabilité pour descendre. Un monstre de technologie pour dompter la gravité.</p>
                </div>',
            77 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>VTT Électrique Dirt</h3>
                    <p>Pour le fun et les sessions prolongées sur les bosses sans se fatiguer aux retours.</p>
                </div>',

            // ==========================================
            // ROUTE ÉLECTRIQUE (Commence à 78)
            // Ordre : Endurance, Performance, Triathlon, Cyclocross
            // ==========================================
            78 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Route Électrique Endurance</h3>
                    <p>Le plaisir du vélo de route, les cols en plus. Une géométrie confortable et une assistance discrète pour des sorties inoubliables.</p>
                </div>',
            79 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Route Électrique Performance</h3>
                    <p>Suivez les meilleurs pelotons. Un cadre carbone aérodynamique intégrant moteur et batterie pour une performance décuplée.</p>
                </div>',
            80 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Triathlon & Chrono Électrique</h3>
                    <p>Optimisez vos entraînements et gérez votre effort grâce à l\'assistance, tout en gardant une position aérodynamique.</p>
                </div>',
            81 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Cyclocross Électrique</h3>
                    <p>Domptez la boue et le sable. La puissance électrique vous permet de passer là où les autres posent pied à terre.</p>
                </div>',

            // ==========================================
            // GRAVEL ÉLECTRIQUE (Commence à 69)
            // Ordre : Nulane, Nuroad
            // ==========================================
            82 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Gravel Électrique Nulane</h3>
                    <p>Le roi de la ville et des chemins. Cintre plat, pneus larges et assistance électrique pour un trajet rapide et confortable.</p>
                </div>',
            83 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Gravel Électrique Nuroad</h3>
                    <p>L\'aventure sans limites. Partez en bikepacking ou explorez les pistes forestières avec l\'assurance de toujours pouvoir rentrer.</p>
                </div>',

            // ==========================================
            // VILLE & CAMPAGNE ÉLECTRIQUE (Commence à 84)
            // Ordre : Trekking, Fitness, Ville
            // ==========================================
            84 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>VTC & Trekking Électrique</h3>
                    <p>Le voyageur infatigable. Équipé de porte-bagages et d\'une grosse batterie, il est prêt pour les longues randonnées ou les trajets chargés.</p>
                </div>',
            85 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Fitness Électrique</h3>
                    <p>Gardez la forme sans la contrainte. Un vélo léger et vif pour se déplacer rapidement en ville tout en s\'activant.</p>
                </div>',
            86 => '
                <div class="seo-box sub-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Ville Électrique</h3>
                    <p>Le roi du vélotaf. Arrivez au bureau frais et dispo. Position droite, confort absolu et facilité de démarrage au feu rouge.</p>
                </div>',


                // ==========================================
            // CATÉGORIES MÈRES ÉLECTRIQUES
            // ==========================================

            // --- VTT ÉLECTRIQUE (Catégorie Mère) ---
            67 => '
                <div class="seo-box main-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>L\'univers VTT Électrique (VTTAE)</h3>
                    <p>Repoussez vos limites. Le VTT à assistance électrique vous permet de gravir des sommets inaccessibles, de rouler deux fois plus longtemps et de gommer les dénivelés positifs pour ne garder que le plaisir du pilotage en descente.</p>
                </div>',

            // --- ROUTE ÉLECTRIQUE (Catégorie Mère) ---
            68 => '
                <div class="seo-box main-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>L\'univers Route Électrique</h3>
                    <p>Osez les cols mythiques. L\'assistance électrique, discrète et légère, est là pour lisser les difficultés. Idéal pour suivre un groupe plus rapide, reprendre le sport après une blessure ou simplement profiter des paysages sans la souffrance.</p>
                </div>',

            // --- GRAVEL ÉLECTRIQUE (Catégorie Mère) ---
            69 => '
                <div class="seo-box main-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>L\'univers Gravel Électrique</h3>
                    <p>L\'aventure augmentée. Passez de la route aux chemins forestiers avec une facilité déconcertante. Le moteur vous aide à surmonter les terrains meubles et à transporter vos bagages de bikepacking sans effort.</p>
                </div>',

            // --- VILLE ET CAMPAGNE ÉLECTRIQUE (Catégorie Mère) ---
            70 => '
                <div class="seo-box main-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>L\'univers Urbain & VTC Électrique</h3>
                    <p>La révolution de vos déplacements. Fini les embouteillages et la transpiration avant le travail. Ces vélos sont vos meilleurs alliés pour le quotidien : confortables, équipés et prêts à remplacer la voiture.</p>
                </div>',

            // --- ENFANT ÉLECTRIQUE (Catégorie Mère) ---
            71 => '
                <div class="seo-box main-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Vélos Électriques Enfants</h3>
                    <p>Pour des sorties en famille réussies. Permettez à vos enfants de vous suivre partout, même sur les longs parcours ou les terrains vallonnés, grâce à une assistance adaptée à leur poids et leur sécurité.</p>
                </div>',

            // --- PIPOP (Catégorie Spéciale / Autre) ---
            87 => '
                <div class="seo-box main-box">
                    <h2 class="seo-title">POUR QUI ?</h2>
                    <h3>Découvrez la gamme Pipop</h3>
                    <p>Une sélection unique pour des besoins spécifiques. Que vous cherchiez de l\'originalité ou une fonctionnalité précise, la catégorie Pipop répond à vos envies de mobilité différente.</p>
                </div>',

        ];
    }
   
    private function generateSeoContent($currentCategory)
    {
        if (!$currentCategory) return null;

        $library = $this->getSeoLibrary();
        $finalHtml = '';

        // 1. VARIABLES UTILES
        $id = $currentCategory->idcategorie; // L'ID (ex: 58)
        $catName = $currentCategory->nomcategorie; // Le Nom (ex: Performance)
        // On sécurise le parent au cas où on est tout en haut
        $parentName = $currentCategory->parent ? $currentCategory->parent->nomcategorie : null;


        // =========================================================
        // PRIORITÉ 1 : EST-CE QU'IL Y A UN TEXTE POUR CET ID PRÉCIS ?
        // =========================================================
        if (isset($library[$id])) {
            // Si on trouve la clé "58", on l'ajoute direct
            $finalHtml .= $library[$id];
        }


        // =========================================================
        // PRIORITÉ 2 : LOGIQUE PAR NOM (FAMILLE)
        // =========================================================
        
        // A. Si on est sur une catégorie PARENTE connue par son nom (ex: Vélo électrique)
        // ET qu'on n'a pas déjà mis de texte par ID (pour éviter les doublons si vous voulez)
        if (isset($library[$catName]) && empty($finalHtml)) {
            if (is_array($library[$catName])) {
                $finalHtml .= $library[$catName]['global_text'];
            } else {
                $finalHtml .= $library[$catName]; // Cas où c'est juste un texte simple
            }
        }

        // B. Si on est sur une SOUS-CATÉGORIE (ex: VTT enfant de Vélo élec)
        elseif ($parentName && isset($library[$parentName]) && is_array($library[$parentName])) {
            
            // On ajoute le texte du PARENT (ex: Intro Vélo élec)
            // (Optionnel : commentez cette ligne si vous voulez juste le texte de l'enfant)
            $finalHtml .= $library[$parentName]['global_text'];

            // On regarde si l'enfant est défini dans 'sub_categories' du parent
            if (isset($library[$parentName]['sub_categories'][$catName])) {
                $finalHtml .= $library[$parentName]['sub_categories'][$catName];
            }
        }

        return $finalHtml;
    }


    //--------- PAGE PAR CATEGORIE ------------------/
    public function showByCategory($id, Request $request)
    {
        $sousCategories = Categorie::where('cat_idcategorie', $id)->pluck('idcategorie')->toArray();
        $categoriesIds = array_merge([$id], $sousCategories);

        $velo = Velo::query();
        $velo->whereIn('idcategorie', $categoriesIds);

        $this->appliquerFiltres($velo, $request);
        $this->appliquerTri($velo, $request);

        $velos = $velo->with(['categorie', 'millesime', 'couleur', 'modele', 'usage'])->get();


        $disponibiliteenligne = Velo::whereIn('idcategorie', $categoriesIds)
            ->select('disponibiliteenligne', DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')->get();

        $promotion = Velo::whereIn('idcategorie', $categoriesIds)
            ->where('pourcentpromotion', '>', 0)
            ->select('pourcentpromotion', DB::raw('COUNT(*) as nombre_promotion'))
            ->groupBy('pourcentpromotion')->get();

        $categorie = Categorie::whereIn('categorie.idcategorie', $sousCategories)
            ->leftJoin('velo', 'velo.idcategorie', '=', 'categorie.idcategorie')
            ->select('categorie.idcategorie', 'categorie.nomcategorie', DB::raw('COUNT(velo.idarticle) as count'))
            ->groupBy('categorie.idcategorie', 'categorie.nomcategorie')
            ->get();

        $millesime = Millesime::join('velo', 'velo.idmillesime', '=', 'millesime.idmillesime')
            ->whereIn('velo.idcategorie', $categoriesIds)
            ->select('millesime.annee', DB::raw('COUNT(velo.idarticle) as nombre_millesime'))
            ->groupBy('millesime.annee')->get();

        $modele = Modele::join('velo', 'velo.idmodele', '=', 'modele.idmodele')
            ->whereIn('velo.idcategorie', $categoriesIds)
            ->select('modele.idmodele', 'modele.nommodele', DB::raw('COUNT(velo.idarticle) as nombre_modeles'))
            ->groupBy('modele.idmodele', 'modele.nommodele')
            ->get();

        $usage = Velo::join('usage', 'usage.idusage', '=', 'velo.idusage')
            ->whereIn('velo.idcategorie', $categoriesIds)
            ->select('usage.nomusage', DB::raw('COUNT(*) as nombre_usage'))
            ->groupBy('usage.nomusage')->get();

        $effets = Couleur::join('velo', 'velo.idcouleur', '=', 'couleur.idcouleur')
            ->whereIn('velo.idcategorie', $categoriesIds)
            ->select('effetpeinture', DB::raw('COUNT(velo.idcouleur) as nombre_couleurs'))
            ->groupBy('effetpeinture')->get();


        $currentCategory = Categorie::with('parent')->find($id);

        $seoContent = $this->generateSeoContent($currentCategory);


        return view("velo-list", [
            'velos' => $velos,
            'disponibiliteenligne' => $disponibiliteenligne,
            'categorie' => $categorie,
            'millesime' => $millesime,
            'effets' => $effets,
            'modele' => $modele,
            'usage' => $usage,
            'seoContent' => $seoContent,
            'promotion' => $promotion
        ]);
    }


    public function disponibilite()
    {
        $disponibiliteenligne = Velo::select('disponibiliteenligne', DB::raw('COUNT(disponibiliteenligne) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')->get();
        return view("velo-disponibiliteenligne", ['disponibiliteenligne' => $disponibiliteenligne]);
    }

    public function prix()
    {
        $prix = Velo::select('prix')->groupBy('prix')->get();
        return view("velo-prix", ['prix' => $prix]);
    }

    public function store(Request $request)
    {
        // 1. Validation stricte selon votre structure SQL
        $request->validate([
            // Clés étrangères (ids)
            'nommateriau' => 'required|string',
            'formecadre' => 'required|string',
            
            // COULEURS MULTIPLES
            'idcouleur' => 'required|array', 
            'idcouleur.*' => 'integer|exists:couleur,idcouleur',

            'tailles' => 'required|array', // On valide un tableau
            'tailles.*' => 'integer|exists:taille,idtaille', // Chaque élément doit être un ID valide
            'idmodele' => 'required|integer',
            'idmillesime' => 'required|integer',
            'idcategorie' => 'required|integer',

            'qtestock' => 'required|integer',
            'pourcentpromotion' => 'nullable|integer',

            // Données du vélo
            'reference' => 'required|string|max:20',
            'nomarticle' => 'required|string|max:100',
            'prix' => 'required|numeric',
            'poids' => 'required|numeric',
            'description' => 'nullable|string',

            // Image (Multiple)
            'images' => 'nullable|array',
            'images.*' => 'image|max:2048',
        ]);

        // Résolution de l'ID Matériau
        $cadre = \App\Models\Cadre::where('nommateriau', $request->input('nommateriau'))
                                  ->where('formecadre', $request->input('formecadre'))
                                  ->first();

        if (!$cadre) {
            return back()->withErrors(['materiau' => "La combinaison Matériau/Forme n'existe pas."])->withInput();
        }

    // 2. Enregistrement sécurisé (Transaction)
        DB::transaction(function () use ($request, $cadre) {

            // A. Insertion dans Article
            $idGenere = DB::table('article')->insertGetId(
                [
                    'nomarticle' => $request->input('nomarticle'),
                    'prix' => $request->input('prix'),
                    'poids' => $request->input('poids'),
                    'reference' => $request->input('reference'),
                    'disponibiliteenligne' => $request->has('disponibiliteenligne'),
                    'idcategorie' => $request->input('idcategorie'),
                    'qtestock' => $request->input('qtestock'),
                    'pourcentpromotion' => $request->input('pourcentpromotion')
                ],
                'idarticle' // On dit à Laravel : "Récupère-moi la colonne idarticle, pas id"
            );
            $velo = new Velo();

            // --- A. Données obligatoires ---
            $velo->idmateriau = $cadre->idmateriau;
            
            // Pour la colonne idcouleur principale (si elle existe encore et est obligatoire), on prend la première
            $couleurs = $request->input('idcouleur');
            $velo->idcouleur = $couleurs[0] ?? null; 
            
            $tailles = $request->input('tailles');
            $velo->idtaille = $tailles[0] ?? null; 

            $velo->idmodele = $request->input('idmodele');
            $velo->idmillesime = $request->input('idmillesime');
            $velo->idcategorie = $request->input('idcategorie');

            $velo->qtestock = $request->input('qtestock');
            $velo->pourcentpromotion = $request->input('pourcentpromotion');

            $velo->reference = $request->input('reference');
            $velo->nomarticle = $request->input('nomarticle');
            $velo->prix = $request->input('prix');
            $velo->poids = $request->input('poids');
            $velo->description = $request->input('description');

            // Gestion de la case à cocher (booléen)
            $velo->disponibiliteenligne = $request->has('disponibiliteenligne');

            $velo->idarticle = $idGenere;
            $velo->save();

            // --- C. Détermination du Type (Musculaire vs Électrique) via Categorie ---
            $categorie = Categorie::with('parent')->find($request->input('idcategorie'));
            
            // On remonte jusqu'à la racine
            $categoryParent = $categorie;
            while ($categoryParent->parent) {
                $categoryParent = $categoryParent->parent;
            }

            if ($categoryParent->nomcategorie == 'Vélo Électriques') {
                 $veloElec = new VeloElectrique();
                 $veloElec->idarticle = $velo->idarticle;
                 $veloElec->idmateriau = $velo->idmateriau;
                 $veloElec->idcouleur = $velo->idcouleur;
                 $veloElec->idtaille = $velo->idtaille;
                 $veloElec->idbatterie = 1; // DEFAUT
                 $veloElec->save();
            } else {
                 $veloMusc = new \App\Models\VeloMusculaire();
                 $veloMusc->idarticle = $velo->idarticle;
                 $veloMusc->idmateriau = $velo->idmateriau;
                 $veloMusc->idcouleur = $velo->idcouleur;
                 $veloMusc->idtaille = $velo->idtaille;
                 $veloMusc->save();
            }


            // --- C. Gestion des Tailles & Couleurs (Relation Many-to-Many) ---
            // On doit créer une entrée pour chaque combinaison Taille / Couleur
            // Et on doit remplir 'vel_idtaille' (qui semble être une copie de idtaille)
            
            foreach($tailles as $tailleId) {
                foreach($couleurs as $couleurId) {
                    // On utilise attach ou insert directement pour éviter les doublons si nécessaire
                    // Ici on suppose que la combinaison (article, taille, couleur) est unique
                    $velo->tailles()->attach($tailleId, [
                        'idmateriau' => $velo->idmateriau,
                        'idcouleur' => $couleurId,
                        'vel_idtaille' => $tailleId // On suppose que c'est l'ID de la taille
                    ]);
                }
            }

            // --- B. Gestion des Photos (Multiple) ---
            if ($request->hasFile('images')) {
                foreach($request->file('images') as $image) {
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $image->move(public_path('img/velos'), $filename);
                    $url = 'velos/' . $filename;
                    
                    // Calcul de la prochaine position
                    $maxPos = Photo::where('idarticle', $velo->idarticle)->max('positionphoto') ?? 0;

                    Photo::create([
                        'idarticle' => $velo->idarticle,
                        'lienphoto' => $url,
                        'positionphoto' => $maxPos + 1
                    ]);
                }
            }
        });

        return redirect('/admin/velos')->with('status', 'Vélo ajouté avec succès !');
    }











    //-------SEARCH---------------------------/
    public function search(Request $request)
    {
        $q = $request->input('q');

        if (!$q) {
            return redirect()->back();
        }

        $resultats = Velo::where(function ($query) use ($q) {
            $query->where('nomarticle', 'ILIKE', "%{$q}%")
                ->orWhere('description', 'ILIKE', "%{$q}%");
        })
            ->orWhereHas('motcles', function ($query) use ($q) {
                $query->where('nommotcle', 'ILIKE', "%{$q}%");
            })
            ->get();

        return view('search-results', [
            'articles' => $resultats,
            'searchQuery' => $q
        ]);
    }
    public function update(Request $request, $id)
    {
        // 1. Validation
        $request->validate([
            'nomarticle' => 'required|string|max:255',
            'reference' => 'required|string|max:50',
            'prix' => 'required|numeric|min:0',
            'poids' => 'required|numeric|min:0',
            'qtestock' => 'required|integer|min:0',
            'idmodele' => 'required|exists:modele,idmodele',
            'idmillesime' => 'required|exists:millesime,idmillesime',
            'nommateriau' => 'required|string',
            'formecadre' => 'required|string',
            
            'idcouleur' => 'required|array',
            'idcouleur.*' => 'integer|exists:couleur,idcouleur',
            
            'idcategorie' => 'required|exists:categorie,idcategorie',
            'tailles' => 'required|array',
            'tailles.*' => 'integer|exists:taille,idtaille',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $velo = Velo::findOrFail($id);
        $article = $velo->article;

        // Résolution de l'ID Matériau
        $cadre = \App\Models\Cadre::where('nommateriau', $request->input('nommateriau'))
                                  ->where('formecadre', $request->input('formecadre'))
                                  ->first();

        if (!$cadre) {
            return back()->withErrors(['materiau' => "La combinaison Matériau/Forme n'existe pas."])->withInput();
        }

        DB::transaction(function () use ($request, $velo, $article, $cadre) {
            // 2. Update Article
            $article->update([
                'nomarticle' => $request->input('nomarticle'),
                'reference' => $request->input('reference'),
                'prix' => $request->input('prix'),
                'poids' => $request->input('poids'),
                'qtestock' => $request->input('qtestock'),
                'description' => $request->input('description'),
                'disponibiliteenligne' => $request->has('disponibiliteenligne'),
            ]);

            // 3. Update Velo & Corresponda (FK Handling)
            // On diffère la vérification des clés étrangères à la fin de la transaction (PostgreSQL only)
            DB::statement('SET CONSTRAINTS ALL DEFERRED');

            $couleurs = $request->input('idcouleur');
            
            // On met à jour le vélo
            $velo->update([
                'reference' => $request->input('reference'), // Keep reference in sync
                'idmodele' => $request->input('idmodele'),
                'idmillesime' => $request->input('idmillesime'),
                'idmateriau' => $cadre->idmateriau,
                'idcouleur' => $couleurs[0] ?? null, // On garde la première comme principale
                'idcategorie' => $request->input('idcategorie'),
                'idtaille' => $request->input('tailles')[0] ?? null,
            ]);

            // ON MET À JOUR LES LIGNES CORRESPONDA (au lieu de supprimer)
            // Elles doivent pointer vers les nouvelles valeurs du vélo
            CorrespondA::where('idarticle', $velo->idarticle)->update([
                'idmateriau' => $velo->idmateriau,
                'idcouleur' => $velo->idcouleur,
                'idtaille' => $velo->idtaille
            ]);

            // 4. Sync Tailles & Couleurs
            // On détache tout d'abord
            $velo->tailles()->detach();
            
            $tailles = $request->input('tailles');
            
            // On recrée les combinaisons
            foreach($tailles as $tailleId) {
                foreach($couleurs as $couleurId) {
                    $velo->tailles()->attach($tailleId, [
                        'idmateriau' => $cadre->idmateriau,
                        'idcouleur' => $couleurId,
                        'vel_idtaille' => $tailleId
                    ]);
                }
            }

            // 5. Handle Images
            if ($request->hasFile('images')) {
                foreach($request->file('images') as $image) {
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $image->move(public_path('img/velos'), $filename);
                    
                    $url = 'velos/' . $filename;
                    
                    $maxPos = Photo::where('idarticle', $velo->idarticle)->max('positionphoto') ?? 0;

                    Photo::create([
                        'idarticle' => $velo->idarticle,
                        'lienphoto' => $url,
                        'positionphoto' => $maxPos + 1
                    ]);
                }
            }
        });

        return redirect('/admin/velos')->with('status', 'Vélo modifié avec succès !');
    }

    public function delete($id)
    {
        $velo = Velo::find($id);

        if ($velo) {
            // Suppression manuelle en cascade
            
            // 1. Essayer de supprimer dans les tables enfants possibles
            \App\Models\VeloMusculaire::where('idarticle', $id)->delete();
            \App\Models\VeloElectrique::where('idarticle', $id)->delete();

            // Suppression des correspondances (Fix FK violation)
            $velo->correspondA()->delete();

            // 2. Supprimer les relations (pivot peutavoir)
            $velo->tailles()->detach();

            // 3. Supprimer les photos
            Photo::where('idarticle', $id)->delete();

            // 4. Supprimer Velo
            $velo->delete();
            
            // 5. Supprimer Article
            DB::table('article')->where('idarticle', $id)->delete();

            return redirect('/admin/velos')->with('status', 'Vélo supprimé avec succès !');
        }
        
        return redirect('/admin/velos')->with('error', 'Vélo introuvable.');
    }

    public function reorderPhotos(Request $request)
    {
        $order = $request->input('order');
        if(is_array($order)) {
            foreach($order as $index => $id) {
                Photo::where('idphoto', $id)->update(['positionphoto' => $index + 1]);
            }
        }
        return response()->json(['success' => true]);
    }

    public function deletePhoto($id)
    {
        $photo = Photo::find($id);
        if($photo) {
            // Optionnel : Supprimer le fichier physique si nécessaire
            // Storage::disk('public')->delete(str_replace('storage/', '', $photo->lienphoto));
            $photo->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 404);
    }
}
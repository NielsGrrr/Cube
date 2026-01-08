<?php

namespace App\Services;

use App\Models\Velo;
use App\Models\Accessoire;
use App\Models\Article;
use App\Models\Magasinpartenaire;
use App\Models\Categorie;
use App\Models\VeloElectrique;
use App\Models\Commande;
use App\Models\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ContextService
{
    /**
     * Récupère un contexte INTELLIGENT selon la question
     */
    public function getSmartContext($question, $client = null)
    {
        try {
            $questionLower = strtolower($question);
            $context = [];

            Log::info('ContextService - Début', [
                'question' => $question,
                'has_client' => $client !== null,
                'client_id' => $client ? $client->idclient : null
            ]);

            // Toujours inclure les infos générales
            $context[] = "# INFORMATIONS GÉNÉRALES\n" . $this->getGeneralSiteInfo();
            $context[] = "# FAQ\n" . $this->getDefaultFAQ();

            // Vérifier d'abord les commandes
            if ($this->isAboutCommands($questionLower)) {
                Log::info('Détection: question sur les commandes');
                
                if ($client) {
                    try {
                        $commandesInfo = $this->getClientCommandsInfo($client);
                        $context[] = "# COMMANDES DU CLIENT\n" . $commandesInfo;
                    } catch (\Exception $e) {
                        Log::error('Erreur récupération commandes', [
                            'error' => $e->getMessage(),
                            'trace' => $e->getTraceAsString()
                        ]);
                        $context[] = "# COMMANDES\nErreur lors de la récupération des commandes. Veuillez contacter le support.";
                    }
                } else {
                    $context[] = "# INFORMATION\nLe client n'est pas connecté. Pour consulter vos commandes, veuillez vous connecter à votre compte.";
                }
            }
            // Autres détections
            elseif ($this->isAboutElectricBikes($questionLower)) {
                Log::info('Détection: vélos électriques');
                $context[] = "# VÉLOS ÉLECTRIQUES\n" . $this->getElectricBikesInfo();
            }
            elseif ($this->isAboutAccessories($questionLower)) {
                Log::info('Détection: accessoires');
                $context[] = "# ACCESSOIRES\n" . $this->getAccessoriesInfo($questionLower);
            }
            elseif ($this->isAboutCategory($questionLower)) {
                $category = $this->detectCategory($questionLower);
                Log::info('Détection: catégorie', ['category' => $category]);
                $context[] = "# VÉLOS CATÉGORIE '{$category}'\n" . $this->getVelosByCategory($category);
            }
            elseif ($this->isAboutStock($questionLower)) {
                Log::info('Détection: stock');
                $context[] = "# PRODUITS EN STOCK\n" . $this->getInStockProducts();
            }
            elseif ($this->isAboutStores($questionLower)) {
                Log::info('Détection: magasins');
                $context[] = "# NOS MAGASINS\n" . $this->getAllStoresInfo();
            }
            else {
                Log::info('Détection: question générale');
                $context[] = "# RÉSUMÉ DU CATALOGUE\n" . $this->getCatalogSummary();
            }

            $finalContext = implode("\n\n", array_filter($context));
            
            Log::info('Context généré avec succès', [
                'length' => strlen($finalContext),
                'sections' => count($context)
            ]);

            return $finalContext;
            
        } catch (\Exception $e) {
            Log::error('Erreur critique ContextService', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Retourner un contexte minimal en cas d'erreur
            return $this->getGeneralSiteInfo() . "\n\n" . $this->getDefaultFAQ();
        }
    }

    private function isAboutCommands($question)
    {
        $keywords = [
            'commande', 'suivi', 'suivre', 'livraison', 'colis',
            'expédition', 'expédiée', 'reçu', 'recevoir', 
            'statut', 'où est', 'tracking', 'historique', 
            'achat', 'acheté', 'commandé'
        ];
        
        foreach ($keywords as $keyword) {
            if (strpos($question, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }

    private function getClientCommandsInfo($client)
    {
        try {
            Log::info('Récupération commandes client', ['client_id' => $client->idclient]);
            
            // Vérifier d'abord si des commandes existent
            $count = Commande::where('idclient', $client->idclient)->count();
            
            Log::info('Nombre de commandes trouvées', ['count' => $count]);
            
            if ($count === 0) {
                return "Aucune commande trouvée pour ce client.\n\nVous pouvez passer votre première commande en parcourant notre catalogue !";
            }

            // Récupérer les commandes SANS les relations d'abord pour tester
            $commandes = Commande::where('idclient', $client->idclient)
                ->orderBy('idcommande', 'desc')
                ->limit(5)
                ->get();

            $info = "**Client:** {$client->prenomclient} {$client->nomclient}\n";
            $info .= "**Nombre de commandes:** " . $commandes->count() . "\n\n";

            foreach ($commandes as $commande) {
                $info .= "━━━━━━━━━━━━━━━━━━━━\n";
                $info .= "• **Commande #" . $commande->idcommande . "**\n";
                
                // Frais de port
                if ($commande->fraisdeport !== null) {
                    $frais = $commande->fraisdeport > 0 ? "{$commande->fraisdeport}€" : "Gratuit";
                    $info .= "  Frais de port: {$frais}\n";
                }
                
                // Essayer de récupérer le mode de livraison (peut échouer)
                try {
                    if ($commande->modeLivraison) {
                        $info .= "  Mode: {$commande->modeLivraison->nommodelivraison}\n";
                    }
                } catch (\Exception $e) {
                    Log::warning('Relation modeLivraison échouée', ['error' => $e->getMessage()]);
                }
                
                // Articles via query builder (plus sûr)
                try {
                    $articles = DB::table('lignepanier')
                        ->join('article', 'lignepanier.idarticle', '=', 'article.idarticle')
                        ->where('lignepanier.idcommande', $commande->idcommande)
                        ->select('article.nomarticle', 'article.prix', 'lignepanier.qtepanier')
                        ->get();
                    
                    if ($articles->isNotEmpty()) {
                        $info .= "  Articles: " . $articles->count() . " article(s)\n";
                    }
                } catch (\Exception $e) {
                    Log::warning('Récupération articles échouée', ['error' => $e->getMessage()]);
                }
                
                $info .= "\n";
            }
            
            $info .= "💡 Pour plus de détails, consultez 'Mon compte > Mes commandes'";

            return $info;

        } catch (\Exception $e) {
            Log::error('Erreur getClientCommandsInfo', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'client_id' => $client ? $client->idclient : 'null'
            ]);
            
            return "Erreur lors de la récupération de vos commandes. Veuillez contacter le support.";
        }
    }

    private function isAboutElectricBikes($question)
    {
        $keywords = ['électrique', 'electrique', 'vae', 'batterie', 'autonomie'];
        foreach ($keywords as $keyword) {
            if (strpos($question, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }

    private function getElectricBikesInfo()
    {
        try {
            $velosElec = VeloElectrique::where('disponibiliteenligne', true)
                ->limit(5)
                ->get();

            if ($velosElec->isEmpty()) {
                return "Aucun vélo électrique disponible actuellement.";
            }

            $info = "";
            foreach ($velosElec as $velo) {
                $info .= "• **{$velo->nomarticle}**\n";
                $info .= "  Prix: {$velo->prix}€\n";
                $info .= "  Stock: " . ($velo->qtestock > 0 ? "✅ Disponible" : "❌") . "\n\n";
            }

            return $info;
        } catch (\Exception $e) {
            Log::error('Erreur getElectricBikesInfo', ['error' => $e->getMessage()]);
            return "Erreur lors de la récupération des vélos électriques.";
        }
    }

    private function isAboutAccessories($question)
    {
        $keywords = ['accessoire', 'casque', 'pompe', 'antivol', 'éclairage'];
        foreach ($keywords as $keyword) {
            if (strpos($question, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }

    private function getAccessoriesInfo($query)
    {
        try {
            $accessoires = Accessoire::where('disponibiliteenligne', true)
                ->limit(10)
                ->get();

            if ($accessoires->isEmpty()) {
                return "Aucun accessoire disponible.";
            }

            $info = "";
            foreach ($accessoires as $acc) {
                $info .= "• {$acc->nomarticle} - {$acc->prix}€\n";
            }

            return $info;
        } catch (\Exception $e) {
            Log::error('Erreur getAccessoriesInfo', ['error' => $e->getMessage()]);
            return "Erreur lors de la récupération des accessoires.";
        }
    }

    private function isAboutCategory($question)
    {
        $keywords = ['ville', 'vtt', 'route', 'gravel', 'enfant'];
        foreach ($keywords as $keyword) {
            if (strpos($question, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }

    private function detectCategory($question)
    {
        $categories = [
            'ville' => 'ville',
            'vtt' => 'VTT',
            'route' => 'route',
        ];

        foreach ($categories as $keyword => $category) {
            if (strpos($question, $keyword) !== false) {
                return $category;
            }
        }

        return 'général';
    }

    private function getVelosByCategory($category)
    {
        try {
            $velos = Velo::where('disponibiliteenligne', true)
                ->limit(5)
                ->get();

            if ($velos->isEmpty()) {
                return "Aucun vélo disponible dans cette catégorie.";
            }

            $info = "";
            foreach ($velos as $velo) {
                $info .= "• {$velo->nomarticle} - {$velo->prix}€\n";
            }

            return $info;
        } catch (\Exception $e) {
            Log::error('Erreur getVelosByCategory', ['error' => $e->getMessage()]);
            return "Erreur lors de la récupération des vélos.";
        }
    }

    private function isAboutStock($question)
    {
        $keywords = ['stock', 'disponible', 'dispo'];
        foreach ($keywords as $keyword) {
            if (strpos($question, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }

    private function getInStockProducts()
    {
        try {
            $count = Velo::where('disponibiliteenligne', true)
                ->where('qtestock', '>', 0)
                ->count();

            return "Nous avons {$count} vélos en stock actuellement.";
        } catch (\Exception $e) {
            Log::error('Erreur getInStockProducts', ['error' => $e->getMessage()]);
            return "Erreur lors de la vérification du stock.";
        }
    }

    private function isAboutStores($question)
    {
        $keywords = ['magasin', 'boutique', 'adresse'];
        foreach ($keywords as $keyword) {
            if (strpos($question, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }

    private function getAllStoresInfo()
    {
        try {
            $magasins = Magasinpartenaire::limit(5)->get();

            if ($magasins->isEmpty()) {
                return "Aucun magasin partenaire actuellement.";
            }

            $info = "";
            foreach ($magasins as $magasin) {
                $info .= "• **{$magasin->nommagasin}**\n\n";
            }

            return $info;
        } catch (\Exception $e) {
            Log::error('Erreur getAllStoresInfo', ['error' => $e->getMessage()]);
            return "Erreur lors de la récupération des magasins.";
        }
    }

    private function getCatalogSummary()
    {
        try {
            $totalVelos = Velo::where('disponibiliteenligne', true)->count();
            $totalAccessoires = Accessoire::where('disponibiliteenligne', true)->count();
            
            return "**NOTRE CATALOGUE**\n- {$totalVelos} vélos disponibles\n- {$totalAccessoires} accessoires\n\n💡 Précisez votre recherche !";
        } catch (\Exception $e) {
            Log::error('Erreur getCatalogSummary', ['error' => $e->getMessage()]);
            return "Catalogue de vélos et accessoires disponible.";
        }
    }

    private function getDefaultFAQ()
    {
        return "**FAQ:**
Q: Suivre ma commande? R: 'Mon compte' > 'Mes commandes'
Q: Délais? R: 3-5 jours
Q: Retours? R: 14 jours
Q: Garantie? R: 2 ans";
    }

    private function getGeneralSiteInfo()
    {
        return "**CUBE France** - Vente vélos en ligne
Livraison France - Retrait gratuit en magasin
Contact: contact@site.fr | 01 23 45 67 89";
    }
}
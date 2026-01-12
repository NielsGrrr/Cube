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

            $context[] = "# INFORMATIONS GÉNÉRALES\n" . $this->getGeneralSiteInfo();
            $context[] = "# FAQ\n" . $this->getDefaultFAQ();

            
            if ($this->isAboutElectricBikes($questionLower)) {
                Log::info('Détection: vélos électriques');
                $context[] = "# VÉLOS ÉLECTRIQUES\n" . $this->getElectricBikesInfo();
            }
            elseif ($this->isAboutBikes($questionLower)) {
                Log::info('Détection: vélos ');
                $context[] = "# VÉLOS\n" . $this->getBikesInfo();
            }
            elseif ($this->isAboutAccessories($questionLower)) {
                Log::info('Détection: accessoires');
                $context[] = "# ACCESSOIRES\n" . $this->getAccessoriesInfo($questionLower);
            }
            elseif ($this->isAboutCategory($questionLower)) {
                $category = $this->detectCategory($questionLower);
                Log::info('Détection: catégorie', ['category' => $category]);
                $context[] = "# VÉLOS CATÉGORIE '{$category}'\n" . $this->getVelosByCategory($category);
                $context[] = "# VÉLOS\n" . $this->getBikesInfo();
            }
            elseif ($this->isAboutStock($questionLower)) {
                Log::info('Détection: stock');
                $context[] = "# PRODUITS EN STOCK\n" . $this->getInStockProducts();
                $context[] = "# TOUS LES VELOS\n" . $this->getBikesInfo();
                $context[] = "# TOUS LES ACCESSOIRES\n" . $this->getAccessoriesInfo($questionLower);
            }
            
            elseif ($this->isAboutStores($questionLower)) {
                Log::info('Détection: magasins');
                $context[] = "# NOS MAGASINS\n" . $this->getAllStoresInfo();
            }
            elseif ($this->isAboutCommands($questionLower)) {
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

            $count = Commande::where('idclient', $client->idclient)->count();
            
            Log::info('Nombre de commandes trouvées', ['count' => $count]);
            
            if ($count === 0) {
                return "Aucune commande trouvée pour ce client.\n\nVous pouvez passer votre première commande en parcourant notre catalogue !";
            }
                $commandes = Commande::where('idclient', $client->idclient)
                ->orderBy('idcommande', 'desc')
                ->get();

            $info = "**Client:** {$client->prenomclient} {$client->nomclient}\n";
            $info .= "**Nombre de commandes:** " . $commandes->count() . "\n\n";

            foreach ($commandes as $commande) {
                $info .= "━━━━━━━━━━━━━━━━━━━━\n";
                $info .= "• **Commande #" . $commande->idcommande . "**\n";

                if ($commande->fraisdeport !== null) {
                    $frais = $commande->fraisdeport > 0 ? "{$commande->fraisdeport}€" : "Gratuit";
                    $info .= "  Frais de port: {$frais}\n";
                }

                try {
                    if ($commande->modeLivraison) {
                        $info .= "  Mode: {$commande->modeLivraison->nommodelivraison}\n";
                    }
                } catch (\Exception $e) {
                    Log::warning('Relation modeLivraison échouée', ['error' => $e->getMessage()]);
                }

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
                ->get();

            if ($velosElec->isEmpty()) {
                return "Aucun vélo électrique disponible actuellement.";
            }

            $info = "";
            foreach ($velosElec as $velo) {
                $url = url('/detailVelo/' . $velo->idarticle);
                $info .= "• **{$velo->nomarticle}**\n";
                $info .= "  Lien_Produit: {$url}\n";
                $info .= "  Prix: {$velo->prix}€\n";
                $info .= "  Couleurs: {$velo->couleurs}€\n";
                $info .= "  Stock: " . ($velo->qtestock > 0 ? "✅ Disponible" : "❌") . "\n\n";
            }

            return $info;
        } catch (\Exception $e) {
            Log::error('Erreur getElectricBikesInfo', ['error' => $e->getMessage()]);
            return "Erreur lors de la récupération des vélos électriques.";
        }
    }

    private function isAboutBikes($question)
    {
        $keywords = ['velo', 'vélo'];
        foreach ($keywords as $keyword) {
            if (strpos($question, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }

    private function getBikesInfo()
    {
        try {
            $velos = Velo::where('disponibiliteenligne', true)
                ->get();

            if ($velos->isEmpty()) {
                return "Aucun vélo disponible actuellement.";
            }

            $info = "";
            foreach ($velos as $velo) {
                $url = url('/detailVelo/' . $velo->idarticle);
                $info .= "• **{$velo->nomarticle}**\n";
                $info .= "  Prix: {$velo->prix}€\n";
                $info .= "  Couleurs: {$velo->couleurs}€\n";
                $info .= "  Lien_Produit: {$url}\n";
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
                ->get();

            if ($accessoires->isEmpty()) {
                return "Aucun accessoire disponible.";
            }

            $info = "";
            foreach ($accessoires as $acc) {
                $url = url('/detailAccessoire/' . $acc->idarticle);
                $info .= "• {$acc->nomarticle} - {$acc->prix}€ - Lien_Produit : {$url}\n";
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
            $magasins = Magasinpartenaire::get();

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
        try {
            // Cache la FAQ pendant 1 heure
            return Cache::remember('chatbot_faq', 3600, function () {
                $categoriesQuestion = \App\Models\Categoriequestion::with('Questions')->get();
                
                if ($categoriesQuestion->isEmpty()) {
                    return "FAQ: Aucune question disponible pour le moment.";
                }
                
                $faqText = "FAQ:\n\n";
                
                foreach ($categoriesQuestion as $category) {
                    if ($category->Questions->isNotEmpty()) {
                        $faqText .= "**{$category->nomcatquestion}**\n";
                        
                        foreach ($category->Questions as $question) {
                            $reponse = strip_tags($question->reponse);
                            $reponse = strlen($reponse) > 150 ? substr($reponse, 0, 147) . '...' : $reponse;
                            
                            $faqText .= "Q: {$question->question}\n";
                            $faqText .= "R: {$reponse}\n\n";
                        }
                    }
                }
                
                return $faqText;
            });
            
        } catch (\Exception $e) {
            Log::error('Erreur getDefaultFAQ', ['error' => $e->getMessage()]);
            return "FAQ:
    Q: Suivre ma commande? R: 'Mon compte' > 'Mes commandes'
    Q: Délais? R: 3-5 jours
    Q: Retours? R: 14 jours
    Q: Garantie? R: 2 ans";
        }
    }

    private function getGeneralSiteInfo()
    {
        return "CUBE France - Vente vélos en ligne
Livraison France - Retrait gratuit en magasin
Contact: contact@site.fr | 01 23 45 67 89";
    }
}
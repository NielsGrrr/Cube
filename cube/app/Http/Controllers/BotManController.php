<?php

namespace App\Http\Controllers;

use BotMan\BotMan\BotMan;
use Illuminate\Http\Request;
use BotMan\BotMan\Messages\Incoming\Answer;
use App\Services\MistralService;
use App\Services\ContextService;
use BotMan\BotMan\Messages\Outgoing\Actions\Button;
use BotMan\BotMan\Messages\Outgoing\Question;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class BotManController extends Controller
{
    public function __construct()
    {
    }

    public function handle()
    {
        $botman = app('botman');
        $controller = app(\App\Http\Controllers\BotManController::class);
        $botman->hears('^(?i)(bonjour|salut|hello|hey|start|hi)(?:\s*[!.]?)?$', function($botman) use ($controller) {
            try {
                $botman->userStorage()->delete();
                $controller->greet($botman);
            } catch (\Exception $e) {
                Log::error('Greet error', ['error' => $e->getMessage()]);
                $botman->reply("👋 Bonjour ! Je suis VéloBot.");
            }
        });

        $botman->hears('^(?i)(reset|nouveau|recommencer|reinitialiser)(?:\s*[!.]?)?$', function($botman) {
            $botman->userStorage()->delete();
            $botman->reply("✅ Conversation réinitialisée ! Posez-moi votre question.");
        });

        $botman->hears('^(?i)(aide|help|menu)(?:\s*[!.]?)?$', function($botman) use ($controller) {
            $controller->showMenu($botman);
        });

        $botman->hears('^(?i)test(?:\s*[!.]?)?$', function($botman) {
            $botman->reply("✅ Le bot fonctionne !");
        });

        $botman->fallback(function($botman) use ($controller) {
            // On redirige simplement vers la fonction centrale
            $userMessage = $botman->getMessage()->getText();
            $controller->replyWithMistral($botman, $userMessage);
        });
        
        $botman->listen();
    }

    public function replyWithMistral($botman, $userMessage)
    {
        try {
            // 1. Résolution des services (Sécurité sérialisation)
            $mistral = app(MistralService::class);
            $context = app(ContextService::class);

            Log::info('🤖 AI Handler called', ['message' => $userMessage]);

            // 2. Gestion Historique
            $conversationHistory = $botman->userStorage()->get('history', []);
            if (!is_array($conversationHistory)) $conversationHistory = [];
            
            if (count($conversationHistory) > 20) {
                $conversationHistory = array_slice($conversationHistory, -20);
            }

            // 3. Authentification (Guard WEB)
            $client = null;
            if (Auth::guard('web')->check()) {
                $client = Auth::guard('web')->user();
                Log::info('👤 Client authentifié', ['id' => $client->idclient]);
            }

            // 4. Contexte & Appel Mistral
            $smartContext = $context->getSmartContext($userMessage, $client);
            $response = $mistral->chat($userMessage, $conversationHistory, $smartContext);

            if ($response['success']) {
                // Sauvegarde
                $conversationHistory[] = ['role' => 'user', 'content' => $userMessage];
                $conversationHistory[] = ['role' => 'assistant', 'content' => $response['message']];

                $botman->userStorage()->save([
                    'history' => $conversationHistory,
                    'last_interaction' => now()->toDateTimeString()
                ]);

                // Réponse
                $botman->reply($response['message']);

                // Suggestion d'actions (Cette fois-ci, ça ne bloquera plus)
                $this->suggestActions($botman, $userMessage);

            } else {
                $botman->reply($response['message'] ?? "❌ Une erreur est survenue.");
            }

        } catch (\Exception $e) {
            Log::error('🔥 Mistral Error', [
                'msg' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $botman->reply("❌ Une erreur technique est survenue.");
        }
    }

    /**
     * Suggère des actions contextuelles
     * CORRIGÉ : Gère le texte tapé par l'utilisateur au lieu de cliquer
     */
public function suggestActions($botman, $question)
{
    try {
        $questionLower = strtolower($question);
        $client = Auth::guard('web')->user();
        $suggestions = [];

        // Style des boutons
        $buttonStyle = 'display: inline-block; padding: 10px 20px; margin: 5px; background: #ff0000; color: white; text-decoration: none; border-radius: 25px; font-weight: 600; font-size: 14px; transition: transform 0.2s, box-shadow 0.2s; box-shadow: 0 4px 6px rgba(0,0,0,0.1);';
        
        // 1. Commandes
        $isAboutOrders = (
            strpos($questionLower, 'commande') !== false || 
            strpos($questionLower, 'suivi') !== false ||
            strpos($questionLower, 'livraison') !== false
        ) 
        && strpos($questionLower, 'recommande') === false;

        if ($isAboutOrders) {
            if ($client) {
                $suggestions[] = '<a href="' . url('/mon-compte/commandes') . '" target="_blank" style="' . $buttonStyle . '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">📦 Voir mes commandes</a>';
            } else {
                $suggestions[] = '<a href="' . url('/login') . '" target="_blank" style="' . $buttonStyle . '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">🔐 Se connecter</a>';
                $suggestions[] = '<a href="' . url('/register') . '" target="_blank" style="' . $buttonStyle. '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">📝 Créer un compte</a>';
            }
        }

        // 2. Compte
        $isAboutAccount = strpos($questionLower, 'compte') !== false ||
                        strpos($questionLower, 'profil') !== false;

        if ($client && $isAboutAccount) {
            $suggestions[] = '<a href="' . url('/mon-compte/profil') . '" target="_blank" style="' . $buttonStyle . '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">👤 Mon profil</a>';
        }

        //Données personnelles
        $isAboutData = strpos($questionLower, 'donnée') !== false ||
                        strpos($questionLower, 'protection') !== false ||
                        strpos($questionLower, 'confidentialité') !== false;

        if ($client && $isAboutData) {
            $suggestions[] = '<a href="' . url('/mon-compte/profil') . '" target="_blank" style="' . $buttonStyle . '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">👤 Mon profil</a>';
        }
        if ($isAboutData) {
            $suggestions[] = '<a href="' . url('/politique-confidentialite') . '" target="_blank" style="' . $buttonStyle . '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">Politique de confidentialité</a>';
        }
        
        //Vélos
        $isAboutBikes = strpos($questionLower, 'vélo') !== false ||
                        strpos($questionLower, 'velo') !== false ||
                        strpos($questionLower, 'musculaire') !== false;

        $isAboutElectricBikes = strpos($questionLower, 'électrique') !== false ||
                        strpos($questionLower, 'électrique') !== false;

        $isAboutChildrenBikes = strpos($questionLower, 'enfant') !== false;

        $isAboutVTT = strpos($questionLower, 'vtt') !== false;

        $isAboutRoute = strpos($questionLower, 'route') !== false;

        $isAboutGravel = strpos($questionLower, 'gravel') !== false;
        
        if ($isAboutBikes){
            $suggestions[] = '<a href="' . url('/Vélos') . '" target="_blank" style="' . $buttonStyle . '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">Tous les vélos</a>';
        }
        if ($isAboutElectricBikes){
            $suggestions[] = '<a href="' . url('/Vélos Électriques') . '" target="_blank" style="' . $buttonStyle . '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">Tous les vélos électriques</a>';
        }
        if ($isAboutChildrenBikes){
            $suggestions[] = '<a href="' . url('/Vélos/51') . '" target="_blank" style="' . $buttonStyle . '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">Tous les vélos enfant</a>';
        }
        if ($isAboutVTT){
            $suggestions[] = '<a href="' . url('/Vélos/47') . '" target="_blank" style="' . $buttonStyle . '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">Tous les VTT</a>';
        }
        if ($isAboutRoute){
            $suggestions[] = '<a href="' . url('/Vélos/48') . '" target="_blank" style="' . $buttonStyle . '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">Tous les vélos de route</a>';
        }
        if ($isAboutGravel){
            $suggestions[] = '<a href="' . url('/Vélos/49') . '" target="_blank" style="' . $buttonStyle . '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">Tous les vélos gravel</a>';
        }

        //Accessoires
        $isAboutAccessories = strpos($questionLower, 'accessoire') !== false ||
                        strpos($questionLower, 'gourde') !== false ||
                        strpos($questionLower, 'compléter') !== false;
        if ($isAboutAccessories){
            $suggestions[] = '<a href="' . url('/Accessoires') . '" target="_blank" style="' . $buttonStyle . '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">Tous les accessoires</a>';
        }


        //Problème
        $isAboutProb = strpos($questionLower, 'problème') !== false ||  strpos($questionLower, 'probleme') !== false ;
        if ($isAboutProb){
            $suggestions[] = '<a href="' . url('/contact') . '" target="_blank" style="' . $buttonStyle . '" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 12px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 6px rgba(0,0,0,0.1)\';">Nous contacter</a>';
        }

        // Si on a des suggestions, on les affiche
        if (!empty($suggestions)) {
            $message = '<div style="display: flex; flex-wrap: wrap; gap: 5px;">
                    ' . implode('', $suggestions) . '
            </div>';
            $botman->reply($message);
        }

    } catch (\Exception $e) {
        Log::warning('SuggestActions Error', ['e' => $e->getMessage()]);
    }
}

    /**
     * Message de bienvenue
     */
    public function greet($botman)
    {
        $client = Auth::guard('web')->user();
        $greeting = "Bonjour";

        if ($client) {
            $greeting .= " <strong>{$client->prenomclient}</strong>";
        }
        
        $greeting .= " ! 👋 Je suis <strong>VéloBot</strong>, votre assistant virtuel.<br><br>";
        $greeting .= "Je peux vous aider à :<br>";
        $greeting .= "🚴 Choisir le vélo parfait<br>";
        $greeting .= "📦 Vérifier les stocks<br>";
        $greeting .= "🏪 Trouver un magasin<br>";

        if ($client) {
            $greeting .= "📋 Suivre vos commandes<br>";
            $greeting .= "👤 Gérer votre compte<br>";
        } else {
            $greeting .= "🔐 Connectez-vous pour suivre vos commandes<br>";
        }
        
        $greeting .= "💬 Répondre à vos questions<br><br>";
        $greeting .= "<strong>Posez-moi votre question</strong> ou tapez 'aide' !";

        $botman->reply($greeting);
    }

    public function showMenu($botman)
    {
        $client = Auth::guard('web')->user();
        
        $menu = "📋 <strong>GUIDE D'UTILISATION</strong><br><br>";
        $menu .= "<strong>Exemples de questions :</strong><br>";
        $menu .= "• \"Je cherche un vélo électrique pour la ville\"<br>";
        $menu .= "• \"Quels VTT avez-vous en stock ?\"<br>";
        $menu .= "• \"Combien coûte le modèle X ?\"<br>";
        $menu .= "• \"Où sont vos magasins ?\"<br>";
        $menu .= "• \"Comment choisir ma taille de cadre ?\"<br>";
        if ($client) {
            $menu .= "• \"Où en est ma commande ?\"<br>";
            $menu .= "• \"Quelle est ma dernière commande ?\"<br>";
            $menu .= "• \"Historique de mes achats\"<br>";
        }
        
        $menu .= "<br><strong>Commandes utiles :</strong><br>";
        $menu .= "• <code>reset</code> → Recommencer la conversation<br>";
        $menu .= "• <code>aide</code> → Afficher ce menu<br>";
        
        if (!$client) {
            $menu .= "<br>ℹ️ <strong>Connectez-vous pour accéder au suivi de commandes !</strong>";
        }

        $botman->reply($menu);
    }
}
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
    // On garde le constructeur pour l'injection standard, 
    // mais on utilisera app() dans les méthodes pour la sécurité BotMan
    public function __construct()
    {
    }

    public function handle()
    {
        $botman = app('botman');
        
        // On récupère une instance propre du controller pour les closures
        $controller = app(\App\Http\Controllers\BotManController::class);

        // ------------------------------------------------------
        // 1. REGEX STRICTE POUR BONJOUR
        // ------------------------------------------------------
        // Empêche de bloquer "Bonjour je cherche un vélo"
        $botman->hears('^(?i)(bonjour|salut|hello|hey|start|hi)(?:\s*[!.]?)?$', function($botman) use ($controller) {
            try {
                $botman->userStorage()->delete();
                $controller->greet($botman);
            } catch (\Exception $e) {
                Log::error('Greet error', ['error' => $e->getMessage()]);
                $botman->reply("👋 Bonjour ! Je suis VéloBot.");
            }
        });

        // ------------------------------------------------------
        // 2. COMMANDES UTILITAIRES
        // ------------------------------------------------------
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

        // ------------------------------------------------------
        // 3. FALLBACK (IA)
        // ------------------------------------------------------
        $botman->fallback(function($botman) use ($controller) {
            // On redirige simplement vers la fonction centrale
            $userMessage = $botman->getMessage()->getText();
            $controller->replyWithMistral($botman, $userMessage);
        });
        
        $botman->listen();
    }

    /**
     * LOGIQUE CENTRALE DE L'INTELLIGENCE ARTIFICIELLE
     * Cette fonction est publique pour être appelée par le fallback ET les boutons
     */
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
            $buttons = [];

            // --- Logique des boutons ---

            // 1. Commandes
            $isAboutOrders = strpos($questionLower, 'commande') !== false || 
                           strpos($questionLower, 'suivi') !== false ||
                           strpos($questionLower, 'livraison') !== false;

            if ($isAboutOrders) {
                if ($client) {
                    $buttons[] = Button::create('📦 Voir mes commandes')->url(url('/mon-compte/commandes'));
                } else {
                    $buttons[] = Button::create('🔐 Se connecter')->url(url('/login'));
                    $buttons[] = Button::create('📝 Créer un compte')->url(url('/register'));
                }
            }

            // 2. Compte
            $isAboutAccount = strpos($questionLower, 'compte') !== false || 
                            strpos($questionLower, 'profil') !== false;

            if ($client && $isAboutAccount) {
                $buttons[] = Button::create('👤 Mon profil')->url(url('/mon-compte/profil'));
            }

            // Si aucun bouton n'est pertinent, on arrête là (pour ne pas bloquer le flux)
            if (empty($buttons)) {
                return;
            }

            // Ajout d'un bouton pour fermer/continuer
            $buttons[] = Button::create('❌ Fermer / Autre question')->value('stop');

            // Création de la question avec boutons
            $questionObj = Question::create('🔗 Actions rapides :')->addButtons($buttons);

            // --- LE FIX EST ICI : GESTION DE LA RÉPONSE ---
            $botman->ask($questionObj, function(Answer $answer) use ($botman) {
                
                // Cas A : L'utilisateur a cliqué sur un bouton
                if ($answer->isInteractiveMessageReply()) {
                    // Les boutons URL sont gérés par le navigateur.
                    // Ici on gère juste les boutons "value" comme 'stop'
                    $val = $answer->getValue();
                    if ($val === 'stop') {
                        // On ne fait rien, on laisse la conversation continuer
                    }
                } 
                // Cas B : L'utilisateur a écrit du texte ("Non, je veux un vélo")
                else {
                    // C'est ici qu'on débloque la situation !
                    // On récupère le controller et on renvoie le texte à l'IA
                    $controller = app(\App\Http\Controllers\BotManController::class);
                    $controller->replyWithMistral($botman, $answer->getText());
                }
            });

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
        
        $greeting .= " ! 👋 Je suis <strong>VéloBot</strong>.<br>";
        $greeting .= "Je peux vous aider à choisir un vélo, vérifier les stocks ou suivre vos commandes.<br><br>";
        $greeting .= "<strong>Posez-moi votre question !</strong>";

        $botman->reply($greeting);
    }

    /**
     * Menu d'aide
     */
    public function showMenu($botman)
    {
        $menu = "📋 <strong>AIDE</strong><br>";
        $menu .= "• \"Je cherche un VTT\"<br>";
        $menu .= "• \"Suivre ma commande\"<br>";
        $menu .= "• \"Horaires magasins\"<br>";
        $botman->reply($menu);
    }
}
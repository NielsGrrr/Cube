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
    protected $mistral;
    protected $context;

    public function __construct(MistralService $mistral, ContextService $context)
    {
        $this->mistral = $mistral;
        $this->context = $context;
    }

    public function handle()
    {
        $botman = app('botman');
        $controller = $this;
        $mistral = $this->mistral;
        $context = $this->context;
        
        // Commandes spéciales - IMPORTANT : use ($controller) pour accéder aux méthodes privées
        $botman->hears('^(bonjour|salut|hello|hey|start|hi)(?:\s*[!.]?)?$', function($botman) use ($controller) {
            try {
                $botman->userStorage()->delete();
                $controller->greet($botman);
            } catch (\Exception $e) {
                Log::error('Greet error', ['error' => $e->getMessage()]);
                $botman->reply("👋 Bonjour ! Je suis VéloBot, votre assistant vélo. Comment puis-je vous aider ?");
            }
        });

        $botman->hears('reset|nouveau|recommencer|reinitialiser', function($botman) {
            try {
                $botman->userStorage()->delete();
                $botman->reply("✅ Conversation réinitialisée ! Posez-moi votre question.");
            } catch (\Exception $e) {
                Log::error('Reset error', ['error' => $e->getMessage()]);
            }
        });

        $botman->hears('aide|help|menu', function($botman) use ($controller) {
            try {
                $controller->showMenu($botman);
            } catch (\Exception $e) {
                Log::error('Menu error', ['error' => $e->getMessage()]);
                $botman->reply("📋 Posez-moi vos questions sur nos vélos, accessoires, stocks et livraisons !");
            }
        });

        $botman->hears('test', function($botman) {
            $botman->reply("✅ Le bot fonctionne ! Version avec Mistral AI.");
            Log::info('Bot test command received');
        });

        // FALLBACK - Traitement principal avec IA
        $botman->fallback(function($botman) use ($controller, $mistral, $context) {
            Log::info('Fallback triggered', ['message' => $botman->getMessage()->getText()]);
            
            try {
                $userMessage = $botman->getMessage()->getText();
                Log::info('AI Handler called', ['message' => $userMessage]);

                // Récupération de l'historique de conversation
                $conversationHistory = $botman->userStorage()->get('history', []);
                if ($conversationHistory === null || !is_array($conversationHistory)) {
                    $conversationHistory = [];
                }

                // Limiter l'historique à 20 messages
                if (count($conversationHistory) > 20) {
                    $conversationHistory = array_slice($conversationHistory, -20);
                }

                // ✅ RÉCUPÉRATION DU CLIENT CONNECTÉ
                $client = null;
                if (Auth::guard('web')->check()) {
                    $client = Auth::guard('web')->user();
                    
                    Log::info('Client authentifié', [
                        'client_id' => $client->idclient,
                        'nom' => $client->nomclient,
                        'email' => $client->email
                    ]);
                } else {
                    Log::info('Utilisateur anonyme');
                }

                // ✅ RÉCUPÉRATION DU CONTEXTE
                $smartContext = $context->getSmartContext($userMessage, $client);
                
                Log::info('Context retrieved', [
                    'context_length' => strlen($smartContext),
                    'has_client' => $client !== null,
                    'client_id' => $client ? $client->idclient : null
                ]);

                // Appel à Mistral AI
                $response = $mistral->chat($userMessage, $conversationHistory, $smartContext);
                
                Log::info('Mistral response received', [
                    'success' => $response['success'],
                    'has_message' => !empty($response['message'])
                ]);

                if ($response['success']) {
                    // Sauvegarder l'historique
                    $conversationHistory[] = ['role' => 'user', 'content' => $userMessage];
                    $conversationHistory[] = ['role' => 'assistant', 'content' => $response['message']];

                    $botman->userStorage()->save([
                        'history' => $conversationHistory,
                        'last_interaction' => now()->toDateTimeString()
                    ]);

                    // Répondre à l'utilisateur
                    $botman->reply($response['message']);
                    
                    // Suggestions d'actions contextuelles
                    $controller->suggestActions($botman, $userMessage);

                } else {
                    // Erreur de l'API Mistral
                    $botman->reply($response['message'] ?? "❌ Une erreur est survenue.");
                    $botman->reply("💡 Tapez 'aide' pour voir des exemples de questions.");
                }

            } catch (\Exception $e) {
                Log::error('Fallback Exception', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'line' => $e->getLine(),
                    'file' => $e->getFile()
                ]);
                
                $botman->reply("❌ Désolé, une erreur est survenue.");
                $botman->reply("💡 Tapez 'aide' ou contactez le support si le problème persiste.");
            }
        });
        
        $botman->listen();
    }

    /**
     * Message de bienvenue personnalisé
     */
    private function greet($botman)
    {
        $client = null;
        if (Auth::guard('web')->check()) {
            $client = Auth::guard('web')->user();
        }
        
        $greeting = "Bonjour";
        
        // Personnalisation si client connecté
        if ($client) {
            $greeting .= " <strong>{$client->prenomclient}</strong>";
        }
        
        $greeting .= " ! 👋 Je suis <strong>VéloBot</strong>, votre assistant virtuel.<br><br>";
        $greeting .= "Je peux vous aider à :<br>";
        $greeting .= "🚴 Choisir le vélo parfait<br>";
        $greeting .= "📦 Vérifier les stocks<br>";
        $greeting .= "🏪 Trouver un magasin<br>";
        
        // Mention des commandes si connecté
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

    /**
     * Menu d'aide
     */
    private function showMenu($botman)
    {
        $client = null;
        if (Auth::guard('web')->check()) {
            $client = Auth::guard('web')->user();
        }
        
        $menu = "📋 <strong>GUIDE D'UTILISATION</strong><br><br>";
        $menu .= "<strong>Exemples de questions :</strong><br>";
        $menu .= "• \"Je cherche un vélo électrique pour la ville\"<br>";
        $menu .= "• \"Quels VTT avez-vous en stock ?\"<br>";
        $menu .= "• \"Combien coûte le modèle X ?\"<br>";
        $menu .= "• \"Où sont vos magasins ?\"<br>";
        $menu .= "• \"Comment choisir ma taille ?\"<br>";
        
        // Questions sur les commandes uniquement si connecté
        if ($client) {
            $menu .= "• \"Où en est ma commande ?\"<br>";
            $menu .= "• \"Historique de mes achats\"<br>";
        }
        
        $menu .= "<br><strong>Commandes utiles :</strong><br>";
        $menu .= "• <code>reset</code> → Recommencer la conversation<br>";
        $menu .= "• <code>aide</code> → Afficher ce menu<br>";
        
        if (!$client) {
            $menu .= "<br>ℹ️ <strong>Connectez-vous pour le suivi de commandes !</strong>";
        }

        $botman->reply($menu);
    }

    /**
     * Suggère des actions contextuelles selon la question
     */
    private function suggestActions($botman, $question)
    {
        try {
            $questionLower = strtolower($question);
            $client = null;
            
            if (Auth::guard('web')->check()) {
                $client = Auth::guard('web')->user();
            }

            // Détection de questions sur les commandes
            $isAboutOrders = strpos($questionLower, 'commande') !== false || 
                            strpos($questionLower, 'suivi') !== false ||
                            strpos($questionLower, 'livraison') !== false ||
                            strpos($questionLower, 'colis') !== false ||
                            strpos($questionLower, 'expédition') !== false;

            // Si connecté ET question sur commandes
            if ($client && $isAboutOrders) {
                $buttons = Question::create('🔗 Actions rapides :')
                    ->addButtons([
                        Button::create('📦 Voir mes commandes')->url(url('/mon-compte/commandes')),
                        Button::create('❌ Non merci')->value('non'),
                    ]);

                $botman->ask($buttons, function(Answer $answer) {});
                return;
            }
            
            // Si PAS connecté ET question sur commandes
            if (!$client && $isAboutOrders) {
                $buttons = Question::create('🔐 Pour consulter vos commandes :')
                    ->addButtons([
                        Button::create('🔐 Se connecter')->url(url('/login')),
                        Button::create('📝 Créer un compte')->url(url('/register')),
                        Button::create('❌ Non merci')->value('non'),
                    ]);

                $botman->ask($buttons, function(Answer $answer) {});
                return;
            }

            // Questions sur le compte
            $isAboutAccount = strpos($questionLower, 'données') !== false || 
                             strpos($questionLower, 'supprimer') !== false || 
                             strpos($questionLower, 'compte') !== false ||
                             strpos($questionLower, 'profil') !== false ||
                             strpos($questionLower, 'rgpd') !== false;

            if ($client && $isAboutAccount) {
                $buttons = Question::create('⚙️ Gérer votre compte :')
                    ->addButtons([
                        Button::create('👤 Mon profil')->url(url('/mon-compte/profil')),
                        Button::create('🗂️ Mes données')->url(url('/mon-compte/donnees')),
                        Button::create('❌ Non merci')->value('non'),
                    ]);

                $botman->ask($buttons, function(Answer $answer) {});
                return;
            }
            
        } catch (\Exception $e) {
            Log::warning('suggestActions failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            // Ne pas bloquer si les boutons échouent
        }
    }
}
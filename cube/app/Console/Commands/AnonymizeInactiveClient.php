<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Client;
use Carbon\Carbon;

class AnonymizeInactiveClient extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rgpd:anonymize {--force} {--date= : Date limite pour l\'anonymisation (AAAA-MM-JJ)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Anonymise les données des clients inactifs depuis une date choisie.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dateInput = $this->option('date');

        if($dateInput) {
            try {
                $limitDate = Carbon::parse($dateInput);
            } catch (\Exception $e) {
                $this->error("Format de date invalide. Utilisez AAAA-MM-JJ.");
                return;
            }
        }

        $formattedDate = $limitDate->format('d/m/Y');

        $this->info("Recherche de cliens inactifs depuis le : " . $formattedDate);

        $clients = Client::where('datederniereactivite', '<=', $limitDate)
        ->whereNotNull('datederniereactivite')
        ->where('email', 'not like', '%@deleted.com')
        ->get();
        
        $count = $clients->count();

        if($count == 0) {
            $this->info("Aucun client inactif trouvé pour cette date.");
            return;
        }

        if($this->option ('force') || $this->confirm("Vous allez anonymiser $count clients inactifs depuis le $formattedDate. Continuer ?")) {
            foreach($clients as $client) {
                $client->anonymize();
            }

            $this->newLine();
            $this->info("Anonymisation terminée.");
        }
    }
}

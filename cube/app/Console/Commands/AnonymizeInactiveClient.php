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
    protected $signature = 'rgpd:anonymize {--force : Forcer l\'éxécution sans confirmation (pour l\éxécution automatique notamment)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Anonymise les données des clients inactifs depuis plus de 3 ans.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $limitDate = Carbon::now()->subYears(3);

        $this->info("Recherche des clients inactifs depuis le : " . $limitDate->format('d/m/Y'));

        $clients = Client::where('datederniereactivite', '<', $limitDate)
        ->whereNotNull('datederniereactivite')
        ->where('email', 'not like', '%@deleted.com')
        ->get();

        $count = $clients->count();

        if($count == 0) {
            $this->info("Aucun client inactif trouvé.");
            return;
        }

        if($this->option('force') || $this->confirm("Vous allez anonymiser $count clients. Cette action est irréversible. Continuer ?")) {
            $bar = $this->output->createProgressBar($count);
            $bar->start();

            foreach($clients as $client) {
                $client->anonymize();
                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
            $this->info("Anonymisation terminée pour $count clients.");
        }
    }
}

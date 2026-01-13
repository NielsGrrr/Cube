<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class AnonymizeUsers extends Command
{
    protected $signature = 'users:anonymize';
    protected $description = 'Anonymise les comptes @example de plus de 3 ans';

    public function handle()
    {
        // 1. Définir la date limite (Aujourd'hui - 3 ans)
        $dateLimite = now()->subYears(3);

        // 2. Préparer la requête avec le double filtre
        $query = User::where('email', 'like', '%@example.%')
                     ->where('created_at', '<=', $dateLimite);

        // 3. Compter pour informer l'utilisateur
        $count = $query->count();

        if ($count === 0) {
            $this->warn("Aucun utilisateur ne correspond aux critères (Email @example + Inscription avant le " . $dateLimite->format('d/m/Y') . ")");
            return;
        }

        if ($this->confirm("Voulez-vous anonymiser ces $count utilisateurs ?")) {
            $this->info('Anonymisation en cours...');

            $query->chunk(100, function ($users) {
                foreach ($users as $user) {
                    $user->update([
                        'name'  => fake()->name(),
                        'email' => fake()->unique()->safeEmail(),
                    ]);
                }
            });

            $this->info("Succès : $count utilisateurs ont été transformés.");
        }
    }
}
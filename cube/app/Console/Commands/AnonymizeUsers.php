<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class AnonymizeUsers extends Command
{
    // Le nom de la commande à taper dans le terminal
    protected $signature = 'users:anonymize';

    // La description affichée lors de php artisan list
    protected $description = 'Anonymise le nom et l\'email de tous les utilisateurs';

    public function handle()
    {
        // On demande une confirmation pour éviter les accidents en production
        if ($this->confirm('Êtes-vous sûr de vouloir anonymiser tous les utilisateurs ? Cette action est irréversible.')) {
            
            $this->info('Anonymisation en cours...');

            // On utilise chunk pour ne pas surcharger la mémoire si vous avez beaucoup d'utilisateurs
            User::chunk(100, function ($users) {
                foreach ($users as $user) {
                    $user->update([
                        'name'  => fake()->name(),
                        'email' => fake()->unique()->safeEmail(),
                        // Optionnel : réinitialiser le mot de passe si besoin
                        // 'password' => Hash::make('password123'), 
                    ]);
                }
            });

            $this->info('Tous les utilisateurs ont été anonymisés avec succès !');
        }
    }
}
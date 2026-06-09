<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\IdCardService;
use Illuminate\Console\Command;

class GenerateIdCards extends Command
{
    protected $signature   = 'idcards:generate {--force : Regénérer même si déjà existante}';
    protected $description = 'Génère les cartes d\'identification numériques pour tous les utilisateurs';

    public function handle(IdCardService $service): void
    {
        $users = $this->option('force')
            ? User::all()
            : User::whereNull('id_card_token')->get();

        $this->info("Génération pour {$users->count()} utilisateur(s)...");
        $bar = $this->output->createProgressBar($users->count());
        $bar->start();

        $ok = 0; $err = 0;
        foreach ($users as $user) {
            try {
                $user->load(['student.group', 'professor']);
                $service->generate($user);
                $ok++;
            } catch (\Throwable $e) {
                $err++;
                $this->newLine();
                $this->warn("  ✗ {$user->email} — {$e->getMessage()}");
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("✅ {$ok} carte(s) générée(s)" . ($err ? " | ⚠ {$err} erreur(s)" : '') . '.');
    }
}

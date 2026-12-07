<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreerAdmin extends Command
{
    protected $signature = 'sa:creer-admin';

    protected $description = 'Crée un compte administrateur (les contributeurs sont créés depuis le tableau de bord)';

    public function handle(): int
    {
        $identifiant = text('Identifiant', required: true, validate: fn ($v) => User::query()->where('identifiant', $v)->exists() ? 'Cet identifiant existe déjà.' : null);
        $nom = text('Nom affiché', required: true);
        $motDePasse = password('Mot de passe (8 caractères minimum)', required: true,
            validate: fn ($v) => Validator::make(['p' => $v], ['p' => Password::min(8)])->fails() ? '8 caractères minimum.' : null);

        User::query()->create(['identifiant' => $identifiant, 'nom' => $nom, 'role' => User::ADMIN, 'password' => $motDePasse]);
        $this->info("Administrateur « {$identifiant} » créé.");

        return self::SUCCESS;
    }
}

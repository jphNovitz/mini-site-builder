<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdminCommand extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Crée un compte administrateur (à utiliser en production à la place des seeders)';

    public function handle(): int
    {
        $name = text(
            label: 'Nom',
            required: true,
        );

        $email = text(
            label: 'Email',
            required: true,
            validate: ['email' => ['email', 'unique:users,email']],
        );

        $password = password(
            label: 'Mot de passe',
            required: true,
            validate: ['password' => Password::min(12)],
        );

        // Le cast 'hashed' du modèle User hache le mot de passe.
        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        $this->info("Admin créé : {$email}");

        return self::SUCCESS;
    }
}

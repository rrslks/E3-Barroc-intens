<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use function Laravel\Prompts\password;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

class MakeAdminUser extends Command
{
    /**
     * De naam en signature van het console commando.
     */
    protected $signature = 'app:make-admin-user';

    /**
     * De beschrijving van het console commando.
     */
    protected $description = 'Maak een nieuwe gebruiker aan met een rol';

    /**
     * Voer het console commando uit.
     */
    public function handle(): void
    {
        $name = text('Naam:');
        $email = text('E-mailadres:');
        $password = password('Wachtwoord:');

        // Pas de opties aan naar de ID's en namen uit jouw roles-tabel
        $roleId = select(
            label: 'Welke rol?',
            options: [
                1 => 'Admin',
                2 => 'Gebruiker',
            ]
        );

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role_id' => $roleId,
        ]);

        $this->info('Gebruiker succesvol aangemaakt!');
    }
}

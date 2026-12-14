<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use function Laravel\Prompts\password;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

class MakeAdminUser extends Command
{

    protected $signature = 'app:make-admin-user';


    protected $description = 'Maak een nieuwe gebruiker aan met een rol';

    public function handle(): void
    {
        $name = text('Naam:');
        $email = text('E-mailadres:');
        $password = password('Wachtwoord:');


        $roles = DB::table('roles')->pluck('name', 'id')->toArray();

        $roleId = select(
            label: 'Welke rol?',
            options: $roles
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

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Eerst de rollen, want users hebben een role_id nodig
        $this->call(RoleSeeder::class);

        // 2. Eén testgebruiker per rol (wachtwoord: "password")
        $roles = DB::table('roles')->pluck('id', 'name');

        foreach ($roles as $name => $id) {
            User::factory()->create([
                'name' => $name,
                'email' => strtolower($name) . '@example.com',
                'role_id' => $id,
            ]);
        }

        $this->call(CompanySeeder::class);
        $this->call(MaintenanceRequestSeeder::class);

    }
}

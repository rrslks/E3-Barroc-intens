<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaintenanceRequestSeeder extends Seeder
{
    public function run(): void
    {
        // Sales-gebruiker die de aanvragen "heeft aangemaakt" (role_id 4 = Sales)
        $salesUserId = DB::table('users')->where('role_id', 4)->value('id');
        $companyIds = DB::table('companies')->pluck('id');

        $requests = [
            ['description' => 'Koffiemachine heeft geen koffiebonen meer.', 'remarks' => 'Koffiebonen zijn op', 'status' => 'Nieuw'],
            ['description' => 'Machine lekt water onderaan.', 'remarks' => 'Klant wil snel een monteur', 'status' => 'Nieuw'],
            ['description' => 'Maalwerk maakt veel lawaai.', 'remarks' => null, 'status' => 'Nieuw'],
            ['description' => 'Display toont foutmelding E12.', 'remarks' => 'Machine staat in de ontvangsthal', 'status' => 'In behandeling'],
            ['description' => 'Geen warm water meer.', 'remarks' => null, 'status' => 'Ingepland'],
            ['description' => 'Melkopschuimer werkt niet.', 'remarks' => 'Is al eerder gemeld', 'status' => 'Afgerond'],
        ];

        foreach ($requests as $i => $request) {
            DB::table('maintenance_requests')->insert([
                'company_id' => $companyIds[$i % $companyIds->count()],
                'user_id' => $salesUserId,
                'description' => $request['description'],
                'remarks' => $request['remarks'],
                'date' => now()->subDays($i),
                'status' => $request['status'],
                'created_at' => now()->subDays($i),
                'updated_at' => now()->subDays($i),
            ]);
        }
    }
}

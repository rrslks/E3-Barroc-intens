<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'company_name' => 'Bakkerij De Gouden Korst',
                'address' => 'Kerkstraat 12',
                'postal_code' => '4811 AB',
                'city' => 'Breda',
                'phone_number' => '0765551001',
                'email' => 'info@goudenkorst.nl',
                'is_approved' => 1,
            ],
            [
                'company_name' => 'Kantoor Van Dijk BV',
                'address' => 'Havenstraat 45',
                'postal_code' => '4811 CD',
                'city' => 'Breda',
                'phone_number' => '0765551002',
                'email' => 'contact@vandijk.nl',
                'is_approved' => 1,
            ],
            [
                'company_name' => 'Hotel Het Bosch',
                'address' => 'Boslaan 3',
                'postal_code' => '5038 EF',
                'city' => 'Tilburg',
                'phone_number' => '0765551003',
                'email' => 'receptie@hetbosch.nl',
                'is_approved' => 0,
            ],
        ];

        foreach ($companies as $company) {
            DB::table('companies')->updateOrInsert(
                ['company_name' => $company['company_name']],
                $company + ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}

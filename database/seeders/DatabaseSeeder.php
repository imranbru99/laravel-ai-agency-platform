<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            SettingsAndModulesSeeder::class,
            ServiceCatalogSeeder::class,
            IndustriesAndCmsSeeder::class,
            ConsultationSlotsSeeder::class,
            ChatbotKnowledgeSeeder::class,
            PortalDemoSeeder::class,
        ]);
    }
}

<?php
// database/seeders/DatabaseSeeder.php (REMPLACER le contenu existant)

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            OrganisationSeeder::class,
            UserSeeder::class,
            PlanTravailSeeder::class,
        ]);
    }
}
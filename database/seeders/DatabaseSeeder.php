<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/* Point d'entrée de php artisan db:seed. Il ne crée pas d'utilisateur. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* Matchs, tribunes et tarifs. Les lignes déjà présentes restent. */
        $this->call(GradinSeeder::class);
    }
}

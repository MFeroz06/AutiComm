<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            NgoAdminSeeder::class,
            MChatQuestionSeeder::class,
            AacCategorySeeder::class,
            DefaultAacButtonSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
        $this->call([
            NgoAdminSeeder::class,
            MChatQuestionSeeder::class,
            AacCategorySeeder::class,
            DefaultAacButtonSeeder::class,
            DemoDataSeeder::class,
=======
        // User::factory(10)->create();
    
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
>>>>>>> yuan
        ]);

        $this->call(QuestionSeeder::class);
    }
}
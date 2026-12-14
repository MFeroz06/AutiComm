<?php

namespace Database\Seeders;

use App\Models\AacCategory;
use Illuminate\Database\Seeder;

class AacCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Food', 'Drink', 'Feelings', 'Pain', 'Activities'];

        foreach ($categories as $name) {
            AacCategory::create(['category_name' => $name]);
        }
    }
}
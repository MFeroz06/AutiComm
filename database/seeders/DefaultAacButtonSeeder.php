<?php

namespace Database\Seeders;

use App\Models\AacButton;
use App\Models\AacCategory;
use Illuminate\Database\Seeder;

class DefaultAacButtonSeeder extends Seeder
{
    public function run(): void
    {
        $categories = AacCategory::pluck('id', 'category_name');

        $buttons = [
            // Food
            ['Food', 'Eat Rice', '🍚', false],
            ['Food', 'Bread', '🍞', false],
            ['Food', 'Fruit', '🍎', false],
            ['Food', 'Hungry', '🍽️', false],

            // Drink
            ['Drink', 'Water', '💧', false],
            ['Drink', 'Milk', '🥛', false],
            ['Drink', 'Juice', '🧃', false],

            // Feelings
            ['Feelings', 'Happy', '😊', false],
            ['Feelings', 'Sad', '😢', false],
            ['Feelings', 'Angry', '😠', false],
            ['Feelings', 'Scared', '😨', false],

            // Pain (includes dedicated 1-tap Emergency SOS button)
            ['Pain', 'Headache', '🤕', false],
            ['Pain', 'Tummy Ache', '🤢', false],
            ['Pain', 'Emergency SOS', '🆘', true],

            // Activities
            ['Activities', 'Play', '🧸', false],
            ['Activities', 'Sleep', '😴', false],
            ['Activities', 'Toilet', '🚽', false],
            ['Activities', 'Watch TV', '📺', false],
        ];

        foreach ($buttons as [$categoryName, $label, $emoji, $isEmergency]) {
            AacButton::create([
                'parent_id' => null,
                'category_id' => $categories[$categoryName],
                'button_label' => $label,
                'image_path' => $emoji,
                'audio_path' => null,
                'is_emergency' => $isEmergency,
                'is_default' => true,
            ]);
        }
    }
}
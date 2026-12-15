<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            // Page 1 (Questions 1-5)
            ['questionNumber' => 1, 'pageNumber' => 1, 'riskAnswer' => 'No', 'questionText' => 'If you point at something across the room, does your child look at it? (For example, if you point at a toy or an animal, does your child look at the toy or animal?)'],
            ['questionNumber' => 2, 'pageNumber' => 1, 'riskAnswer' => 'Yes', 'questionText' => 'Have you ever wondered if your child might be deaf?'],
            ['questionNumber' => 3, 'pageNumber' => 1, 'riskAnswer' => 'No', 'questionText' => 'Does your child play pretend or make-believe? (For example, pretend to drink from an empty cup, pretend to talk on a phone, or pretend to feed a doll or stuffed animal?)'],
            ['questionNumber' => 4, 'pageNumber' => 1, 'riskAnswer' => 'No', 'questionText' => 'Does your child like climbing on things? (For example, furniture, playground equipment, or stairs)'],
            ['questionNumber' => 5, 'pageNumber' => 1, 'riskAnswer' => 'Yes', 'questionText' => 'Does your child make unusual finger movements near his or her eyes? (For example, does your child wiggle his or her fingers close to his or her eyes?)'],

            // Page 2 (Questions 6-10)
            ['questionNumber' => 6, 'pageNumber' => 2, 'riskAnswer' => 'No', 'questionText' => 'Does your child point with one finger to ask for something or to get help? (For example, pointing to a snack or toy that is out of reach)'],
            ['questionNumber' => 7, 'pageNumber' => 2, 'riskAnswer' => 'No', 'questionText' => 'Does your child point with one finger to show you something interesting? (For example, pointing to an airplane in the sky or a big truck in the road)'],
            ['questionNumber' => 8, 'pageNumber' => 2, 'riskAnswer' => 'No', 'questionText' => 'Is your child interested in other children? (For example, does your child watch other children, smile at them, or go to them?)'],
            ['questionNumber' => 9, 'pageNumber' => 2, 'riskAnswer' => 'No', 'questionText' => 'Does your child show you things by bringing them to you or holding them up for you to see — not to get help, but just to share? (For example, showing you a flower, a stuffed animal, or a toy truck)'],
            ['questionNumber' => 10, 'pageNumber' => 2, 'riskAnswer' => 'No', 'questionText' => 'Does your child respond when you call his or her name? (For example, does he or she look up, talk or babble, or stop what he or she is doing when you call his or her name?)'],

            // Page 3 (Questions 11-15)
            ['questionNumber' => 11, 'pageNumber' => 3, 'riskAnswer' => 'No', 'questionText' => 'When you smile at your child, does he or she smile back at you?'],
            ['questionNumber' => 12, 'pageNumber' => 3, 'riskAnswer' => 'Yes', 'questionText' => 'Does your child get upset by everyday noises? (For example, does your child scream or cry to noise such as a vacuum cleaner or loud music?)'],
            ['questionNumber' => 13, 'pageNumber' => 3, 'riskAnswer' => 'No', 'questionText' => 'Does your child walk?'],
            ['questionNumber' => 14, 'pageNumber' => 3, 'riskAnswer' => 'No', 'questionText' => 'Does your child look you in the eye when you are talking to him or her, playing with him or her, or dressing him or her?'],
            ['questionNumber' => 15, 'pageNumber' => 3, 'riskAnswer' => 'No', 'questionText' => 'Does your child try to copy what you do? (For example, wave bye-bye, clap, or make a funny noise when you make one)'],

            // Page 4 (Questions 16-20)
            ['questionNumber' => 16, 'pageNumber' => 4, 'riskAnswer' => 'No', 'questionText' => 'If you turn your head to look at something, does your child look around to see what you are looking at?'],
            ['questionNumber' => 17, 'pageNumber' => 4, 'riskAnswer' => 'No', 'questionText' => 'Does your child try to get you to watch him or her? (For example, does your child look at you for praise, or say "look" or "watch me"?)'],
            ['questionNumber' => 18, 'pageNumber' => 4, 'riskAnswer' => 'No', 'questionText' => 'Does your child understand when you tell him or her to do something? (For example, if you don\'t point, can your child understand "put the book on the chair" or "bring me the blanket"?)'],
            ['questionNumber' => 19, 'pageNumber' => 4, 'riskAnswer' => 'No', 'questionText' => 'If something new happens, does your child look at your face to see how you feel about it? (For example, if he or she hears a strange or funny noise, or sees a new toy, will he or she look at your face?)'],
            ['questionNumber' => 20, 'pageNumber' => 4, 'riskAnswer' => 'No', 'questionText' => 'Does your child like movement activities? (For example, being swung or bounced on your knee)'],
        ];

        foreach ($questions as $q) {
            DB::table('questions')->updateOrInsert(
                ['questionNumber' => $q['questionNumber']],
                [
                    'questionText' => $q['questionText'],
                    'riskAnswer' => $q['riskAnswer'],
                    'pageNumber' => $q['pageNumber'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}